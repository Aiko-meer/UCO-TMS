<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Email verification is gone: administrators now activate accounts by hand.
 * Every account that already exists belongs to a real staff member, so mark
 * them all active in one pass — nobody should be locked out by this switch.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        DB::table('users')
            ->where(function ($query) {
                $query->where('verified', '!=', 1)->orWhereNull('verified');
            })
            ->update(['verified' => 1]);

        if (Schema::hasColumn('users', 'email_verified_at')) {
            DB::table('users')
                ->whereNull('email_verified_at')
                ->update(['email_verified_at' => now()]);
        }
    }

    public function down(): void
    {
        // No-op: we cannot know which accounts were pending before.
    }
};
