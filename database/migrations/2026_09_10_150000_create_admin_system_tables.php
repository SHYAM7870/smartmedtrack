<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Product Batches
        if (!Schema::hasTable('product_batches')) {
            Schema::create('product_batches', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('batch_number')->unique();
                $table->string('gtin')->nullable();
                $table->date('manufacturing_date');
                $table->date('expiry_date');
                $table->integer('quantity');
                $table->string('unit_of_measurement')->default('units');
                $table->string('status')->default('active'); // active, recalled, expired, quarantined
                $table->text('recall_reason')->nullable();
                $table->timestamp('recalled_at')->nullable();
                $table->string('qr_code_secret')->nullable();
                $table->timestamps();
            });
        }

        // 2. Shipments
        if (!Schema::hasTable('shipments')) {
            Schema::create('shipments', function (Blueprint $table) {
                $table->id();
                $table->string('tracking_number')->unique();
                $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('receiver_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('receiver_name');
                $table->foreignId('batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
                $table->string('product_name');
                $table->integer('quantity');
                $table->string('origin_address');
                $table->string('destination_address');
                $table->string('status')->default('in_transit'); // in_transit, delivered, held_customs, delayed, cancelled
                $table->timestamp('dispatched_at')->nullable();
                $table->timestamp('estimated_delivery')->nullable();
                $table->timestamp('delivered_at')->nullable();
                $table->boolean('temperature_alert')->default(false);
                $table->timestamps();
            });
        }

        // 3. Verification Logs
        if (!Schema::hasTable('verification_logs')) {
            Schema::create('verification_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('batch_id')->nullable()->constrained('product_batches')->onDelete('set null');
                $table->string('serial_number');
                $table->string('product_name')->nullable();
                $table->string('scanned_by_type')->default('consumer'); // consumer, pharmacy, distributor, inspector
                $table->string('location_city')->nullable();
                $table->string('location_country')->default('United States');
                $table->string('ip_address')->nullable();
                $table->string('result')->default('genuine'); // genuine, suspicious, counterfeit, expired, recalled
                $table->integer('risk_score')->default(0);
                $table->string('alert_message')->nullable();
                $table->boolean('resolved')->default(false);
                $table->foreignId('resolved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamps();
            });
        }

        // 4. Complaints & Adverse Events
        if (!Schema::hasTable('complaints')) {
            Schema::create('complaints', function (Blueprint $table) {
                $table->id();
                $table->string('complaint_ticket')->unique();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('reporter_name');
                $table->string('reporter_email');
                $table->string('reporter_type')->default('pharmacy'); // pharmacy, distributor, consumer, hospital
                $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
                $table->string('batch_number')->nullable();
                $table->string('title');
                $table->text('description');
                $table->string('severity')->default('medium'); // critical, high, medium, low
                $table->string('status')->default('pending'); // pending, investigating, resolved, escalated_to_recall
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }

        // 5. System Audit Logs
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('action');
                $table->string('category')->default('system'); // organization, batch, shipment, security, compliance
                $table->string('entity_type')->nullable();
                $table->unsignedBigInteger('entity_id')->nullable();
                $table->text('details')->nullable();
                $table->string('ip_address')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('verification_logs');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('product_batches');
    }
};
