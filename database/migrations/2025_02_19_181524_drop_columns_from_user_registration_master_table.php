<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnsFromUserRegistrationMasterTable extends Migration
{
    public function up()
    {
        Schema::table('user_registration_master', function (Blueprint $table) {
            // Drop columns that you want to remove
            $table->dropColumn(['otp', 'expiry_date']);
        });
    }

    public function down()
    {
        Schema::table('user_registration_master', function (Blueprint $table) {
            // Add back the columns if you need to roll back the migration
            $table->string('otp'); // Adjust type accordingly
            $table->timestamp('expiry_date'); // Adjust type accordingly
        });
    }
}
