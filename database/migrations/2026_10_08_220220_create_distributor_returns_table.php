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
        Schema::create('distributor_returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number')->unique(); // e.g. RET-2026-0001
            $table->foreignId('distributor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('pharmacy_order_id')->nullable()->constrained('pharmacy_orders')->onDelete('set null');
            $table->foreignId('inventory_id')->nullable()->constrained('distributor_inventories')->onDelete('set null');
            $table->string('source_type')->default('pharmacy'); // pharmacy, hospital, clinic, recall_mandate
            $table->string('client_name');
            $table->string('item_name');
            $table->string('batch_number');
            $table->integer('quantity_returned');
            $table->string('return_reason'); // expired_stock, damaged_in_transit, customer_returned, regulatory_recall, wrong_item
            $table->string('condition')->default('unopened_salable'); // unopened_salable, damaged_outer, broken_seal, quarantined
            $table->string('disposition')->default('pending_inspection'); // pending_inspection, restocked_inventory, quarantined_vault, scheduled_destruction, returned_to_manufacturer
            $table->decimal('refund_amount', 10, 2)->default(0.00);
            $table->text('inspection_notes')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distributor_returns');
    }
};
