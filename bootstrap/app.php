<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Render terminates TLS at its edge and forwards X-Forwarded-* headers.
        // Trusting them keeps generated URLs HTTPS and secure cookies working.
        $middleware->trustProxies(at: '*');

        // Short names used in routes: ->middleware('role:admin'), 'active'
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
            'active' => \App\Http\Middleware\EnsureAccountIsActive::class,
        ]);

        // Presence: keep users.last_seen_at fresh while someone is signed in.
        $middleware->web(append: [
            \App\Http\Middleware\UpdateLastSeen::class,
        ]);

        // Where logged-in people are sent if they open the login page again
        $middleware->redirectUsersTo('/admin/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
