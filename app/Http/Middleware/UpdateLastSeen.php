<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Refreshes users.last_seen_at while somebody is signed in. The write is
 * throttled to once a minute so normal browsing never turns into a database
 * write on every request. Only the timestamp is touched, not updated_at.
 */
class UpdateLastSeen
{
    private const REFRESH_AFTER_SECONDS = 60;

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('web')->check()) {
            $user = $request->user();

            if ($user && (! $user->last_seen_at || $user->last_seen_at->lte(now()->subSeconds(self::REFRESH_AFTER_SECONDS)))) {
                $seenAt = now();

                DB::table('users')
                    ->where('id', $user->getKey())
                    ->update(['last_seen_at' => $seenAt]);

                // Keep the in-memory model honest for this request.
                $user->setAttribute('last_seen_at', $seenAt);
            }
        }

        return $next($request);
    }
}
