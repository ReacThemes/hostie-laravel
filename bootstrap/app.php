<?php

use App\Http\Middleware\OptimizeHtml;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [SecurityHeaders::class, OptimizeHtml::class]);
        // Behind Cloudflare / a load balancer: list its IPs in TRUSTED_PROXIES (.env) so https and
        // visitor IPs are detected correctly. Empty = trust no proxy (visitors cannot fake their IP).
        $proxies = array_filter(array_map('trim', explode(',', (string) env('TRUSTED_PROXIES', ''))));
        if ($proxies) {
            $middleware->trustProxies(
                at: $proxies === ['*'] ? '*' : $proxies,
                headers: Request::HEADER_X_FORWARDED_FOR
                    | Request::HEADER_X_FORWARDED_PROTO
                    | Request::HEADER_X_FORWARDED_PORT,
            );
        }
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
