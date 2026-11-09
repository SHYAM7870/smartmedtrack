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
        // 1. Add quantity_reserved to raw_materials if not present
        Schema::table('raw_materials', function (Blueprint $table) {
            if (!Schema::hasColumn('raw_materials', 'quantity_reserved')) {
                $table->decimal('quantity_reserved', 12, 3)->default(0)->after('quantity_consumed');
            }
        });

        // 2. Add quantity_reserved to product_batches if not present
        Schema::table('product_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('product_batches', 'quantity_reserved')) {
                $table->integer('quantity_reserved')->default(0)->after('quantity');
            }
        });

        // 3. Stock Reservations Table
        Schema::create('stock_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('reservation_code')->unique(); // e.g. RES-2026-0001
            $table->enum('inventory_type', ['raw_material', 'finished_batch']);
            $table->foreignId('raw_material_id')->nullable()->constrained('raw_materials')->onDelete('set null');
            $table->foreignId('product_batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
            $table->decimal('reserved_quantity', 14, 3);
            $table->string('unit')->default('units');
            $table->string('purpose')->default('production_plan'); // production_plan, distributor_order, qc_quarantine, internal_testing, manual
            $table->string('reference_id')->nullable(); // e.g. PP-2026-0001 or ORD-9821
            $table->string('reserved_for'); // e.g. Production Plan #PP-2026-0001 (Amoxicillin 500mg)
            $table->enum('status', ['active', 'consumed', 'released', 'cancelled'])->default('active');
            $table->date('reserved_until')->nullable();
            $table->string('reserved_by')->nullable(); // Operator / Planner name
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_reservations');

        Schema::table('product_batches', function (Blueprint $table) {
            $table->dropColumn(['quantity_reserved']);
        });

        Schema::table('raw_materials', function (Blueprint $table) {
            $table->dropColumn(['quantity_reserved']);
        });
    }
};
