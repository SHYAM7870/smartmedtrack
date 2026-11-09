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
        Schema::table('shipments', function (Blueprint $table) {
            $table->integer('received_quantity')->nullable()->after('quantity');
            $table->string('receiving_status')->default('pending')->after('status'); // pending, verified_quantity, accepted, issue_reported
            $table->text('issue_type')->nullable()->after('receiving_status'); // damaged_packaging, quantity_mismatch, seal_broken, temperature_violation, wrong_product
            $table->text('issue_description')->nullable()->after('issue_type');
            $table->timestamp('received_at')->nullable()->after('delivered_at');
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null')->after('received_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropForeign(['received_by']);
            $table->dropColumn([
                'received_quantity',
                'receiving_status',
                'issue_type',
                'issue_description',
                'received_at',
                'received_by',
            ]);
        });
    }
};
