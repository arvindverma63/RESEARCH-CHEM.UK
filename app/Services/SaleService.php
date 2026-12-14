<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Site-wide sale (e.g. "Christmas Sale, 20% off everything"), configured in Admin → Settings.
 *
 * Settings keys: sale_enabled ('1'/'0'), sale_name, sale_percent (1-90), sale_starts_at and
 * sale_ends_at (stored as 'Y-m-d H:i' in the app timezone), sale_theme ('1' = festive snow/banner),
 * sale_stack ('1' = multi-buy discounts still apply on top of the sale; '0' = sale replaces them).
 *
 * The sale price of a unit is round(price * (100 - percent) / 100). The cart JS (resources/js/app.js)
 * uses the same rounding, so the totals shown in the browser match the ones the server charges.
 */
class SaleService
{
    public const DEFAULT_NAME = 'Christmas Sale';

    public const DEFAULT_PERCENT = 20;

    private static ?array $memo = null;

    /** Forget the per-request copy of the settings (after saving them). */
    public static function flush(): void
    {
        self::$memo = null;
    }

    public static function config(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        $tz = config('app.timezone');
        $parse = function ($value) use ($tz) {
            if (blank($value)) {
                return null;
            }
            try {
                return CarbonImmutable::parse($value, $tz);
            } catch (\Throwable $e) {
                return null;
            }
        };

        $percent = (int) Setting::get('sale_percent', self::DEFAULT_PERCENT);

        return self::$memo = [
            'enabled' => Setting::get('sale_enabled', '0') === '1',
            'name' => (string) Setting::get('sale_name', self::DEFAULT_NAME),
            'percent' => max(0, min(90, $percent)),
            'starts_at' => $parse(Setting::get('sale_starts_at')),
            'ends_at' => $parse(Setting::get('sale_ends_at')),
            'theme' => Setting::get('sale_theme', '1') === '1',
            'stack' => Setting::get('sale_stack', '1') === '1',
        ];
    }

    /** 'off' | 'upcoming' | 'active' | 'ended' */
    public static function state(?CarbonInterface $now = null): string
    {
        $c = self::config();
        $now ??= now();

        if (! $c['enabled'] || $c['percent'] <= 0) {
            return 'off';
        }
        if ($c['starts_at'] && $now->lt($c['starts_at'])) {
            return 'upcoming';
        }
        if ($c['ends_at'] && $now->gte($c['ends_at'])) {
            return 'ended';
        }

        return 'active';
    }

    public static function isActive(): bool
    {
        return self::state() === 'active';
    }

    /** Percent off right now (0 when no sale is running). */
    public static function activePercent(): int
    {
        return self::isActive() ? self::config()['percent'] : 0;
    }

    /** Whether multi-buy discounts apply right now: always outside a sale, during one only if it stacks. */
    public static function multibuyAllowed(): bool
    {
        return ! self::isActive() || self::config()['stack'];
    }

    /** Unit price after the active sale, in pence. */
    public static function price(int $pence, ?int $percent = null): int
    {
        $percent ??= self::activePercent();
        if ($percent <= 0 || $pence <= 0) {
            return $pence;
        }

        return intdiv($pence * (100 - $percent) + 50, 100);
    }

    /** Sale price for a display string such as "£45", "From £120" or "£45.50". Keeps the prefix. */
    public static function priceLabel(string $label, ?int $percent = null): string
    {
        $percent ??= self::activePercent();
        if ($percent <= 0) {
            return $label;
        }

        return preg_replace_callback('/£\s?([0-9][0-9,]*(?:\.[0-9]{1,2})?)/u', function ($m) use ($percent) {
            $pence = (int) round(((float) str_replace(',', '', $m[1])) * 100);

            return self::formatPence(self::price($pence, $percent));
        }, $label);
    }

    /** For running text: "£63.60 (Christmas Sale, was £79.50)" during a sale, else the label unchanged. */
    public static function displayLabel(string $label): string
    {
        $percent = self::activePercent();
        if ($percent <= 0) {
            return $label;
        }

        return self::priceLabel($label, $percent) . ' (' . self::config()['name'] . ', was ' . $label . ')';
    }

    /** "£36" for whole pounds, else "£36.40". */
    public static function formatPence(int $pence): string
    {
        return '£' . ($pence % 100 === 0 ? number_format($pence / 100) : number_format($pence / 100, 2));
    }

    /**
     * Data for the countdown banner, festive theme and cart JS. Null when nothing should show.
     * Times are epoch milliseconds; serverNow lets the browser correct for its own clock skew.
     */
    public static function frontend(): ?array
    {
        $state = self::state();
        if (! in_array($state, ['upcoming', 'active'], true)) {
            return null;
        }
        $c = self::config();

        return [
            'state' => $state,
            'name' => $c['name'],
            'percent' => $c['percent'],
            'startsAt' => $c['starts_at']?->getTimestampMs(),
            'endsAt' => $c['ends_at']?->getTimestampMs(),
            'serverNow' => now()->getTimestampMs(),
            'theme' => $c['theme'],
            'stack' => $c['stack'],
        ];
    }
}
