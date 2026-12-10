<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_red_flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->cascadeOnDelete();
            $table->foreignId('red_flag_symptom_id')->constrained('red_flag_symptoms')->cascadeOnDelete();
            $table->unique(['consultation_id', 'red_flag_symptom_id'], 'consultation_red_flag_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_red_flags');
    }
};
