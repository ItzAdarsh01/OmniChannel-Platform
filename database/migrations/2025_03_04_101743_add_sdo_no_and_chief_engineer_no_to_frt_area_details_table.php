<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSdoNoAndChiefEngineerNoToFrtAreaDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('frt_area_details', function (Blueprint $table) {
            // Add new columns
            $table->string('sdo_no')->nullable();  // Add nullable string field for SDO number
            $table->string('chief_engineer_no')->nullable();  // Add nullable string field for Chief Engineer number
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('frt_area_details', function (Blueprint $table) {
            // Drop the added columns
            $table->dropColumn('sdo_no');
            $table->dropColumn('chief_engineer_no');
        });
    }
}
