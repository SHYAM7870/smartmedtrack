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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('product_name');
            $table->string('generic_name');
            $table->string('brand_name')->nullable();
            $table->string('category'); // e.g. Antibiotics, Analgesics, Antipyretics, Cardiovascular
            $table->string('dosage_form'); // e.g. Tablet, Capsule, Syrup, Injection, Ointment
            $table->string('strength'); // e.g. 500mg, 10ml, 250mg/5ml
            $table->text('composition')->nullable(); // Active ingredients
            $table->string('unit_of_measurement'); // e.g. Strip, Box, Bottle, Vial, Blister Pack
            $table->enum('classification', ['Prescription (Rx)', 'Over The Counter (OTC)', 'Controlled Substance'])->default('Prescription (Rx)');
            $table->string('storage_conditions')->nullable(); // e.g. Store below 25°C, Protect from moisture
            $table->string('shelf_life')->nullable(); // e.g. 24 Months, 36 Months
            $table->string('manufacturer_name')->nullable();
            $table->string('regulatory_approval_number')->nullable();
            $table->string('registration_number')->nullable();
            $table->text('description')->nullable();
            $table->string('packaging_type')->nullable(); // e.g. Alu-Alu Blister, HDPE Bottle, Glass Vial
            $table->string('product_image')->nullable();
            $table->enum('status', ['active', 'inactive', 'discontinued', 'under_review'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
