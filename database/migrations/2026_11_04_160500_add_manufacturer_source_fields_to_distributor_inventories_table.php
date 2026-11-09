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
        Schema::table('distributor_inventories', function (Blueprint $table) {
            $table->string('manufacturer_source_type')->default('existing')->after('product_batch_id'); // 'existing' or 'other'
            $table->foreignId('manufacturer_id')->nullable()->after('manufacturer_source_type')->constrained('users')->nullOnDelete();
            $table->string('custom_manufacturer_name')->nullable()->after('manufacturer_id');
            $table->text('custom_manufacturer_details')->nullable()->after('custom_manufacturer_name');
            $table->string('invoice_file')->nullable()->after('custom_manufacturer_details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('distributor_inventories', function (Blueprint $table) {
            $table->dropForeign(['manufacturer_id']);
            $table->dropColumn([
                'manufacturer_source_type',
                'manufacturer_id',
                'custom_manufacturer_name',
                'custom_manufacturer_details',
                'invoice_file',
            ]);
        });
    }
};
