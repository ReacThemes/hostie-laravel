<?php

use App\Http\Middleware\OptimizeHtml;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [SecurityHeaders::class, OptimizeHtml::class]);
        // Trusted proxies (TRUSTED_PROXIES in .env) are applied in AppServiceProvider, so they also work with a cached config.
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
