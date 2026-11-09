@extends('layouts.admin')

@section('title', 'Verify Organization | SmartMedTrack')
@section('page-title', 'Organization Verification')
@section('page-subtitle', 'Regulatory review — check licenses, documents, validity, and approve or reject the application')

@push('styles')
<style>
/* ── Verification Page Styles ── */
.verify-header-card {
    background: linear-gradient(135deg, #071A33 0%, #0d2d55 60%, #003d5c 100%);
    border: 1px solid rgba(0,191,166,0.2);
    border-radius: 16px;
    padding: 28px 32px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.verify-header-card::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(0,191,166,0.12) 0%, transparent 70%);
    border-radius: 50%;
}
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 100px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.pill-pending       { background: rgba(255,193,7,0.15);  color: #ffc107; border: 1px solid rgba(255,193,7,0.3); }
.pill-approved      { background: rgba(0,191,166,0.15);  color: #00BFA6; border: 1px solid rgba(0,191,166,0.3); }
.pill-rejected      { background: rgba(220,53,69,0.15);  color: #dc3545; border: 1px solid rgba(220,53,69,0.3); }
.pill-in_review     { background: rgba(13,110,253,0.15); color: #4d8eff; border: 1px solid rgba(13,110,253,0.3); }
.pill-more_docs_requested { background: rgba(253,126,20,0.15); color: #fd7e14; border: 1px solid rgba(253,126,20,0.3); }

/* Progress Ring */
.progress-ring-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.progress-ring-wrap svg {
    transform: rotate(-90deg);
}
.progress-ring-text {
    font-size: 1.5rem;
    font-weight: 800;
    color: #00BFA6;
}

/* Checklist Card */
.checklist-card {
    background: #0d1f35;
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 14px;
    overflow: hidden;
}
.checklist-card .card-header-custom {
    background: rgba(0,191,166,0.08);
    border-bottom: 1px solid rgba(0,191,166,0.15);
    padding: 16px 24px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 0.9rem;
    color: #00BFA6;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.check-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 24px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    transition: background 0.2s;
}
.check-item:last-child { border-bottom: none; }
.check-item:hover { background: rgba(255,255,255,0.03); }
.check-item input[type="checkbox"] {
    width: 20px;
    height: 20px;
    margin-top: 2px;
    accent-color: #00BFA6;
    cursor: pointer;
    flex-shrink: 0;
}
.check-item-label {
    flex: 1;
}
.check-item-label strong {
    display: block;
    font-size: 0.9rem;
    color: #e8f0fe;
    margin-bottom: 2px;
}
.check-item-label small {
    color: rgba(255,255,255,0.45);
    font-size: 0.78rem;
    line-height: 1.4;
}
.check-item-label.checked strong { color: #00BFA6; }
.check-item-label.checked small  { color: rgba(0,191,166,0.6); }

/* Document Card */
.doc-card {
    background: #0d1f35;
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 12px;
    padding: 20px;
    height: 100%;
    transition: border-color 0.2s;
}
.doc-card:hover { border-color: rgba(0,191,166,0.3); }
.doc-icon {
    width: 46px; height: 46px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    margin-bottom: 12px;
}
.doc-icon-blue   { background: rgba(13,110,253,0.15); color: #4d8eff; }
.doc-icon-teal   { background: rgba(0,191,166,0.15);  color: #00BFA6; }
.doc-icon-orange { background: rgba(253,126,20,0.15); color: #fd7e14; }
.doc-icon-purple { background: rgba(111,66,193,0.15); color: #a36eff; }
.doc-label  { font-size: 0.75rem; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.06em; }
.doc-value  { font-size: 0.9rem;  color: #e8f0fe; font-weight: 600; margin-top: 2px; word-break: break-word; }
.doc-status { margin-top: 10px; }

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
}
.info-cell {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 8px;
    padding: 12px 16px;
}
.info-cell .label { font-size: 0.72rem; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.06em; }
.info-cell .val   { font-size: 0.88rem; color: #e8f0fe; font-weight: 600; margin-top: 3px; }

/* Decision Panel */
.decision-panel {
    background: linear-gradient(135deg, #0d1f35 0%, #071A33 100%);
    border: 1px solid rgba(0,191,166,0.2);
    border-radius: 14px;
    overflow: hidden;
}
.decision-panel .panel-header {
    background: rgba(0,191,166,0.08);
    border-bottom: 1px solid rgba(0,191,166,0.15);
    padding: 18px 24px;
    font-weight: 700;
    font-size: 0.88rem;
    color: #00BFA6;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
.decision-panel .panel-body { padding: 24px; }

.decision-btn {
    width: 100%; border-radius: 10px; padding: 14px; font-weight: 700;
    font-size: 0.85rem; letter-spacing: 0.04em; text-transform: uppercase;
    border: 2px solid transparent; transition: all 0.2s; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-verify-approve  { background: rgba(0,191,166,0.12); color: #00BFA6; border-color: rgba(0,191,166,0.4); }
.btn-verify-approve:hover { background: #00BFA6; color: #071A33; }
.btn-verify-reject   { background: rgba(220,53,69,0.12); color: #dc3545; border-color: rgba(220,53,69,0.4); }
.btn-verify-reject:hover { background: #dc3545; color: #fff; }
.btn-verify-docs     { background: rgba(253,126,20,0.12); color: #fd7e14; border-color: rgba(253,126,20,0.4); }
.btn-verify-docs:hover { background: #fd7e14; color: #fff; }
.btn-verify-review   { background: rgba(13,110,253,0.12); color: #4d8eff; border-color: rgba(13,110,253,0.4); }
.btn-verify-review:hover { background: #0d6efd; color: #fff; }

/* Expiry Badge */
.expiry-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.75rem; padding: 3px 10px; border-radius: 100px; font-weight: 600;
}
.expiry-ok      { background: rgba(0,191,166,0.12); color: #00BFA6; }
.expiry-warn    { background: rgba(255,193,7,0.12);  color: #ffc107; }
.expiry-expired { background: rgba(220,53,69,0.12);  color: #dc3545; }

/* Risk Score Bar */
.risk-bar-wrap { background: rgba(255,255,255,0.08); border-radius: 100px; height: 8px; overflow: hidden; }
.risk-bar-fill { height: 100%; border-radius: 100px; transition: width 0.6s ease; }
.risk-low  { background: linear-gradient(90deg, #00BFA6, #00e0c6); }
.risk-mid  { background: linear-gradient(90deg, #ffc107, #fd7e14); }
.risk-high { background: linear-gradient(90deg, #fd7e14, #dc3545); }

/* Form controls inside dark card */
.form-control-dark {
    background: rgba(255,255,255,0.05) !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    color: #e8f0fe !important;
    border-radius: 8px;
}
.form-control-dark:focus {
    background: rgba(255,255,255,0.08) !important;
    border-color: rgba(0,191,166,0.5) !important;
    box-shadow: 0 0 0 3px rgba(0,191,166,0.1) !important;
    color: #fff !important;
}
.form-control-dark::placeholder { color: rgba(255,255,255,0.3) !important; }
.form-label-custom { font-size: 0.78rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }

/* Timeline for audit */
.timeline-item {
    display: flex; gap: 12px; padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.timeline-item:last-child { border-bottom: none; }
.timeline-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: #00BFA6; margin-top: 6px; flex-shrink: 0;
}
</style>
@endpush

@section('content')

@php
    $statusLabel = [
        'pending'              => 'Pending Review',
        'in_review'            => 'In Review',
        'approved'             => 'Approved',
        'rejected'             => 'Rejected',
        'more_docs_requested'  => 'Docs Requested',
    ];
    $vs = $verification->verification_status ?? 'pending';
    $profile = $org->role === 'manufacturer' ? $org->manufacturerProfile : $org->distributorProfile;
    $orgType = $org->role === 'manufacturer' ? 'Manufacturer'
        : (($profile && $profile->organization_type === 'pharmacy') ? 'Pharmacy' : 'Distributor');

    // Expiry helpers
    $licenseExpiry = $verification->license_expiry_date;
    $certExpiry    = $verification->registration_cert_expiry;
    $today         = now();
    $licenseClass  = $licenseExpiry ? ($licenseExpiry->isPast() ? 'expiry-expired' : ($licenseExpiry->diffInDays($today) < 90 ? 'expiry-warn' : 'expiry-ok')) : '';
    $certClass     = $certExpiry    ? ($certExpiry->isPast()    ? 'expiry-expired' : ($certExpiry->diffInDays($today)    < 90 ? 'expiry-warn' : 'expiry-ok')) : '';

    // Risk score
    $rs = $verification->risk_score ?? 0;
    $riskClass = $rs < 34 ? 'risk-low' : ($rs < 67 ? 'risk-mid' : 'risk-high');
    $riskLabel = $rs < 34 ? 'Low Risk' : ($rs < 67 ? 'Moderate Risk' : 'High Risk');
    $riskColor = $rs < 34 ? '#00BFA6' : ($rs < 67 ? '#ffc107' : '#dc3545');

    // Checks completed
    $checksCompleted = 0;
    foreach(['check_org_info','check_license','check_registration_cert','check_supporting_docs','check_validity_expiry','check_submitted_info'] as $c) {
        if ($verification->$c) $checksCompleted++;
    }
    $ringPct = round(($checksCompleted / 6) * 100);
    $circumference = 2 * 3.14159 * 38;
    $dashOffset = $circumference - ($ringPct / 100) * $circumference;
@endphp

{{-- ALERTS --}}
@if(session('success_message'))
<div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center gap-2"
     style="background:rgba(0,191,166,0.12);border:1px solid rgba(0,191,166,0.3);color:#00BFA6;border-radius:10px;">
    <i class="bi bi-check-circle-fill fs-5"></i>
    <div>{{ session('success_message') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1) sepia(1) saturate(5) hue-rotate(120deg);"></button>
</div>
@endif
@if(session('info_message'))
<div class="alert alert-info alert-dismissible fade show mb-4 d-flex align-items-center gap-2"
     style="background:rgba(13,110,253,0.12);border:1px solid rgba(13,110,253,0.3);color:#4d8eff;border-radius:10px;">
    <i class="bi bi-info-circle-fill fs-5"></i>
    <div>{{ session('info_message') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1) sepia(1) saturate(5) hue-rotate(200deg);"></button>
</div>
@endif

{{-- BREADCRUMB --}}
<nav class="mb-4" style="font-size:0.82rem; color:rgba(255,255,255,0.4);">
    <a href="{{ route('admin.organizations') }}" style="color:rgba(0,191,166,0.8); text-decoration:none;">Organizations</a>
    <span class="mx-2">›</span>
    <a href="{{ route('admin.organizations.show', $org->id) }}" style="color:rgba(0,191,166,0.8); text-decoration:none;">{{ $org->organization_name }}</a>
    <span class="mx-2">›</span>
    <span style="color:#fff;">Verification</span>
</nav>

{{-- ══ HEADER CARD ══ --}}
<div class="verify-header-card mb-4">
    <div class="row align-items-center g-4">
        <div class="col-auto">
            <div style="width:70px;height:70px;border-radius:14px;background:rgba(0,191,166,0.15);border:2px solid rgba(0,191,166,0.3);
                        display:flex;align-items:center;justify-content:center;font-size:2rem;">
                @if($orgType === 'Manufacturer') 🏭
                @elseif($orgType === 'Pharmacy') 🏥
                @else 🚚 @endif
            </div>
        </div>
        <div class="col">
            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <h2 class="mb-0 fw-800" style="font-size:1.5rem;">{{ $org->organization_name }}</h2>
                <span class="status-pill pill-{{ $vs }}">
                    <i class="bi bi-circle-fill" style="font-size:6px;"></i>
                    {{ $statusLabel[$vs] ?? $vs }}
                </span>
            </div>
            <div style="color:rgba(255,255,255,0.55); font-size:0.85rem;" class="mb-2">
                {{ $orgType }} &nbsp;·&nbsp; {{ $org->email }} &nbsp;·&nbsp; Registered {{ $org->created_at->format('d M Y') }}
            </div>
            @if($verification->reviewed_at)
            <div style="font-size:0.78rem; color:rgba(0,191,166,0.7);">
                <i class="bi bi-clock-history me-1"></i>
                Last reviewed {{ $verification->reviewed_at->diffForHumans() }}
                @if($verification->reviewer) by {{ $verification->reviewer->name }} @endif
            </div>
            @endif
        </div>

        {{-- Progress Ring --}}
        <div class="col-auto text-center">
            <div class="progress-ring-wrap">
                <svg width="90" height="90" viewBox="0 0 90 90">
                    <circle cx="45" cy="45" r="38" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="8"/>
                    <circle cx="45" cy="45" r="38" fill="none" stroke="#00BFA6" stroke-width="8"
                            stroke-dasharray="{{ $circumference }}"
                            stroke-dashoffset="{{ $dashOffset }}"
                            stroke-linecap="round"/>
                    <text x="45" y="52" text-anchor="middle" fill="#00BFA6" font-size="18" font-weight="800"
                          style="transform:rotate(90deg) translate(0px,-90px);">
                        {{ $ringPct }}%
                    </text>
                </svg>
                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);margin-top:4px;">
                    {{ $checksCompleted }}/6 Checks
                </div>
            </div>
        </div>

        {{-- Risk Score --}}
        <div class="col-auto" style="min-width:160px;">
            <div style="font-size:0.7rem;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Risk Score</div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span style="font-size:1.8rem;font-weight:800;color:{{ $riskColor }};">{{ $rs }}</span>
                <span style="font-size:0.75rem;color:{{ $riskColor }};">/100</span>
            </div>
            <div class="risk-bar-wrap">
                <div class="risk-bar-fill {{ $riskClass }}" style="width:{{ $rs }}%;"></div>
            </div>
            <div style="font-size:0.72rem;color:{{ $riskColor }};margin-top:4px;font-weight:600;">{{ $riskLabel }}</div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.organizations.verify.submit', $org->id) }}" id="verifyForm">
@csrf

<div class="row g-4">

    {{-- LEFT COLUMN: Org Info + Documents + Checklist --}}
    <div class="col-lg-8">

        {{-- ── ORGANIZATION INFORMATION ── --}}
        <div class="checklist-card mb-4">
            <div class="card-header-custom">
                <i class="bi bi-building"></i> Organization Information
            </div>
            <div class="p-4">
                <div class="info-grid">
                    @if($org->role === 'manufacturer' && $profile)
                        <div class="info-cell"><div class="label">Company Name</div><div class="val">{{ $profile->company_name ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">Authorized Person</div><div class="val">{{ $profile->authorized_person ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">Official Email</div><div class="val">{{ $profile->official_email ?? $org->email }}</div></div>
                        <div class="info-cell"><div class="label">Contact Number</div><div class="val">{{ $profile->contact_number ?? $org->phone ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">Address</div><div class="val">{{ $profile->address ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">City / State</div><div class="val">{{ $profile->city ?? '—' }}, {{ $profile->state ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">Factory Location</div><div class="val">{{ $profile->factory_location ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">Tax / GST Number</div><div class="val">{{ $profile->tax_gst_number ?? '—' }}</div></div>
                    @elseif($profile)
                        <div class="info-cell"><div class="label">Organization Name</div><div class="val">{{ $profile->organization_name ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">Contact Person</div><div class="val">{{ $org->name }}</div></div>
                        <div class="info-cell"><div class="label">Official Email</div><div class="val">{{ $org->email }}</div></div>
                        <div class="info-cell"><div class="label">Phone</div><div class="val">{{ $org->phone ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">Address</div><div class="val">{{ $profile->address ?? '—' }}</div></div>
                        <div class="info-cell"><div class="label">City / State</div><div class="val">{{ $profile->city ?? '—' }}, {{ $profile->state ?? '—' }}</div></div>
                    @else
                        <div class="info-cell col-span-full"><div class="val" style="color:rgba(255,255,255,0.4);">No profile data submitted yet.</div></div>
                    @endif
                </div>
                <div class="mt-3">
                    <label class="form-label-custom">Reviewer Notes — Organization Info</label>
                    <textarea name="notes_org_info" rows="2" class="form-control form-control-dark"
                        placeholder="Enter notes about the organization information accuracy..."
                    >{{ old('notes_org_info', $verification->notes_org_info) }}</textarea>
                </div>
            </div>
        </div>

        {{-- ── LICENSE & REGISTRATION ── --}}
        <div class="checklist-card mb-4">
            <div class="card-header-custom">
                <i class="bi bi-award"></i> License & Registration Certificates
            </div>
            <div class="p-4">
                <div class="row g-3 mb-3">
                    @if($org->role === 'manufacturer' && $profile)
                    <div class="col-md-6">
                        <div class="doc-card">
                            <div class="doc-icon doc-icon-blue"><i class="bi bi-file-earmark-medical"></i></div>
                            <div class="doc-label">Manufacturing License No.</div>
                            <div class="doc-value">{{ $profile->license_number ?? 'Not submitted' }}</div>
                            @if($profile->pharma_license)
                            <div class="doc-label mt-2">Pharma License</div>
                            <div class="doc-value">{{ $profile->pharma_license }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="doc-card">
                            <div class="doc-icon doc-icon-teal"><i class="bi bi-clipboard2-check"></i></div>
                            <div class="doc-label">Registration Certificate No.</div>
                            <div class="doc-value">{{ $profile->registration_number ?? 'Not submitted' }}</div>
                            @if($profile->certifications)
                            <div class="doc-label mt-2">Certifications</div>
                            <div class="doc-value" style="font-size:0.8rem;">{{ $profile->certifications }}</div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="col-md-6">
                        <div class="doc-card">
                            <div class="doc-icon doc-icon-blue"><i class="bi bi-file-earmark-medical"></i></div>
                            <div class="doc-label">Distribution / Pharmacy License No.</div>
                            <div class="doc-value">{{ $profile->license_number ?? 'Not submitted' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="doc-card">
                            <div class="doc-icon doc-icon-teal"><i class="bi bi-geo-alt"></i></div>
                            <div class="doc-label">Organization Type</div>
                            <div class="doc-value">{{ ucfirst($profile->organization_type ?? '—') }}</div>
                            <div class="doc-label mt-2">PIN Code</div>
                            <div class="doc-value">{{ $profile->pin_code ?? '—' }}</div>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Admin enters expiry dates for review --}}
                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label-custom">License Expiry Date (as on document)</label>
                        <input type="date" name="license_expiry_date" class="form-control form-control-dark"
                            value="{{ old('license_expiry_date', $verification->license_expiry_date?->format('Y-m-d')) }}">
                        @if($licenseExpiry)
                        <div class="mt-1">
                            <span class="expiry-badge {{ $licenseClass }}">
                                <i class="bi bi-calendar-check"></i>
                                {{ $licenseExpiry->format('d M Y') }} —
                                {{ $licenseExpiry->isPast() ? 'EXPIRED' : $licenseExpiry->diffForHumans() }}
                            </span>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Registration Certificate Expiry</label>
                        <input type="date" name="registration_cert_expiry" class="form-control form-control-dark"
                            value="{{ old('registration_cert_expiry', $verification->registration_cert_expiry?->format('Y-m-d')) }}">
                        @if($certExpiry)
                        <div class="mt-1">
                            <span class="expiry-badge {{ $certClass }}">
                                <i class="bi bi-calendar-check"></i>
                                {{ $certExpiry->format('d M Y') }} —
                                {{ $certExpiry->isPast() ? 'EXPIRED' : $certExpiry->diffForHumans() }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label-custom">Reviewer Notes — License</label>
                    <textarea name="notes_license" rows="2" class="form-control form-control-dark"
                        placeholder="Enter notes about license validity, authenticity..."
                    >{{ old('notes_license', $verification->notes_license) }}</textarea>
                </div>
            </div>
        </div>

        {{-- ── SUPPORTING DOCUMENTS ── --}}
        <div class="checklist-card mb-4">
            <div class="card-header-custom">
                <i class="bi bi-folder2-open"></i> Supporting Documents
            </div>
            <div class="p-4">
                <div class="row g-3 mb-3">
                    @php
                        $docsRaw = null;
                        if($org->role === 'manufacturer' && $profile) {
                            $docsRaw = $profile->documents ?? null;
                        }
                    @endphp

                    <div class="col-md-4">
                        <div class="doc-card">
                            <div class="doc-icon doc-icon-orange"><i class="bi bi-file-earmark-text"></i></div>
                            <div class="doc-label">Submitted Document</div>
                            @if($docsRaw)
                                <div class="doc-value" style="font-size:0.82rem;">{{ $docsRaw }}</div>
                                <div class="doc-status">
                                    <span class="expiry-badge expiry-ok"><i class="bi bi-check-circle"></i> Submitted</span>
                                </div>
                            @else
                                <div class="doc-value" style="color:rgba(255,255,255,0.3);">Not uploaded</div>
                                <div class="doc-status">
                                    <span class="expiry-badge expiry-expired"><i class="bi bi-x-circle"></i> Missing</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="doc-card">
                            <div class="doc-icon doc-icon-purple"><i class="bi bi-bank"></i></div>
                            <div class="doc-label">Bank Details</div>
                            @if($org->role === 'manufacturer' && $profile && $profile->bank_name)
                                <div class="doc-value" style="font-size:0.82rem;">{{ $profile->bank_name }}</div>
                                <div style="font-size:0.78rem;color:rgba(255,255,255,0.4);margin-top:2px;">
                                    A/C: {{ $profile->bank_account_number ?? '—' }}<br>
                                    IFSC: {{ $profile->bank_ifsc_swift ?? '—' }}
                                </div>
                                <div class="doc-status mt-2">
                                    <span class="expiry-badge expiry-ok"><i class="bi bi-check-circle"></i> Submitted</span>
                                </div>
                            @else
                                <div class="doc-value" style="color:rgba(255,255,255,0.3);">Not provided</div>
                                <div class="doc-status"><span class="expiry-badge expiry-expired"><i class="bi bi-x-circle"></i> Missing</span></div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="doc-card">
                            <div class="doc-icon doc-icon-blue"><i class="bi bi-shield-check"></i></div>
                            <div class="doc-label">Document Authenticity</div>
                            <div class="mt-2">
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="documents_authentic" value="1" id="docAuthYes"
                                        {{ old('documents_authentic', $verification->documents_authentic) === true || old('documents_authentic', $verification->documents_authentic) === '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="docAuthYes" style="color:#00BFA6;font-size:0.85rem;">✅ Authentic</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="documents_authentic" value="0" id="docAuthNo"
                                        {{ old('documents_authentic', $verification->documents_authentic) === false || old('documents_authentic', $verification->documents_authentic) === '0' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="docAuthNo" style="color:#dc3545;font-size:0.85rem;">❌ Suspicious / Fake</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-2">
                    <label class="form-label-custom">Reviewer Notes — Documents</label>
                    <textarea name="notes_documents" rows="2" class="form-control form-control-dark"
                        placeholder="Notes on document completeness, authenticity, discrepancies..."
                    >{{ old('notes_documents', $verification->notes_documents) }}</textarea>
                </div>
            </div>
        </div>

        {{-- ── VERIFICATION CHECKLIST ── --}}
        <div class="checklist-card mb-4">
            <div class="card-header-custom">
                <i class="bi bi-list-check"></i> Verification Checklist
                <span class="ms-auto" style="font-size:0.78rem;color:rgba(255,255,255,0.5);text-transform:none;letter-spacing:0;">
                    Tick each item after review
                </span>
            </div>

            @php
                $checkItems = [
                    ['field'=>'check_org_info',          'label'=>'Organization Information Verified',
                     'desc'=>'Company name, address, contact details, authorized person match submitted documents.'],
                    ['field'=>'check_license',           'label'=>'License Number Verified & Valid',
                     'desc'=>'Manufacturing/distribution license number is authentic and not expired.'],
                    ['field'=>'check_registration_cert', 'label'=>'Registration Certificate Verified',
                     'desc'=>'Registration certificate number is valid and issued by proper authority.'],
                    ['field'=>'check_supporting_docs',   'label'=>'Supporting Documents Reviewed',
                     'desc'=>'All supporting documents (bank details, certifications, etc.) are complete and authentic.'],
                    ['field'=>'check_validity_expiry',   'label'=>'Validity & Expiry Dates Confirmed',
                     'desc'=>'All licenses and certificates are within valid expiry period at time of registration.'],
                    ['field'=>'check_submitted_info',    'label'=>'Submitted Information Cross-Verified',
                     'desc'=>'Information submitted in the registration form matches physical documents provided.'],
                ];
            @endphp

            @foreach($checkItems as $ci)
            @php $isChecked = old($ci['field'], $verification->{$ci['field']} ?? false); @endphp
            <div class="check-item" onclick="document.getElementById('{{ $ci['field'] }}').click()">
                <input type="checkbox" name="{{ $ci['field'] }}" id="{{ $ci['field'] }}" value="1"
                       {{ $isChecked ? 'checked' : '' }} onclick="event.stopPropagation(); updateProgress();">
                <div class="check-item-label {{ $isChecked ? 'checked' : '' }}" id="label_{{ $ci['field'] }}">
                    <strong>{{ $ci['label'] }}</strong>
                    <small>{{ $ci['desc'] }}</small>
                </div>
                <div class="ms-auto flex-shrink-0">
                    <span class="check-status-icon" id="icon_{{ $ci['field'] }}">
                        @if($isChecked)
                        <i class="bi bi-check-circle-fill" style="color:#00BFA6;font-size:1.2rem;"></i>
                        @else
                        <i class="bi bi-circle" style="color:rgba(255,255,255,0.2);font-size:1.2rem;"></i>
                        @endif
                    </span>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ── AUDIT TRAIL ── --}}
        <div class="checklist-card mb-4">
            <div class="card-header-custom">
                <i class="bi bi-clock-history"></i> Verification Audit Trail
            </div>
            <div class="p-3">
                @forelse($auditTrail as $log)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="flex-grow-1">
                        <div style="font-size:0.82rem;font-weight:700;color:#e8f0fe;">{{ $log->action }}</div>
                        @if($log->details)
                        <div style="font-size:0.78rem;color:rgba(255,255,255,0.5);">{{ $log->formatted_details }}</div>
                        @endif
                        <div style="font-size:0.72rem;color:rgba(255,255,255,0.3);margin-top:2px;">
                            {{ $log->created_at->format('d M Y, H:i') }}
                            @if($log->user) &nbsp;·&nbsp; {{ $log->user->name }} @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-3 text-center" style="color:rgba(255,255,255,0.3);font-size:0.85rem;">
                    No audit events yet for this organization.
                </div>
                @endforelse
            </div>
        </div>

    </div>{{-- /col-lg-8 --}}

    {{-- RIGHT COLUMN: Decision Panel --}}
    <div class="col-lg-4">
        <div style="position:sticky;top:80px;">

            {{-- Decision Panel --}}
            <div class="decision-panel mb-3">
                <div class="panel-header"><i class="bi bi-clipboard2-pulse me-2"></i>Verification Decision</div>
                <div class="panel-body">

                    <input type="hidden" name="verification_decision" id="verDecision" value="">

                    <div class="mb-4">
                        <button type="button" class="decision-btn btn-verify-approve mb-2"
                            onclick="setDecision('approved')">
                            <i class="bi bi-patch-check-fill"></i> Approve & Verify Organization
                        </button>
                        <button type="button" class="decision-btn btn-verify-review mb-2"
                            onclick="setDecision('under_review')">
                            <i class="bi bi-search"></i> Mark as Under Review
                        </button>
                        <button type="button" class="decision-btn btn-verify-docs mb-2"
                            onclick="setDecision('more_docs_requested')">
                            <i class="bi bi-folder-plus"></i> Request More Documents
                        </button>
                        <button type="button" class="decision-btn btn-verify-reject mb-2"
                            onclick="setDecision('rejected')">
                            <i class="bi bi-x-circle-fill"></i> Reject Application
                        </button>
                        <button type="button" class="decision-btn mb-2" style="background: rgba(220,53,69,0.2); color: #ef4444; border: 1px solid rgba(220,53,69,0.5);"
                            onclick="setDecision('suspended')">
                            <i class="bi bi-slash-circle-fill"></i> Suspend Organization
                        </button>
                        <button type="button" class="decision-btn" style="background: rgba(108,117,125,0.2); color: #adb5bd; border: 1px solid rgba(108,117,125,0.5);"
                            onclick="setDecision('expired')">
                            <i class="bi bi-calendar-x"></i> Mark as Expired
                        </button>
                    </div>

                    {{-- Rejection reason (conditional) --}}
                    <div id="rejectionSection" style="display:none;" class="mb-3">
                        <label class="form-label-custom" style="color:#dc3545;">Rejection Reason <span style="color:#dc3545;">*</span></label>
                        <textarea name="rejection_reason" rows="3" class="form-control form-control-dark"
                            placeholder="Clearly state why the application is being rejected..."
                        >{{ old('rejection_reason', $verification->rejection_reason) }}</textarea>
                    </div>

                    {{-- More docs (conditional) --}}
                    <div id="moreDocsSection" style="display:none;" class="mb-3">
                        <label class="form-label-custom" style="color:#fd7e14;">Required Documents <span style="color:#fd7e14;">*</span></label>
                        <textarea name="additional_docs_required" rows="3" class="form-control form-control-dark"
                            placeholder="List the additional documents required from the organization..."
                        >{{ old('additional_docs_required', $verification->additional_docs_required) }}</textarea>
                    </div>

                    {{-- General notes --}}
                    <div class="mb-4">
                        <label class="form-label-custom">General Review Notes</label>
                        <textarea name="notes_general" rows="3" class="form-control form-control-dark"
                            placeholder="Overall review notes, observations, compliance remarks..."
                        >{{ old('notes_general', $verification->notes_general) }}</textarea>
                    </div>

                    <button type="submit" id="submitBtn" class="btn w-100 fw-700"
                        style="background:#00BFA6;color:#071A33;border-radius:10px;padding:14px;font-size:0.88rem;
                               text-transform:uppercase;letter-spacing:0.05em;" disabled>
                        <i class="bi bi-send-check me-2"></i> Submit Verification
                    </button>
                    <div id="decisionHint" class="mt-2 text-center" style="font-size:0.75rem;color:rgba(255,255,255,0.35);">
                        Select a decision above to proceed
                    </div>
                </div>
            </div>

            {{-- Current Status Summary --}}
            <div class="checklist-card">
                <div class="card-header-custom"><i class="bi bi-info-circle"></i> Current Status</div>
                <div class="p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:0.82rem;color:rgba(255,255,255,0.5);">Account Status</span>
                        <span class="status-pill pill-{{ $org->status }}" style="font-size:0.7rem;padding:3px 10px;">{{ strtoupper($org->status) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:0.82rem;color:rgba(255,255,255,0.5);">Verification Status</span>
                        <span class="status-pill pill-{{ $vs }}" style="font-size:0.7rem;padding:3px 10px;">{{ $statusLabel[$vs] ?? strtoupper($vs) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:0.82rem;color:rgba(255,255,255,0.5);">Checks Completed</span>
                        <span style="font-size:0.82rem;color:#00BFA6;font-weight:700;">{{ $checksCompleted }}/6</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:0.82rem;color:rgba(255,255,255,0.5);">Risk Score</span>
                        <span style="font-size:0.82rem;color:{{ $riskColor }};font-weight:700;">{{ $rs }}/100 — {{ $riskLabel }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="font-size:0.82rem;color:rgba(255,255,255,0.5);">Registered On</span>
                        <span style="font-size:0.82rem;color:#e8f0fe;">{{ $org->created_at->format('d M Y') }}</span>
                    </div>
                    @if($verification->additional_docs_required)
                    <hr style="border-color:rgba(255,255,255,0.08);">
                    <div style="font-size:0.78rem;color:#fd7e14;">
                        <i class="bi bi-folder-plus me-1"></i>
                        <strong>Docs Required:</strong><br>
                        <span style="color:rgba(255,255,255,0.5);">{{ $verification->additional_docs_required }}</span>
                    </div>
                    @endif
                    @if($verification->rejection_reason)
                    <hr style="border-color:rgba(255,255,255,0.08);">
                    <div style="font-size:0.78rem;color:#dc3545;">
                        <i class="bi bi-x-circle me-1"></i>
                        <strong>Rejection Reason:</strong><br>
                        <span style="color:rgba(255,255,255,0.5);">{{ $verification->rejection_reason }}</span>
                    </div>
                    @endif
                </div>
            </div>

        </div>{{-- /sticky --}}
    </div>

</div>{{-- /row --}}
</form>

@endsection

@push('scripts')
<script>
let currentDecision = '';

function setDecision(decision) {
    currentDecision = decision;
    document.getElementById('verDecision').value = decision;

    // Toggle conditional sections
    document.getElementById('rejectionSection').style.display = decision === 'rejected' ? 'block' : 'none';
    document.getElementById('moreDocsSection').style.display  = decision === 'more_docs_requested' ? 'block' : 'none';

    // Enable submit button
    const btn = document.getElementById('submitBtn');
    btn.disabled = false;
    const hint = document.getElementById('decisionHint');

    const labels = {
        'approved':             '✅ Approve & Verify Organization',
        'verified':             '✅ Set Status as VERIFIED',
        'rejected':             '❌ Reject Application',
        'more_docs_requested':  '📋 Request More Documents',
        'in_review':            '🔍 Mark as UNDER REVIEW',
        'under_review':         '🔍 Mark as UNDER REVIEW',
        'suspended':            '⚠️ Suspend Organization',
        'expired':              '⌛ Mark as EXPIRED',
    };
    btn.innerHTML = '<i class="bi bi-send-check me-2"></i> ' + (labels[decision] || 'Submit Verification');

    const colors = {
        'approved':            { bg:'#00BFA6', color:'#071A33' },
        'verified':            { bg:'#00BFA6', color:'#071A33' },
        'rejected':            { bg:'#dc3545', color:'#fff' },
        'more_docs_requested': { bg:'#fd7e14', color:'#fff' },
        'in_review':           { bg:'#0d6efd', color:'#fff' },
        'under_review':        { bg:'#0d6efd', color:'#fff' },
        'suspended':           { bg:'#b91c1c', color:'#fff' },
        'expired':             { bg:'#6b7280', color:'#fff' },
    };
    btn.style.background = colors[decision].bg;
    btn.style.color      = colors[decision].color;
    btn.style.background = colors[decision].bg;
    btn.style.color      = colors[decision].color;

    hint.textContent = '';

    // Highlight active button
    document.querySelectorAll('.decision-btn').forEach(b => b.style.outline = 'none');
}

function updateProgress() {
    const checks = ['check_org_info','check_license','check_registration_cert',
                    'check_supporting_docs','check_validity_expiry','check_submitted_info'];
    let done = 0;
    checks.forEach(c => {
        const cb  = document.getElementById(c);
        const lbl = document.getElementById('label_' + c);
        const ico = document.getElementById('icon_' + c);
        if (cb && cb.checked) {
            done++;
            lbl.classList.add('checked');
            ico.innerHTML = '<i class="bi bi-check-circle-fill" style="color:#00BFA6;font-size:1.2rem;"></i>';
        } else {
            lbl.classList.remove('checked');
            ico.innerHTML = '<i class="bi bi-circle" style="color:rgba(255,255,255,0.2);font-size:1.2rem;"></i>';
        }
    });

    // Update progress ring value (visual update)
    const pct = Math.round((done / 6) * 100);

    // Update risk bar
    const rs = 100 - pct;
    // (full risk recalc happens server-side on submit)
}

// Warn before leaving with unsaved changes
let formDirty = false;
document.querySelectorAll('input, textarea, select').forEach(el => {
    el.addEventListener('change', () => formDirty = true);
});
document.getElementById('verifyForm').addEventListener('submit', () => formDirty = false);
window.addEventListener('beforeunload', e => {
    if (formDirty) { e.preventDefault(); e.returnValue = ''; }
});
</script>
@endpush
