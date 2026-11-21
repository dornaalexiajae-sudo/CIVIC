<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\PreventDoubleSubmit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
        // A double tap on any form or button must run its action once (config/double_submit.php).
        $middleware->web(append: [PreventDoubleSubmit::class]);
        $middleware->redirectGuestsTo(
            fn (Request $request) => match (true) {
                $request->is('tech*') => '/techlogin',
                $request->is('my-reports*') => '/signin',
                default => '/adminlogin',
            }
        );

        /**
         * Only the listed proxies may set the scheme, host and client IP. Defaults to loopback so a local HTTPS
         * tunnel (Tailscale, ngrok, Cloudflare) gets https:// asset URLs instead of blocked mixed content.
         */
        $middleware->trustProxies(at: env('TRUSTED_PROXIES', '127.0.0.1'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
