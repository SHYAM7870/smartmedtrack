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
        // 1. Quality Tests Table
        Schema::create('quality_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_batch_id')->constrained('product_batches')->onDelete('cascade');
            $table->string('test_code')->unique(); // e.g. QC-2026-0001
            $table->string('test_type'); // e.g. Assay / Potency, Dissolution, Sterility, Microbial, Full Release QC
            $table->string('sample_size')->nullable(); // e.g. 20 Tablets, 100 mL
            $table->date('tested_at');
            $table->string('testing_laboratory')->nullable();
            $table->string('analyst_name');
            $table->string('reviewer_name')->nullable();
            $table->json('parameters')->nullable(); // Multi-parameter test matrix
            $table->enum('test_result', ['passed', 'failed', 'inconclusive', 'pending_review'])->default('passed');
            $table->string('coa_file')->nullable(); // Certificate of Analysis file upload
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // 2. Add quality release/hold tracking columns to product_batches if not present
        Schema::table('product_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('product_batches', 'released_at')) {
                $table->timestamp('released_at')->nullable()->after('recalled_at');
            }
            if (!Schema::hasColumn('product_batches', 'released_by')) {
                $table->foreignId('released_by')->nullable()->constrained('users')->onDelete('set null')->after('released_at');
            }
            if (!Schema::hasColumn('product_batches', 'release_notes')) {
                $table->text('release_notes')->nullable()->after('released_by');
            }
            if (!Schema::hasColumn('product_batches', 'held_at')) {
                $table->timestamp('held_at')->nullable()->after('release_notes');
            }
            if (!Schema::hasColumn('product_batches', 'hold_reason')) {
                $table->text('hold_reason')->nullable()->after('held_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_batches', function (Blueprint $table) {
            $table->dropForeign(['released_by']);
            $table->dropColumn(['released_at', 'released_by', 'release_notes', 'held_at', 'hold_reason']);
        });

        Schema::dropIfExists('quality_tests');
    }
};
