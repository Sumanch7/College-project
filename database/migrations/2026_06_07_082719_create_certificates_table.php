<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->cascadeOnDelete();
            $table->foreignId('test_result_id')
                  ->constrained('test_results')
                  ->cascadeOnDelete();
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('certificate_number')->unique(); // e.g. FEMEMS-2026-00001
            $table->enum('fitness_status', ['fit', 'unfit'])->default('fit');
            $table->string('destination_country')->nullable();
            $table->string('pdf_path')->nullable();         // storage path for generated PDF
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->enum('status', [
                'draft',
                'approved',
                'downloaded'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};