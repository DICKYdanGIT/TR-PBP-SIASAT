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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->integer('meeting_number')->unique();
            $table->foreignId('attendance_status_id')->constrained('attendance_status');
            $table->date('attendance_date');
            $table->time('attendance_time')->nullable();
            $table->text('lesson_material')->nullable();
            $table->string('task_title')->nullable();
            $table->text('task_description')->nullable();
            $table->decimal('task_score', 5, 2)->nullable();
            $table->foreignId('study_plan_detail_id')->unique()->constrained('study_plan_details');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
