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
        Schema::table('distributor_profiles', function (Blueprint $table) {
            $table->string('registration_number')->nullable()->after('organization_type');
            $table->string('tax_gst_number')->nullable()->after('license_number');
            $table->string('warehouse_location')->nullable()->after('address');
            $table->string('contact_number')->nullable()->after('pin_code');
            $table->string('official_email')->nullable()->after('contact_number');
            $table->string('authorized_person')->nullable()->after('official_email');
            $table->text('certifications')->nullable()->after('authorized_person');
            $table->string('documents')->nullable()->after('certifications');
            $table->string('logo')->nullable()->after('documents');
            $table->string('cold_storage_capacity')->nullable()->after('logo');
            $table->string('gdp_license')->nullable()->after('cold_storage_capacity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('distributor_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'registration_number',
                'tax_gst_number',
                'warehouse_location',
                'contact_number',
                'official_email',
                'authorized_person',
                'certifications',
                'documents',
                'logo',
                'cold_storage_capacity',
                'gdp_license',
            ]);
        });
    }
};
