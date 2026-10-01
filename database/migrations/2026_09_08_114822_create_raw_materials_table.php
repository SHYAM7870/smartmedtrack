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
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Material Identity
            $table->string('material_name');
            $table->string('material_code')->nullable();
            $table->string('category'); // API, Excipient, Packaging, Solvent, Reagent

            // Supplier Info
            $table->string('supplier_name');
            $table->string('supplier_contact')->nullable();
            $table->string('supplier_email')->nullable();
            $table->string('country_of_origin')->nullable();

            // Lot & Batch Tracking
            $table->string('lot_number');
            $table->string('invoice_number')->nullable();
            $table->date('received_date');
            $table->date('expiry_date');
            $table->date('manufacture_date')->nullable();

            // Quantity & Measurement
            $table->decimal('quantity_received', 12, 3);
            $table->decimal('quantity_available', 12, 3);
            $table->decimal('quantity_consumed', 12, 3)->default(0);
            $table->string('unit'); // kg, g, L, mL, units, pcs

            // Storage
            $table->string('storage_location')->nullable();
            $table->string('storage_conditions')->nullable(); // e.g. 2-8°C refrigerated, ambient dry

            // Quality & Status
            $table->enum('quality_status', ['approved', 'pending_qa', 'under_test', 'rejected', 'quarantined'])->default('pending_qa');
            $table->enum('status', ['available', 'in_use', 'depleted', 'blocked', 'expired'])->default('available');
            $table->text('defect_remarks')->nullable();

            // Certificates / CoA
            $table->string('coa_document')->nullable(); // Certificate of Analysis
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_materials');
    }
};
