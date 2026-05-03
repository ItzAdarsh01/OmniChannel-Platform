<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExpiryDateToUserRegistrationMasterTable extends Migration
{
    public function up()
    {
        Schema::table('user_registration_master', function (Blueprint $table) {
            $table->timestamp('expiry_date')->nullable(); // Add expiry_date column as a timestamp
        });
    }

    public function down()
    {
        Schema::table('user_registration_master', function (Blueprint $table) {
            $table->dropColumn('expiry_date'); // Remove expiry_date column if rolling back
        });
    }
}
