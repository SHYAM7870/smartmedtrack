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
        // 1. Production Plans Table
        Schema::create('production_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('plan_code')->unique(); // e.g. PP-2026-0001
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('target_batch_number')->nullable();
            $table->decimal('planned_quantity', 14, 2);
            $table->string('unit_of_measurement')->default('units');
            $table->date('planned_start_date');
            $table->date('planned_end_date');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->enum('status', ['draft', 'scheduled', 'in_progress', 'completed', 'cancelled'])->default('draft');
            $table->string('assigned_line')->nullable(); // e.g. Line A, Tablet Press #3
            $table->string('supervisor_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Production Plan Items Table (Planned BOM)
        Schema::create('production_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_plan_id')->constrained('production_plans')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('planned_quantity', 14, 3);
            $table->string('unit')->default('kg');
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // 3. Production Records Table (Execution / BPR)
        Schema::create('production_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('production_plan_id')->nullable()->constrained('production_plans')->onDelete('set null');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('product_batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
            $table->string('record_code')->unique(); // e.g. PR-2026-0001
            $table->string('batch_number');
            $table->date('manufacturing_date');
            $table->date('expiry_date');
            $table->decimal('quantity_produced', 14, 2); // Good units produced
            $table->decimal('quantity_rejected', 14, 2)->default(0); // Scrap / defect
            $table->string('unit_of_measurement')->default('units');
            $table->string('production_line')->nullable();
            $table->string('operator_name')->nullable();
            $table->string('supervisor_name')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->enum('quality_status', ['passed', 'pending_qa', 'failed', 'quarantine'])->default('pending_qa');
            $table->text('quality_notes')->nullable();
            $table->enum('status', ['draft', 'in_progress', 'completed', 'cancelled'])->default('completed');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // 4. Production Record Items Table (Actual Raw Materials Consumed)
        Schema::create('production_record_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_record_id')->constrained('production_records')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->string('lot_number')->nullable();
            $table->decimal('quantity_consumed', 14, 3);
            $table->string('unit')->default('kg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_record_items');
        Schema::dropIfExists('production_records');
        Schema::dropIfExists('production_plan_items');
        Schema::dropIfExists('production_plans');
    }
};
