gen<?php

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
        Schema::create('student_details', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number');
            $table->string('bank_number');
            $table->string('bank_name');
            $table->string('family_card_number');
            $table->string('national_id_number');
            $table->date('date_of_birth');
            $table->string('city_of_birth');
            $table->string('address');
            $table->boolean('gender');
            $table->foreignId('student_id')->constrained('students');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_details');
    }
};
