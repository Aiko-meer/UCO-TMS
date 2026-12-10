<?php

namespace App\Http\Controllers;

use App\Models\LoginAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /** Wrong passwords allowed before the account+device is locked out */
    private const MAX_ATTEMPTS = 5;

    /** How long the lockout lasts (and how long failed attempts are remembered) */
    private const LOCKOUT_SECONDS = 900; // 15 minutes

    public function index()
    {
        return view('login.index', ['mode' => 'login']);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = $credentials['email'];
        $key = $this->throttleKey($email, $request);

        // Already locked out: do not even check the password.
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            LoginAudit::record('login_blocked', null, $email, $request);

            throw ValidationException::withMessages(['email' => $this->lockoutMessage($key)]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, self::LOCKOUT_SECONDS);
            LoginAudit::record('login_failed', null, $email, $request);

            // This was the 5th wrong password: lock out right now.
            if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
                LoginAudit::record('lockout', null, $email, $request);

                throw ValidationException::withMessages(['email' => $this->lockoutMessage($key)]);
            }

            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        $user = Auth::user();

        // Correct password, but an administrator has not activated the
        // account yet: sign them straight back out with a clear reason.
        if (! $user->isActive()) {
            LoginAudit::record('login_pending', $user, $email, $request);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Your account is waiting for administrator approval. Try again once it has been activated.',
            ]);
        }

        LoginAudit::record('login_success', $user, $email, $request);

        return redirect()->intended('/admin/dashboard');
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            LoginAudit::record('logout', $user, $user->email, $request);

            // Leave immediately — do not stay "online" until the 5 minute window passes.
            \Illuminate\Support\Facades\DB::table('users')
                ->where('id', $user->getKey())
                ->update(['last_seen_at' => null]);
        }

        Auth::logout();

        // Destroy the old session and make a new CSRF token so it cannot be reused
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** One counter per email + IP address, so one person cannot lock out everybody. */
    private function throttleKey(string $email, Request $request): string
    {
        return 'login:'.Str::transliterate(Str::lower($email).'|'.$request->ip());
    }

    private function lockoutMessage(string $key): string
    {
        $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

        return 'Too many failed sign-in attempts. Try again in '.$minutes.' '.Str::plural('minute', $minutes).'.';
    }
}
