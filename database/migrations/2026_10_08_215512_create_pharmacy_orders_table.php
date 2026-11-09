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
        Schema::create('pharmacy_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // e.g. RX-ORD-2026-001
            $table->foreignId('distributor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('pharmacy_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('pharmacy_name');
            $table->string('pharmacy_license')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->text('delivery_address');
            $table->date('order_date');
            $table->date('requested_delivery_date')->nullable();
            $table->enum('priority', ['normal', 'high', 'urgent'])->default('normal');
            $table->string('payment_status')->default('pending_invoice'); // pending_invoice, paid, credit_30_days, cod
            $table->decimal('total_amount', 14, 2)->default(0.00);
            $table->enum('status', ['pending', 'approved', 'processing', 'dispatched', 'delivered', 'rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('approval_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('pharmacy_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_order_id')->constrained('pharmacy_orders')->onDelete('cascade');
            $table->foreignId('inventory_id')->nullable()->constrained('distributor_inventories')->onDelete('set null');
            $table->string('item_name');
            $table->string('dosage_form')->default('Tablet');
            $table->string('strength')->nullable();
            $table->string('batch_number')->nullable();
            $table->integer('quantity_ordered');
            $table->integer('quantity_fulfilled')->default(0);
            $table->decimal('unit_price', 10, 2)->default(0.00);
            $table->decimal('total_price', 12, 2)->default(0.00);
            $table->string('unit_of_measurement')->default('Boxes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_order_items');
        Schema::dropIfExists('pharmacy_orders');
    }
};
