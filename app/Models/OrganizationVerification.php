<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationVerification extends Model
{
    protected $fillable = [
        'organization_id',
        'reviewed_by',
        'check_org_info',
        'check_license',
        'check_registration_cert',
        'check_supporting_docs',
        'check_validity_expiry',
        'check_submitted_info',
        'license_expiry_date',
        'registration_cert_expiry',
        'documents_authentic',
        'notes_org_info',
        'notes_license',
        'notes_documents',
        'notes_general',
        'verification_status',
        'rejection_reason',
        'additional_docs_required',
        'risk_score',
        'submitted_at',
        'reviewed_at',
    ];

    protected $casts = [
        'check_org_info'           => 'boolean',
        'check_license'            => 'boolean',
        'check_registration_cert'  => 'boolean',
        'check_supporting_docs'    => 'boolean',
        'check_validity_expiry'    => 'boolean',
        'check_submitted_info'     => 'boolean',
        'documents_authentic'      => 'boolean',
        'license_expiry_date'      => 'date',
        'registration_cert_expiry' => 'date',
        'submitted_at'             => 'datetime',
        'reviewed_at'              => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(User::class, 'organization_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** Compute how many checklist items are ticked */
    public function checksCompleted(): int
    {
        $checks = ['check_org_info','check_license','check_registration_cert',
                   'check_supporting_docs','check_validity_expiry','check_submitted_info'];
        return collect($checks)->filter(fn($c) => $this->$c)->count();
    }

    public function totalChecks(): int
    {
        return 6;
    }
}
