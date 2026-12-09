<?php

namespace App\Providers;

use App\Mail\HostingerApiTransport;
use App\Models\Setting;
use App\Services\SaleService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->pinGeneratedUrlsToCanonicalHost();
        $this->hideRuntimeVersionHeader();

        // Hostinger Mail API driver (MAIL_MAILER=hostinger or chosen in Admin → Settings)
        Mail::extend('hostinger', function (array $config) {
            return new HostingerApiTransport(
                (string) ($config['token'] ?? ''),
                $config['mailbox_id'] ?? null,
                $config['base_url'] ?? 'https://api.mail.hostinger.com',
            );
        });

        $this->applyMailSettingsFromDatabase();

        // Site-wide sale (Admin → Settings → Sale & Discount) for price labels, the countdown banner,
        // the festive theme and the cart JS. Settings are read once per request (SaleService memo).
        View::composer('*', function ($view) {
            $view->with('salePercent', SaleService::activePercent());
        });
        View::composer('layouts.app', function ($view) {
            $view->with('saleFrontend', SaleService::frontend());
        });
    }

    /**
     * Drop the X-Powered-By header that advertises the exact PHP build.
     *
     * PHP emits this from the SAPI, so a "Header unset" in .htaccess does not
     * always strip it. The authoritative fix is expose_php = Off in the
     * hosting PHP configuration; this is the in-application fallback.
     */
    private function hideRuntimeVersionHeader(): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }

        header_remove('X-Powered-By');
    }

    /**
     * Pin every generated URL to the canonical origin.
     *
     * url()->current(), url('/') and asset() otherwise echo back whatever host
     * the request arrived on, so the site served itself on both research-chem.uk
     * and www.research-chem.uk with a *self*-referencing canonical on each —
     * two fully canonicalised copies of every page, and nothing telling Google
     * which one is authoritative.
     *
     * The .htaccess 301 is the primary fix; this makes the canonical host a
     * property of the application rather than of the request, so a lost rewrite
     * rule or a new host alias cannot silently reintroduce the split.
     *
     * Requests on a local host are left untouched, so local development keeps
     * generating localhost URLs exactly as before.
     */
    private function pinGeneratedUrlsToCanonicalHost(): void
    {
        $canonical = (string) config('seo.canonical_url');

        // Never force an unusable root URL onto the whole application.
        if (! preg_match('~^https?://[^/\s]+$~i', $canonical)) {
            return;
        }

        $host = request()?->getHost();

        if ($host !== null && in_array($host, (array) config('seo.local_hosts', []), true)) {
            return;
        }

        URL::forceRootUrl($canonical);

        if (str_starts_with(strtolower($canonical), 'https://')) {
            URL::forceScheme('https');
        }
    }

    /**
     * Mail settings (driver, SMTP, Hostinger API) saved in Admin → Settings override .env.
     * Any setting left empty in the admin falls back to .env.
     */
    private function applyMailSettingsFromDatabase(): void
    {
        try {
            $s = Setting::allCached();
        } catch (\Throwable $e) {
            return; // settings table not migrated yet, or DB unavailable
        }

        $pick = fn (string $key) => isset($s[$key]) && $s[$key] !== '' ? $s[$key] : null;
        $config = [];

        if ($host = $pick('mail_host')) {
            $config['mail.default'] = 'smtp';
            $config['mail.mailers.smtp.host'] = $host;
        }
        if (in_array($driver = $pick('mail_driver'), ['smtp', 'hostinger'], true)) {
            $config['mail.default'] = $driver;
        }
        if ($token = $pick('hostinger_api_token')) {
            try {
                $config['mail.mailers.hostinger.token'] = Crypt::decryptString($token);
            } catch (\Throwable $e) {
                // APP_KEY changed since the token was saved; keep .env value
            }
        }
        if ($mailbox = $pick('hostinger_mailbox_id')) {
            $config['mail.mailers.hostinger.mailbox_id'] = $mailbox;
        }
        if ($port = $pick('mail_port')) {
            $config['mail.mailers.smtp.port'] = (int) $port;
        }
        if ($user = $pick('mail_username')) {
            $config['mail.mailers.smtp.username'] = $user;
        }
        if ($pass = $pick('mail_password')) {
            try {
                $config['mail.mailers.smtp.password'] = Crypt::decryptString($pass);
            } catch (\Throwable $e) {
                // APP_KEY changed since the password was saved; keep .env value
            }
        }
        if ($enc = $pick('mail_encryption')) {
            // ssl = implicit TLS (port 465). tls/none = plain smtp; STARTTLS is used automatically when offered.
            $config['mail.mailers.smtp.scheme'] = $enc === 'ssl' ? 'smtps' : 'smtp';
        }
        if ($from = $pick('mail_from_address')) {
            $config['mail.from.address'] = $from;
        }
        if ($name = $pick('mail_from_name')) {
            $config['mail.from.name'] = $name;
        }
        if ($admin = $pick('admin_email')) {
            $config['mail.admin_address'] = $admin;
        }

        if ($config) {
            config($config);
        }
    }
}
