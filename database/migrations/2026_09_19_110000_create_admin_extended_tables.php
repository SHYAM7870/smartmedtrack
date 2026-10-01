<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Incident Investigations
        if (!Schema::hasTable('investigations')) {
            Schema::create('investigations', function (Blueprint $table) {
                $table->id();
                $table->string('case_number')->unique();
                $table->string('title');
                $table->text('description');
                $table->string('incident_type')->default('counterfeit_scan'); // counterfeit_scan, quality_breach, unauthorized_distribution, cold_chain_failure
                $table->string('priority')->default('high'); // critical, high, medium, low
                $table->string('status')->default('open'); // open, under_investigation, evidence_collected, resolved_cleared, escalated_to_recall
                $table->string('assigned_investigator')->nullable();
                $table->foreignId('target_batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
                $table->foreignId('target_user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->text('findings')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamps();
            });
        }

        // 2. Regulatory & Compliance Safety Alerts
        if (!Schema::hasTable('regulatory_alerts')) {
            Schema::create('regulatory_alerts', function (Blueprint $table) {
                $table->id();
                $table->string('alert_code')->unique();
                $table->string('title');
                $table->text('message');
                $table->string('target_role')->default('all'); // all, manufacturer, distributor_pharmacy
                $table->string('severity')->default('high'); // critical, high, medium, info
                $table->boolean('active')->default(true);
                $table->timestamp('published_at')->useCurrent();
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamps();
            });
        }

        // 3. Platform Settings & Controlled Document Rules
        if (!Schema::hasTable('platform_settings')) {
            Schema::create('platform_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('category')->default('general'); // general, notification_template, controlled_document_rule, security_policy
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
        Schema::dropIfExists('regulatory_alerts');
        Schema::dropIfExists('investigations');
    }
};
