<?php

namespace App\Providers;

use App\Cms\Cms;
use App\Models\User;
use App\Support\DemoMode;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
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
        // Read-only demo account: block every database write it makes in the admin.
        Event::listen(['eloquent.saving: *', 'eloquent.deleting: *'], function (string $event, array $payload) {
            if (! DemoMode::active() || request()->routeIs('contact.send', 'newsletter.subscribe')) {
                return;
            }
            $model = $payload[0] ?? null;
            // signing in may refresh the remember-me token: allow only that
            if ($model instanceof User && array_keys($model->getDirty()) === ['remember_token']) {
                return;
            }
            DemoMode::stop();
        });

        // Behind Cloudflare / a load balancer: trust it so https and visitor IPs are detected correctly.
        // Empty = trust no proxy, so visitors cannot fake their IP past the rate limits.
        $proxies = array_values(array_filter(array_map('trim', explode(',', (string) config('app.trusted_proxies')))));
        if ($proxies) {
            TrustProxies::at($proxies === ['*'] ? '*' : $proxies);
            TrustProxies::withHeaders(Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO | Request::HEADER_X_FORWARDED_PORT);
        }

        // Generate https:// links in production when the site address is https.
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        $this->applyMailSettings();
    }

    /** Email settings saved in Admin → Site Settings → Email Server override the .env values. */
    private function applyMailSettings(): void
    {
        try {
            $m = Cms::section('global', 'email');
            if (empty($m['enabled']) || blank($m['host'])) {
                return;
            }

            $password = '';
            if (filled($m['password'])) {
                try {
                    $password = Crypt::decryptString($m['password']);
                } catch (\Throwable) {
                    $password = '';
                }
            }

            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => $m['host'],
                'mail.mailers.smtp.port' => (int) ($m['port'] ?: 465),
                'mail.mailers.smtp.scheme' => ($m['encryption'] ?? 'ssl') === 'ssl' ? 'smtps' : 'smtp',
                'mail.mailers.smtp.username' => $m['username'] ?: null,
                'mail.mailers.smtp.password' => $password ?: null,
                'mail.from.address' => $m['from_address'] ?: ($m['username'] ?: config('mail.from.address')),
                'mail.from.name' => $m['from_name'] ?: config('mail.from.name'),
            ]);
        } catch (\Throwable) {
            // database / cache not ready yet (e.g. during first install): keep .env mail settings
        }
    }
}
