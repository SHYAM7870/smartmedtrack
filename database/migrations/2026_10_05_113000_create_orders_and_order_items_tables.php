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
        // 1. Orders Table
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // e.g. ORD-2026-0001 or PO-2026-8812
            $table->foreignId('manufacturer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('distributor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('distributor_name');
            $table->string('distributor_email')->nullable();
            $table->string('distributor_phone')->nullable();
            $table->text('shipping_address');
            $table->date('order_date');
            $table->date('requested_delivery_date')->nullable();
            $table->date('expected_dispatch_date')->nullable();
            $table->enum('priority', ['normal', 'high', 'urgent'])->default('normal');
            $table->string('payment_terms')->nullable(); // Net 30, LC, Advance
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->string('currency')->default('USD');
            $table->enum('status', ['pending', 'approved', 'processing', 'shipped', 'delivered', 'rejected', 'cancelled'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('approval_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Order Items Table
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('product_batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
            $table->decimal('quantity_ordered', 12, 2);
            $table->decimal('quantity_fulfilled', 12, 2)->default(0);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('total_price', 14, 2)->default(0);
            $table->string('unit_of_measurement')->default('Boxes');
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
