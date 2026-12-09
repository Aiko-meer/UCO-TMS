<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 2: email verification needs users.email_verified_at, and the
 * "remember me" checkbox needs users.remember_token (neither existed).
 *
 * Accounts that already exist are marked verified so nobody is locked out
 * the moment this runs. Only accounts created from now on must verify.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
            if (! Schema::hasColumn('users', 'remember_token')) {
                $table->rememberToken();
            }
        });

        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now(), 'verified' => 1]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email_verified_at', 'remember_token']);
        });
    }
};
