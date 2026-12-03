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
        Schema::create('course_details', function (Blueprint $table) {
            $table->id();
            $table->string('day');
            $table->time('time_start');
            $table->time('time_end');
            $table->string('room');
            $table->string('room_code');
            $table->boolean('status')->default(true);
            $table->boolean('is_share')->default(false);
            $table->foreignId('lecturer_course_id')->constrained('lecturer_courses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_details');
    }
};
