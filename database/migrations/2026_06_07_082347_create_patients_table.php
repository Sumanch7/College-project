<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Personal Info
            $table->string('full_name');
            $table->string('passport_number')->unique();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('nationality')->default('Nepali');
            $table->string('phone');
            $table->string('address');
            $table->string('district');

            // Employment Info
            $table->string('destination_country')->nullable();
            $table->string('visa_type')->nullable();

            // Manpower Agency link
            $table->foreignId('agency_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->enum('status', ['registered', 'in_progress', 'completed', 'failed'])
                  ->default('registered');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};