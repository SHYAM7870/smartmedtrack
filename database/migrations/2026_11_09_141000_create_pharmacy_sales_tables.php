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
        Schema::create('pharmacy_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('invoice_number')->unique();
            $table->string('customer_name')->default('Walk-in Customer');
            $table->string('customer_phone')->nullable();
            $table->string('doctor_name')->nullable();
            $table->string('prescription_number')->nullable();
            $table->string('prescription_file')->nullable();
            $table->enum('payment_method', ['cash', 'card', 'insurance', 'upi'])->default('cash');
            $table->enum('payment_status', ['completed', 'pending', 'refunded'])->default('completed');
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->decimal('discount_amount', 10, 2)->default(0.00);
            $table->decimal('tax_amount', 10, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamp('dispensed_at');
            $table->timestamps();
        });

        Schema::create('pharmacy_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_sale_id')->constrained('pharmacy_sales')->onDelete('cascade');
            $table->foreignId('pharmacy_inventory_id')->nullable()->constrained('pharmacy_inventories')->onDelete('set null');
            $table->string('item_name');
            $table->string('dosage_form')->default('Tablet');
            $table->string('strength')->nullable();
            $table->string('batch_number')->nullable();
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2)->default(0.00);
            $table->decimal('total_price', 12, 2)->default(0.00);
            $table->string('dosage_instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_sale_items');
        Schema::dropIfExists('pharmacy_sales');
    }
};
