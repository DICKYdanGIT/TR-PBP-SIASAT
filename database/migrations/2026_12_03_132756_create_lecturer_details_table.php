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
        Schema::create('lecturer_details', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number');
            $table->string('bank_number');
            $table->string('bank_name');
            $table->boolean('gender');
            $table->integer('education_level');
            $table->foreignId('lecturer_id')->constrained('lecturers');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecturer_details');
    }
};
