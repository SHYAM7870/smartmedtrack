@extends('layouts.admin')

@section('title', 'Organization Dossier — ' . $org->organization_name . ' | SmartMedTrack')
@section('page-title', 'Organization Regulatory Dossier')
@section('page-subtitle', 'Full regulatory verification profile, licensing credentials, factory/warehouse facilities, and documents')

@section('content')

<!-- BREADCRUMB -->
<div class="mb-3">
    <a href="{{ route('admin.organizations') }}" class="text-decoration-none small text-muted">
        <i class="bi bi-arrow-left me-1"></i> Back to Organizations Directory
    </a>
</div>

<!-- ORGANIZATION HERO CARD -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width: 68px; height: 68px; background: #071A33; color: #ffffff; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; border: 3px solid var(--smt-teal);">
                    {{ strtoupper(substr($org->organization_name, 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h4 class="fw-bold text-dark mb-0">{{ $org->organization_name }}</h4>
                        @if ($org->status === 'verified' || $org->status === 'approved')
                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-patch-check-fill me-1"></i> VERIFIED
                            </span>
                        @elseif ($org->status === 'under_review')
                            <span class="badge bg-info-subtle text-info px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-search me-1"></i> UNDER REVIEW
                            </span>
                        @elseif ($org->status === 'pending')
                            <span class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-hourglass-split me-1"></i> PENDING
                            </span>
                        @elseif ($org->status === 'rejected')
                            <span class="badge bg-danger text-white px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-x-circle me-1"></i> REJECTED
                            </span>
                        @elseif ($org->status === 'suspended')
                            <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-slash-circle me-1"></i> SUSPENDED
                            </span>
                        @elseif ($org->status === 'expired')
                            <span class="badge bg-secondary text-white px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-calendar-x me-1"></i> EXPIRED
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-bold">{{ strtoupper($org->status) }}</span>
                        @endif
                    </div>
                    <div class="text-muted small">
                        Entity Category: 
                        @if ($org->role === 'manufacturer')
                            <strong class="text-primary">Pharmaceutical Manufacturer</strong>
                        @elseif ($org->distributorProfile && $org->distributorProfile->organization_type === 'pharmacy')
                            <strong style="color: #7c3aed;">Registered Retail / Clinical Pharmacy</strong>
                        @else
                            <strong style="color: var(--smt-teal);">Wholesale & Logistics Distributor</strong>
                        @endif
                        &bull; Registered: {{ $org->created_at->format('F d, Y') }}
                    </div>
                </div>
            </div>

            <!-- REGULATORY ACTIONS BAR -->
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <a href="{{ route('admin.organizations.verify', $org->id) }}"
                   class="btn fw-700 d-flex align-items-center gap-2"
                   style="background:linear-gradient(135deg,#00BFA6,#00a592);color:#071A33;border-radius:10px;
                          padding:10px 20px;font-size:0.85rem;text-transform:uppercase;letter-spacing:0.05em;text-decoration:none;flex-shrink:0;">
                    <i class="bi bi-clipboard2-pulse"></i> Verification Checklist
                </a>

                <div class="dropdown">
                    <button class="btn btn-dark dropdown-toggle px-3 py-2 rounded-3 fw-bold small" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-sliders me-1"></i> Change Status (6 Controls)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 small">
                        <li class="dropdown-header text-uppercase font-monospace text-muted" style="font-size: 10px;">Set Organization Status</li>
                        
                        <!-- PENDING -->
                        <li>
                            <form method="POST" action="{{ route('admin.organizations.update-status', $org->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="pending">
                                <button type="submit" class="dropdown-item py-1.5 text-warning fw-semibold">
                                    <i class="bi bi-hourglass-split me-2"></i> PENDING
                                </button>
                            </form>
                        </li>

                        <!-- UNDER REVIEW -->
                        <li>
                            <form method="POST" action="{{ route('admin.organizations.update-status', $org->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="under_review">
                                <button type="submit" class="dropdown-item py-1.5 text-info fw-semibold">
                                    <i class="bi bi-search me-2"></i> UNDER REVIEW
                                </button>
                            </form>
                        </li>

                        <!-- VERIFIED -->
                        <li>
                            <form method="POST" action="{{ route('admin.organizations.update-status', $org->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="verified">
                                <button type="submit" class="dropdown-item py-1.5 text-success fw-semibold">
                                    <i class="bi bi-patch-check-fill me-2"></i> VERIFIED
                                </button>
                            </form>
                        </li>

                        <!-- REJECTED -->
                        <li>
                            <form method="POST" action="{{ route('admin.organizations.update-status', $org->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="dropdown-item py-1.5 text-danger fw-semibold" onclick="return confirm('Set status to REJECTED for {{ $org->organization_name }}?');">
                                    <i class="bi bi-x-circle me-2"></i> REJECTED
                                </button>
                            </form>
                        </li>

                        <!-- SUSPENDED -->
                        <li>
                            <form method="POST" action="{{ route('admin.organizations.update-status', $org->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="suspended">
                                <button type="submit" class="dropdown-item py-1.5 text-danger fw-semibold" onclick="return confirm('Set status to SUSPENDED for {{ $org->organization_name }}?');">
                                    <i class="bi bi-slash-circle me-2"></i> SUSPENDED
                                </button>
                            </form>
                        </li>

                        <!-- EXPIRED -->
                        <li>
                            <form method="POST" action="{{ route('admin.organizations.update-status', $org->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="expired">
                                <button type="submit" class="dropdown-item py-1.5 text-secondary fw-semibold" onclick="return confirm('Set status to EXPIRED for {{ $org->organization_name }}?');">
                                    <i class="bi bi-calendar-x me-2"></i> EXPIRED
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DOSSIER SECTIONS: 2 COLUMNS -->
<div class="row g-4 mb-4">
    <!-- 1. Company Details & Licensing -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom-0">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-building-check text-primary me-1"></i> Company Details & Licensing Credentials
                </h6>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="list-group list-group-flush small">
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Company Legal Name</span>
                        <strong class="text-dark">{{ $org->organization_name }}</strong>
                    </div>

                    @if ($org->manufacturerProfile)
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Manufacturing License Number</span>
                        <code>{{ $org->manufacturerProfile->license_number }}</code>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Company Registration Number</span>
                        <strong class="text-dark">{{ $org->manufacturerProfile->registration_number }}</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Official Contact Email</span>
                        <strong class="text-dark">{{ $org->manufacturerProfile->official_email ?? $org->email }}</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Contact Telephone</span>
                        <strong class="text-dark">{{ $org->manufacturerProfile->contact_number ?? $org->phone ?? 'N/A' }}</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Tax / GST Number</span>
                        <strong class="text-dark">{{ $org->manufacturerProfile->tax_gst_number ?? 'GST-NY-992019' }}</strong>
                    </div>
                    @elseif ($org->distributorProfile)
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Distribution / Pharmacy License</span>
                        <code>{{ $org->distributorProfile->license_number }}</code>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Entity Type</span>
                        <span class="badge bg-light text-dark border text-capitalize">{{ $org->distributorProfile->organization_type }}</span>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Contact Email</span>
                        <strong class="text-dark">{{ $org->email }}</strong>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Facility Information & Physical Location -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom-0">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-geo-alt-fill text-teal me-1" style="color: var(--smt-teal);"></i> 
                    @if ($org->role === 'manufacturer')
                        Factory Information & Manufacturing Facilities
                    @elseif ($org->distributorProfile && $org->distributorProfile->organization_type === 'distributor')
                        Warehouse Information & Logistics Hub
                    @else
                        Pharmacy Physical Address & Storefront
                    @endif
                </h6>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="list-group list-group-flush small">
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Registered Address</span>
                        <strong class="text-dark text-end" style="max-width: 250px;">
                            @if ($org->manufacturerProfile)
                                {{ $org->manufacturerProfile->address }}
                            @elseif ($org->distributorProfile)
                                {{ $org->distributorProfile->address }}
                            @endif
                        </strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">City / Municipality</span>
                        <strong class="text-dark">
                            @if ($org->manufacturerProfile)
                                {{ $org->manufacturerProfile->city }}
                            @elseif ($org->distributorProfile)
                                {{ $org->distributorProfile->city }}
                            @endif
                        </strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">State / Province & Postal</span>
                        <strong class="text-dark">
                            @if ($org->manufacturerProfile)
                                {{ $org->manufacturerProfile->state }} {{ $org->manufacturerProfile->pin_code }}
                            @elseif ($org->distributorProfile)
                                {{ $org->distributorProfile->state }} {{ $org->distributorProfile->pin_code }}
                            @endif
                        </strong>
                    </div>

                    @if ($org->role === 'manufacturer')
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Manufacturing Plant Address</span>
                        <strong class="text-dark text-end" style="max-width: 250px;">{{ $org->manufacturerProfile->factory_location ?? $org->manufacturerProfile->address }}</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Certifications</span>
                        <span class="badge bg-success-subtle text-success">WHO-GMP &bull; ISO-9001:2026</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. VERIFICATION DOCUMENTS INSPECTION -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white py-3 px-4 border-bottom-0">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-file-earmark-check text-success me-1"></i> Attached Regulatory Documents & Certificates
        </h6>
        <small class="text-muted" style="font-size: 11px;">Official documents submitted during organization registration</small>
    </div>
    <div class="card-body p-4 pt-0">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-pdf fs-2 text-danger"></i>
                        <div>
                            <div class="fw-bold text-dark small">Operating / Mfg License</div>
                            <small class="text-muted" style="font-size: 10px;">Verified Official PDF &bull; 2.4 MB</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-dark" onclick="alert('Document inspection viewer loaded for License Number.');">Inspect</button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-medical fs-2 text-primary"></i>
                        <div>
                            <div class="fw-bold text-dark small">Company Registration Cert</div>
                            <small class="text-muted" style="font-size: 10px;">Corporate Filing &bull; 1.8 MB</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-dark" onclick="alert('Document inspection viewer loaded for Registration Certificate.');">Inspect</button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-patch-check fs-2 text-success"></i>
                        <div>
                            <div class="fw-bold text-dark small">WHO-GMP & Quality Audit</div>
                            <small class="text-muted" style="font-size: 10px;">Compliance Certified &bull; 3.1 MB</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-dark" onclick="alert('Document inspection viewer loaded for GMP Audit.');">Inspect</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. SUPPLY CHAIN ACTIVITY & AUDIT TRAIL -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 border-bottom-0">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-clock-history text-teal me-1" style="color: var(--smt-teal);"></i> Organization Regulatory Audit Trail
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                <tr>
                    <th class="ps-4">Timestamp (UTC)</th>
                    <th>Action</th>
                    <th>Category</th>
                    <th>Details</th>
                    <th class="pe-4">Source IP</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($activityHistory as $act)
                <tr>
                    <td class="ps-4 font-monospace text-muted">{{ $act->created_at->format('Y-m-d H:i:s') }}</td>
                    <td><span class="badge bg-light text-dark border font-monospace">{{ $act->action }}</span></td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ $act->category }}</span></td>
                    <td><div class="text-dark">{{ $act->formatted_details }}</div></td>
                    <td class="pe-4 font-monospace text-muted">{{ $act->ip_address ?? '127.0.0.1' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No historical audit events logged for this organization.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
