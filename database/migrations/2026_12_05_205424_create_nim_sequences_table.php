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
        Schema::create('nim_sequences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->constrained('study_programs')->restrictOnDelete();
            $table->year('batch_of');
            $table->unsignedInteger('last_sequence')->default(0);
            $table->timestamps();
            $table->unique(['study_program_id', 'batch_of'],'nim_sequences_program_batch_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nim_sequences');
    }
};
