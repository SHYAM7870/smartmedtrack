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
        Schema::create('distributor_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->foreignId('product_batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
            $table->string('item_name');
            $table->string('generic_name')->nullable();
            $table->string('category')->default('General');
            $table->string('dosage_form')->default('Tablet');
            $table->string('strength')->nullable();
            $table->string('batch_number');
            $table->integer('current_stock')->default(0);
            $table->integer('reorder_level')->default(50);
            $table->string('storage_location')->default('Main Bay 1');
            $table->date('expiry_date')->nullable();
            $table->decimal('unit_price', 10, 2)->default(0.00);
            $table->string('unit_of_measurement')->default('Boxes');
            $table->string('status')->default('in_stock'); // in_stock, low_stock, out_of_stock, quarantined, expired
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('inventory_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('distributor_inventories')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('adjustment_type'); // restock, intake, dispatch, count_reconciliation, damage_writeoff, expired_quarantine
            $table->integer('quantity_before');
            $table->integer('quantity_change');
            $table->integer('quantity_after');
            $table->string('reason');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustments');
        Schema::dropIfExists('distributor_inventories');
    }
};
