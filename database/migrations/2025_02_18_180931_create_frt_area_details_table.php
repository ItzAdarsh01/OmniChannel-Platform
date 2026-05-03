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
        Schema::create('frt_area_details', function (Blueprint $table) {
            $table->id();
            $table->string('area_name');
            $table->string('frt_number'); 
            $table->string('je_number'); 
            $table->string('ae_number'); 
            $table->string('ee_number'); 
            $table->string('se_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frt_area_details');
    }
};
