<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Schema;

/**
 * Prices a checkout server-side from the product catalogue. The browser's prices, discounts and
 * totals are never trusted. Mirrors the cart store in resources/js/app.js:
 *
 *   1. unit price from the catalogue (pen-kit bundles: the matching tier price)
 *   2. site-wide sale (SaleService) per unit
 *   3. multi-buy on the sale-priced amount: SARMs 3+ = 10%, 6+ = 20%; other items 5+ = 10%, 10+ = 20%
 *      (skipped while a sale runs if the admin turned off "stack with multi-buy")
 *   4. delivery £6.50, free from £50 after discounts
 */
class OrderPricing
{
    public const SHIPPING_PENCE = 650;

    public const FREE_SHIPPING_FROM = 5000;

    /**
     * @param  array  $items  [['id' => ..., 'quantity' => ...], ...] as posted by the cart
     * @return array{items: array, subtotal: int, discounts: array, discount_total: int, shipping: int, total: int, unresolved: array}
     */
    public static function quote(array $items): array
    {
        $percent = SaleService::activePercent();
        $saleName = SaleService::config()['name'];

        $lines = [];
        $unresolved = [];
        foreach ($items as $item) {
            $id = (string) ($item['id'] ?? '');
            $qty = max(1, min(999, (int) ($item['quantity'] ?? 1)));
            $product = self::resolve($id);
            if (! $product) {
                $unresolved[] = $item['name'] ?? $id;
                continue;
            }
            $unit = $product['unit_pence'];
            $saleUnit = SaleService::price($unit, $percent);
            $lines[] = [
                'id' => $id,
                'name' => $product['name'],
                'price' => $unit,               // list price per unit (pence)
                'sale_price' => $saleUnit,      // per unit after the site-wide sale
                'quantity' => $qty,
                'currency' => 'gbp',
                'category' => $product['category'],
            ];
        }

        $subtotal = 0;
        $sale = 0;
        $groups = ['sarms' => ['qty' => 0, 'net' => 0], 'other' => ['qty' => 0, 'net' => 0]];
        foreach ($lines as $l) {
            $subtotal += $l['price'] * $l['quantity'];
            $sale += ($l['price'] - $l['sale_price']) * $l['quantity'];
            $g = $l['category'] === 'sarms' ? 'sarms' : 'other';
            $groups[$g]['qty'] += $l['quantity'];
            $groups[$g]['net'] += $l['sale_price'] * $l['quantity'];
        }

        $discounts = [];
        if ($sale > 0) {
            $discounts[] = ['name' => "{$saleName} ({$percent}% off)", 'amount' => $sale];
        }
        $multibuy = SaleService::multibuyAllowed();
        $vialPct = ! $multibuy ? 0 : ($groups['other']['qty'] >= 10 ? 20 : ($groups['other']['qty'] >= 5 ? 10 : 0));
        $sarmsPct = ! $multibuy ? 0 : ($groups['sarms']['qty'] >= 6 ? 20 : ($groups['sarms']['qty'] >= 3 ? 10 : 0));
        if ($vialPct && ($d = intdiv($groups['other']['net'] * $vialPct + 50, 100)) > 0) {
            $discounts[] = ['name' => "Peptides Multi-buy ({$vialPct}% discount)", 'amount' => $d];
        }
        if ($sarmsPct && ($d = intdiv($groups['sarms']['net'] * $sarmsPct + 50, 100)) > 0) {
            $discounts[] = ['name' => "SARMs Multi-buy ({$sarmsPct}% discount)", 'amount' => $d];
        }

        $discountTotal = array_sum(array_column($discounts, 'amount'));
        $afterDiscounts = max(0, $subtotal - $discountTotal);
        $shipping = $afterDiscounts >= self::FREE_SHIPPING_FROM ? 0 : self::SHIPPING_PENCE;

        return [
            'items' => $lines,
            'subtotal' => $subtotal,
            'discounts' => $discounts,
            'discount_total' => $discountTotal,
            'after_discounts' => $afterDiscounts,
            'shipping' => $shipping,
            'total' => $afterDiscounts + $shipping,
            'unresolved' => $unresolved,
        ];
    }

    /**
     * Cart item ids are a product slug, or "<slug>-<tier qty without spaces>" for pen-kit bundles
     * (e.g. "wolverine-pen-kit-3Kits"). Returns name, category and unit price, or null if unknown.
     */
    public static function resolve(string $id): ?array
    {
        if ($id === '') {
            return null;
        }

        if ($product = ContentService::getProduct($id)) {
            return self::line($product, null);
        }

        // Longest slug first, so "ghk-cu-pen-kit" wins over "ghk-cu".
        $slugs = self::slugs();
        usort($slugs, fn ($a, $b) => strlen($b) <=> strlen($a));
        foreach ($slugs as $slug) {
            if (str_starts_with($id, $slug . '-') && ($product = ContentService::getProduct($slug))) {
                $line = self::line($product, substr($id, strlen($slug) + 1));
                if ($line) {
                    return $line;
                }
            }
        }

        return null;
    }

    private static function line(array $product, ?string $tierKey): ?array
    {
        $unit = (int) ($product['price_pence'] ?? 0);
        $name = $product['name'] ?? 'Item';
        $tiers = is_array($product['tiers'] ?? null) ? $product['tiers'] : [];

        if ($tierKey !== null) {
            $match = null;
            foreach ($tiers as $tier) {
                if (preg_replace('/[^a-zA-Z0-9]/', '', (string) ($tier['qty'] ?? '')) === $tierKey) {
                    $match = $tier;
                    break;
                }
            }
            if ($match) {
                $unit = ContentService::parsePence((string) ($match['price'] ?? '0'));
                $name .= ' (' . $match['qty'] . ')';
            } elseif (! $tiers && $tierKey === '1Kit') {
                $name .= ' (1 Kit)'; // pen kit without tiers: single kit at its base price
            } else {
                return null;
            }
        } elseif ($tiers) {
            // A tiered product added without a tier is priced at its first tier, as the product page does.
            $unit = ContentService::parsePence((string) ($tiers[0]['price'] ?? '0')) ?: $unit;
        }

        if ($unit <= 0) {
            return null;
        }

        return ['name' => $name, 'category' => (string) ($product['category'] ?? ''), 'unit_pence' => $unit];
    }

    private static function slugs(): array
    {
        $slugs = array_keys(ContentService::getAllProducts());
        try {
            if (Schema::hasTable('products')) {
                $slugs = array_merge($slugs, Product::query()->pluck('slug')->all());
            }
        } catch (\Throwable $e) {
            // DB unavailable: catalogue files only
        }

        return array_values(array_unique(array_filter($slugs)));
    }
}
