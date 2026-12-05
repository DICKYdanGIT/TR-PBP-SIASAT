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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_number')->unique();
            $table->string('name')->nullable();
            $table->unsignedSmallInteger('batch_of')->nullable();
            $table->unsignedTinyInteger('current_semester')->nullable();
            $table->integer('total_credits')->nullable();
            $table->string('email')->unique()->nullable();
            $table->decimal('cummulative_gpa', 3, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('study_program_id')->nullable()->constrained('study_programs');
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
