<?php

use App\Http\Middleware\EnsureOrderAccessible;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Reverse proxy / ngrok: honor X-Forwarded-* so URLs, Flux, and
        // Livewire resolve over HTTPS. Trusting "*" lets any client spoof
        // X-Forwarded-For (which the login throttle keys on), so production
        // should pin TRUSTED_PROXIES to the load balancer / proxy CIDR.
        // Read straight from the process env: config/.env are not loaded
        // yet at this point in the bootstrap, but real environment
        // variables (Docker/systemd/Forge/etc.) are, which is how
        // production should set this anyway — also config:cache safe.
        // TRUSTED_PROXIES=cloudflare trusts only Cloudflare's published
        // ranges (plus a local web server in front of PHP), so the client IP
        // comes from the address Cloudflare appends and can't be spoofed.
        $trustedProxies = env('TRUSTED_PROXIES', '*');

        $proxyList = $trustedProxies === 'cloudflare'
            ? [...require __DIR__.'/cloudflare-ips.php', '127.0.0.1', '::1']
            : array_values(array_filter(array_map('trim', explode(',', (string) $trustedProxies))));

        $middleware->trustProxies(
            at: $trustedProxies === '*' ? '*' : $proxyList,
        );

        $middleware->validateCsrfTokens(except: [
            'payment/notification',
        ]);

        $middleware->web(append: [
            SetLocale::class,
            SecurityHeaders::class,
        ]);

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'order.access' => EnsureOrderAccessible::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if ($request->routeIs('checkout.store')) {
                return back()
                    ->withInput()
                    ->with('status', __('Terlalu banyak percobaan checkout. Tunggu sebentar lalu coba lagi.'));
            }

            if ($request->routeIs('shipping.*') && $request->expectsJson()) {
                return response()->json([
                    'message' => __('Terlalu banyak permintaan. Coba lagi sebentar.'),
                ], 429);
            }

            return null;
        });
    })->create();
