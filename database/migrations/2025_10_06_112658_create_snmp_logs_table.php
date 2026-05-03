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
        Schema::create('snmp_logs', function (Blueprint $table) {
            $table->id();
            $table->string('device_name');
            $table->string('host');
            $table->string('uptime')->nullable();
            $table->string('cpu')->nullable();
            $table->string('mem')->nullable();
            $table->timestamp('checked_at')->useCurrent();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('snmp_logs');
    }
};
