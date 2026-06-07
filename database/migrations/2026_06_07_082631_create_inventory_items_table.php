<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();

            $table->string('name');                        // e.g. "HBsAg Reagent Kit"
            $table->string('category');                    // e.g. "blood_test", "xray", "consumable"
            $table->string('unit');                        // e.g. "kit", "tube", "piece"
            $table->integer('quantity_in_stock')->default(0);
            $table->integer('minimum_stock_level');        // alert threshold
            $table->integer('quantity_per_test')->default(1); // auto-deduct amount per test
            $table->date('expiry_date')->nullable();
            $table->string('supplier_name')->nullable();
            $table->decimal('unit_cost', 10, 2)->nullable();

            $table->enum('status', ['available', 'low_stock', 'out_of_stock'])
                  ->default('available');

            $table->foreignId('added_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};