<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks accounts that are still waiting for administrator approval.
 * A user who self-registered can authenticate, but every protected page
 * sends them back to the login screen with a clear message until an admin
 * flips their account to active.
 */
class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isActive()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account is waiting for administrator approval.',
            ]);
        }

        return $next($request);
    }
}
