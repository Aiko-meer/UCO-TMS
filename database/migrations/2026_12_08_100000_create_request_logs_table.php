<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 4: one row every time a request is submitted, changes status,
 * is assigned, or is deleted. Written automatically by RequestLogObserver.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_logs', function (Blueprint $table) {
            $table->id();
            $table->string('request_id', 20)->index();   // the reference number
            $table->string('form', 20)->index();         // socmed, layout, production, uzpost, uzpr, photography, trademark, softcopy
            $table->string('event', 20);                 // submitted, status_changed, assigned, unassigned, deleted
            $table->string('from_status', 10)->nullable();
            $table->string('to_status', 10)->nullable();
            $table->string('assigned_to', 50)->nullable(); // employee ID
            $table->foreignId('actor_id')->nullable()->index(); // staff member who did it; null = the requester
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_logs');
    }
};
