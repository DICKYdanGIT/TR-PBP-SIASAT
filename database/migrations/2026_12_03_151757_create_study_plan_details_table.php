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
        Schema::create('study_plan_details', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_score', 5, 2)->nullable();
            $table->string('grade_letter', 2)->nullable();
            $table->boolean('is_passed')->default(false)->nullable();
            $table->foreignId('study_plan_id')->constrained('study_plans')->cascadeOnDelete();;
            $table->foreignId('lecturer_course_id')->constrained('lecturer_courses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_plan_details');
    }
};
