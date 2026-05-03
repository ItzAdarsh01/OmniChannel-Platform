<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('user_registration_master', function (Blueprint $table) {
            $table->id();
            $table->string('FName');
            $table->string('LName');
            $table->string('MobileNo');
            $table->string('Email')->unique();
            $table->string('Password');
            $table->timestamp('CreatedDate')->useCurrent();
            $table->boolean('IsVerified')->default(false);
            $table->timestamp('LastLoginDate')->nullable();
            $table->string('IPAddress')->nullable();
            $table->boolean('Active')->default(true);
            $table->string('HashKey')->nullable();
            $table->string('DeviceRegId')->nullable();
            $table->timestamp('DeactivateDate')->nullable();
            $table->string('token');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_registration_master');
    }
};
