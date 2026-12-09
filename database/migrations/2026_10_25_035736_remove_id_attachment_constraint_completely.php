<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. MySQL only: drop the hidden CHECK constraint.
        // PostgreSQL does not have this syntax, so we skip it there.
        if (DB::getDriverName() === 'mysql') {
            try {
                DB::statement('ALTER TABLE soft_copy_requests DROP CHECK `soft_copy_requests.id_attachment`');
            } catch (\Exception $e) {
                // Ignore if name differs
            }
        }

        // 2. Make the column a nullable string (works on MySQL and PostgreSQL)
        Schema::table('soft_copy_requests', function (Blueprint $table) {
            $table->string('id_attachment')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Nothing needed here
    }
};
