<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('complaint_history_detail', function (Blueprint $table) {
            $table->id();
            $table->string('complain_no');
            $table->unsignedBigInteger('last_complain_owner')->nullable();
            $table->unsignedBigInteger('current_complain_owner');
            $table->text('remarks')->nullable();
            $table->timestamp('original_create_date')->useCurrent();
            $table->timestamp('update_sts_date')->nullable();
            $table->string('complain_sts');
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('complaint_history_detail');
    }
};