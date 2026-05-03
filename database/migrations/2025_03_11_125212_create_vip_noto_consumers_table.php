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
        Schema::create('vip_noto_consumers', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('mobile_no'); // Stores mobile numbers
            $table->string('consumer_no'); // Stores consumer numbers
            $table->tinyInteger('type')->unsigned; // Stores type of consumer (VIP, regular, etc.)
            $table->string('status'); // Stores status (active, inactive, etc.)
            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vip_noto_consumers');
    }
};
