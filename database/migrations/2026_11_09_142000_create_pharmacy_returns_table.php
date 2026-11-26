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
        Schema::create('pharmacy_returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number')->unique(); // e.g. RET-PHARM-2026-001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // pharmacy
            $table->foreignId('distributor_id')->nullable()->constrained('users')->onDelete('set null'); // target distributor
            $table->foreignId('pharmacy_inventory_id')->nullable()->constrained('pharmacy_inventories')->onDelete('set null');
            $table->string('item_name');
            $table->string('batch_number');
            $table->integer('quantity_returned');
            $table->string('return_reason'); // damaged, near_expiry, recalled, overstock, wrong_item
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_returns');
    }
};
