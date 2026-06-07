<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->cascadeOnDelete();
            $table->foreignId('appointment_id')
                  ->constrained('appointments')
                  ->cascadeOnDelete();

            // Blood Tests
            $table->string('blood_group')->nullable();
            $table->enum('hbsag', ['negative', 'positive', 'pending'])->default('pending');
            $table->enum('vdrl', ['negative', 'positive', 'pending'])->default('pending');
            $table->enum('hiv', ['negative', 'positive', 'pending'])->default('pending');

            // CBC
            $table->string('hemoglobin')->nullable();
            $table->string('wbc')->nullable();
            $table->string('platelet')->nullable();

            // Urine
            $table->enum('urine_analysis', ['normal', 'abnormal', 'pending'])->default('pending');

            // X-Ray
            $table->enum('xray_result', ['normal', 'abnormal', 'pending'])->default('pending');
            $table->string('xray_image_path')->nullable();

            // Physical
            $table->string('blood_pressure')->nullable();
            $table->string('pulse')->nullable();
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->enum('vision', ['normal', 'abnormal', 'pending'])->default('pending');

            // Review
            $table->foreignId('reviewed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->enum('overall_status', ['fit', 'unfit', 'pending'])->default('pending');
            $table->text('doctor_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};