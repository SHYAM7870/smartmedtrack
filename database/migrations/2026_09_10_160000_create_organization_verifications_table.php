<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('organization_verifications')) {
            Schema::create('organization_verifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');

                // Checklist booleans — each item the admin must review
                $table->boolean('check_org_info')->default(false);
                $table->boolean('check_license')->default(false);
                $table->boolean('check_registration_cert')->default(false);
                $table->boolean('check_supporting_docs')->default(false);
                $table->boolean('check_validity_expiry')->default(false);
                $table->boolean('check_submitted_info')->default(false);

                // License & certificate validity
                $table->date('license_expiry_date')->nullable();
                $table->date('registration_cert_expiry')->nullable();
                $table->boolean('documents_authentic')->nullable();  // null = not reviewed

                // Reviewer notes per section
                $table->text('notes_org_info')->nullable();
                $table->text('notes_license')->nullable();
                $table->text('notes_documents')->nullable();
                $table->text('notes_general')->nullable();

                // Final decision
                $table->string('verification_status')->default('pending');
                // pending | in_review | approved | rejected | more_docs_requested

                $table->text('rejection_reason')->nullable();
                $table->text('additional_docs_required')->nullable();

                // Risk score computed from checks (0-100)
                $table->integer('risk_score')->default(0);

                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_verifications');
    }
};
