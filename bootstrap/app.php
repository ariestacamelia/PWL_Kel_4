<?php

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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Di belakang proxy/CDN (Cloudflare, Nginx, panel hosting): percayai header X-Forwarded-* agar URL & HTTPS terdeteksi benar.
        $middleware->trustProxies(at: '*');

        // Webhook Midtrans dikirim dari server Midtrans, jadi tidak membawa token CSRF.
        $middleware->validateCsrfTokens(except: ['payment/notification']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();