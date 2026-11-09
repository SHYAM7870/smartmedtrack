<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('recalls')) {
            Schema::create('recalls', function (Blueprint $table) {
                $table->id();
                $table->string('recall_number')->unique(); // e.g. RCL-2026-XXXXX
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Manufacturer / Initiator
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->foreignId('product_batch_id')->constrained('product_batches')->onDelete('cascade');
                $table->string('title');
                $table->string('recall_class')->default('class_2'); // class_1 (Life threatening), class_2 (Temporary/Reversible health risk), class_3 (Minor defect/compliance)
                $table->string('recall_reason_category')->default('quality_defect'); // quality_defect, contamination, labeling_error, cold_chain_failure, counterfeit_suspected, regulatory_mandate
                $table->text('reason_description');
                $table->text('action_required')->nullable(); // Instructions for distributors/pharmacies/hospitals
                $table->integer('affected_quantity')->default(0);
                $table->integer('returned_quantity')->default(0);
                $table->integer('quarantined_quantity')->default(0);
                $table->integer('destroyed_quantity')->default(0);
                $table->string('status')->default('initiated'); // initiated, in_progress, quarantine_review, completed, closed
                $table->timestamp('initiated_at')->useCurrent();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('recall_returns')) {
            Schema::create('recall_returns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('recall_id')->constrained('recalls')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Manufacturer
                $table->string('return_reference')->unique(); // e.g. RET-2026-XXXX
                $table->string('return_source_type')->default('distributor'); // distributor, pharmacy, hospital, customer
                $table->foreignId('returned_by_user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('source_name'); // Entity / Contact name returning stock
                $table->string('source_location')->nullable();
                $table->integer('quantity_returned');
                $table->string('disposition_status')->default('received'); // received, in_quarantine, destroyed, salvaged
                $table->string('lot_condition')->default('sealed'); // sealed, opened, damaged, expired
                $table->text('inspection_notes')->nullable();
                $table->timestamp('received_at')->useCurrent();
                $table->string('received_by_officer')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('recall_returns');
        Schema::dropIfExists('recalls');
    }
};
