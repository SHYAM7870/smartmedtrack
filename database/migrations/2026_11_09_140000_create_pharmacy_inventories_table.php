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
        Schema::create('pharmacy_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('distributor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->foreignId('product_batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
            $table->string('item_name');
            $table->string('generic_name')->nullable();
            $table->string('category')->default('General');
            $table->string('dosage_form')->default('Tablet');
            $table->string('strength')->nullable();
            $table->string('batch_number');
            $table->integer('current_stock')->default(0);
            $table->integer('reorder_level')->default(20);
            $table->string('shelf_location')->default('Dispensary Bay 1');
            $table->date('expiry_date')->nullable();
            $table->decimal('unit_price', 10, 2)->default(0.00); // retail selling price
            $table->decimal('cost_price', 10, 2)->default(0.00); // wholesale cost price
            $table->string('unit_of_measurement')->default('Boxes');
            $table->enum('status', ['in_stock', 'low_stock', 'out_of_stock', 'quarantined', 'recalled', 'expired'])->default('in_stock');
            $table->string('supplier_name')->nullable();
            $table->string('barcode_gtin')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_inventories');
    }
};
