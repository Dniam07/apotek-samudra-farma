<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->unique()->constrained('consultations')->cascadeOnDelete();
            $table->foreignId('pharmacist_id')->constrained('users')->restrictOnDelete();
            $table->enum('response_type', ['informasi', 'edukasi', 'rekomendasi', 'rujukan']);
            $table->text('message');
            $table->foreignId('recommended_medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
            $table->text('dosage_instruction')->nullable();
            $table->string('attachment_path', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_responses');
    }
};
