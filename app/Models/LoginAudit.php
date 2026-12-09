<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * One row per sign-in event. Events:
 *   login_success, login_failed, login_blocked (tried while locked out),
 *   lockout (the attempt that triggered the lock), logout, email_verified
 */
class LoginAudit extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'email', 'event', 'ip_address', 'user_agent', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public static function record(string $event, ?User $user, string $email, ?Request $request = null): self
    {
        $request ??= request();

        return static::create([
            'user_id'    => $user?->id,
            'email'      => mb_substr($email, 0, 255),
            'event'      => $event,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
            'created_at' => now(),
        ]);
    }
}
