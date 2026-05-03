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
        Schema::create('complaint_master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('complain_type_id');
            $table->text('description')->nullable();
            $table->string('complain_no')->unique();
            $table->string('consumer_no')->nullable();
            $table->string('ho_code')->nullable();
            $table->string('co_code')->nullable();
            $table->string('do_code')->nullable();
            $table->string('sdo-code')->nullable();
            $table->string('complainant_name');
            $table->dateTime('complain_date');
            $table->integer('complaint_status')->default('1');
            $table->dateTime('complain_close_date')->nullable();
            $table->text('closing_comment')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->text('exact_location')->nullable();
            $table->string('mobile_no');
            $table->string('sender_device_id')->nullable();
            $table->string('closed_by_type')->nullable();
            $table->string('photo_filename_one')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_at_location')->default(false);
            $table->string('complain_type');
            $table->string('closing_photo_filename_one')->nullable();
            $table->unsignedBigInteger('user_master_id');
            $table->string('self_complaint');
            $table->string('category');
            $table->string('subcategory');
            $table->string('district');
            $table->string('taluka');
            $table->string('area');
            $table->string('complaint_image')->nullbale();
            $table->string('assigned_reassigned_resolved');
            $table->integer('complaint_source');
            $table->string('photo_before')->nullbale();
            $table->string('photo_after')->nullbale();
            $table->integer('is_grievance')->nullable();
            $table->integer('user_role_id')->nullable();
            $table->integer('complaint_priority')->default('3');
            $table->string('complaint_from')->nullable();
            $table->string('smart_meter_status')->nullable();
            $table->string('hd_ticket_id')->nullable();
            $table->boolean('callback_required')->default(false);
            $table->integer('qa_score')->nullable();
            $table->string('agent_tone')->nullable();
            $table->string('professionalism')->nullable();
            $table->string('clarity')->nullable();
            $table->string('empathy')->nullable();
           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint_master');
    }
};
