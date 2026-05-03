<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::create('system_downtimes', function (Blueprint $table) {
            $table->id();
            $table->enum('issue_type', ['network', 'server', 'code']);
            $table->text('description')->nullable();
            $table->dateTime('start_time')->default(DB::raw('CURRENT_TIMESTAMP')); // only set at insert
            $table->dateTime('end_time')->nullable(); // updated manually
            $table->timestamps(); // created_at & updated_at
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_downtimes');
    }
};
