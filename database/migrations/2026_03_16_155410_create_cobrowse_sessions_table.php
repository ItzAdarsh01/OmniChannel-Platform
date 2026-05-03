<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // database/migrations/create_cobrowse_sessions_table.php
        Schema::create('cobrowse_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('room_id')->unique();
            $table->foreignId('agent_id')->constrained('users');
            $table->string('customer_name')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('customer_email')->nullable();
            $table->enum('status', ['pending', 'active', 'ended'])->default('pending');
            $table->string('ip_address')->nullable();          // audit compliance
            $table->timestamp('session_start')->nullable();
            $table->timestamp('session_end')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cobrowse_sessions');
    }
};
