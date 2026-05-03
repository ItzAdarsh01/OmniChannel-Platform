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
        Schema::table('frt_area_details', function (Blueprint $table) {
            $table->dropColumn('area_name');
            $table->integer('area_id')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('frt_area_details', function (Blueprint $table) {
            $table->dropColumn('area_id');
            $table->string('area_name')->after('id');
        });
    }
};
