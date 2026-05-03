<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('smart_meter_app_complaint', function (Blueprint $table) {
            $table->id();
            $table->string('complain_no')->unique();
            $table->string('consumer_no');
            $table->string('mobile_no');
            $table->string('complain_type_id')->nullable();
            $table->string('consumer_name')->nullable();
            $table->string('landmark')->nullable();
            $table->text('description')->nullable();
            $table->string('isatlocation')->nullable();
            $table->string('complain_type')->nullable();
            $table->string('userid');
            $table->string('hd_ticket_id')->nullable();
            $table->string('smo_ticket_id')->nullable();
            $table->timestamp('complaint_date')->useCurrent(); 
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('smart_meter_app_complaint');
    }
};