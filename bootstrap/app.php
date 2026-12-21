<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'verified.account' => \App\Http\Middleware\EnsureAccountVerified::class,
        ]);

        // Allow sharing the local site through a tunnel (Cloudflare Tunnel / ngrok)
        // so links, forms and email links use the public https address.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // A form upload bigger than PHP's post_max_size: show a clear message
        // instead of a bare "413 Content Too Large" error.
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The uploaded files are too large. Each file must be 2 MB or smaller.',
                ], 413);
            }

            return response()->view('errors.upload-too-large', [
                'back' => $request->headers->get('referer') ?: url('/'),
            ], 413);
        });
    })->create();
