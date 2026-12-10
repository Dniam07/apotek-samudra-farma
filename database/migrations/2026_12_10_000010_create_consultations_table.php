<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('consultation_services')->restrictOnDelete();
            $table->foreignId('medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
            $table->unsignedTinyInteger('patient_age')->nullable();
            $table->decimal('patient_weight_kg', 5, 2)->nullable();
            $table->string('allergies', 255)->nullable();
            $table->string('current_medications', 255)->nullable();
            $table->text('complaint');
            $table->boolean('has_red_flag')->default(false);
            $table->enum('status', ['menunggu', 'ditanggapi', 'rujukan_medis'])->default('menunggu')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
