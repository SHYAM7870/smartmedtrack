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
        Schema::table('manufacturer_profiles', function (Blueprint $table) {
            $table->string('pharma_license')->nullable()->after('license_number');
            $table->string('tax_gst_number')->nullable()->after('registration_number');
            $table->text('factory_location')->nullable()->after('address');
            $table->string('contact_number')->nullable()->after('pin_code');
            $table->string('official_email')->nullable()->after('contact_number');
            $table->string('authorized_person')->nullable()->after('official_email');
            $table->text('certifications')->nullable()->after('authorized_person');
            $table->string('documents')->nullable()->after('certifications');
            $table->string('logo')->nullable()->after('documents');
            $table->string('bank_name')->nullable()->after('logo');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_ifsc_swift')->nullable()->after('bank_account_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manufacturer_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'pharma_license',
                'tax_gst_number',
                'factory_location',
                'contact_number',
                'official_email',
                'authorized_person',
                'certifications',
                'documents',
                'logo',
                'bank_name',
                'bank_account_number',
                'bank_ifsc_swift'
            ]);
        });
    }
};
