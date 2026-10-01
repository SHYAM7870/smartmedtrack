@extends('layouts.admin')

@section('title', 'Registered Organizations | SmartMedTrack')
@section('page-title', 'Pharmaceutical Organizations Registry')
@section('page-subtitle', 'Manage verified Manufacturers, Distributors, and Pharmacies across the supply chain')

@section('content')

<!-- CATEGORY KPI METRICS -->
<div class="row g-3 mb-4">
    <!-- Card 1: Manufacturers -->
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('admin.manufacturers') }}" class="text-decoration-none d-block h-100">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Manufacturers</span>
                    <div class="kpi-icon-wrap icon-tile-blue">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
                <div class="kpi-value text-dark" style="color: var(--smt-text-dark) !important;">{{ $mfgCount }}</div>
                <div class="kpi-footer">
                    <span class="badge badge-review kpi-pill">
                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                        Production Hubs
                    </span>
                    <span class="small fw-bold d-inline-flex align-items-center gap-1" style="color: #3B82F6; font-size: 11px;">
                        View All <i class="bi bi-arrow-right"></i>
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 2: Distributors -->
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('admin.distributors') }}" class="text-decoration-none d-block h-100">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Distributors</span>
                    <div class="kpi-icon-wrap icon-tile-teal">
                        <i class="bi bi-truck-front-fill"></i>
                    </div>
                </div>
                <div class="kpi-value text-dark" style="color: var(--smt-text-dark) !important;">{{ $distCount }}</div>
                <div class="kpi-footer">
                    <span class="badge badge-verified kpi-pill">
                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                        Supply Logistics
                    </span>
                    <span class="small fw-bold d-inline-flex align-items-center gap-1" style="color: #00BFA6; font-size: 11px;">
                        View All <i class="bi bi-arrow-right"></i>
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 3: Pharmacies -->
    <div class="col-sm-12 col-lg-4">
        <a href="{{ route('admin.pharmacies') }}" class="text-decoration-none d-block h-100">
            <div class="kpi-card kpi-purple">
                <div class="kpi-header">
                    <span class="kpi-title">Pharmacies</span>
                    <div class="kpi-icon-wrap icon-tile-purple">
                        <i class="bi bi-bag-plus-fill"></i>
                    </div>
                </div>
                <div class="kpi-value text-dark" style="color: var(--smt-text-dark) !important;">{{ $pharmCount }}</div>
                <div class="kpi-footer">
                    <span class="badge kpi-pill" style="background: rgba(139, 92, 246, 0.15); color: #A78BFA; border: 1px solid rgba(139, 92, 246, 0.35);">
                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                        Dispensing Outlets
                    </span>
                    <span class="small fw-bold d-inline-flex align-items-center gap-1" style="color: #8B5CF6; font-size: 11px;">
                        View All <i class="bi bi-arrow-right"></i>
                    </span>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- SEARCH & FILTER BAR -->
<div class="card card-premium mb-4">
    <div class="card-body p-3.5">
        <form method="GET" action="{{ route('admin.organizations') }}" class="row g-2.5 align-items-center">
            <div class="col-lg-4 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0 text-muted"><i
                            class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 py-2"
                        placeholder="Search organization, license, address..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-lg-3 col-md-3">
                <select name="type" class="form-select form-select-sm py-2" onchange="this.form.submit()">
                    <option value="">All Organization Types</option>
                    <option value="manufacturer" {{ request('type') === 'manufacturer' ? 'selected' : '' }}>
                        Manufacturers</option>
                    <option value="distributor" {{ request('type') === 'distributor' ? 'selected' : '' }}>Distributors
                    </option>
                    <option value="pharmacy" {{ request('type') === 'pharmacy' ? 'selected' : '' }}>Pharmacies</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-2">
                <select name="status" class="form-select form-select-sm py-2" onchange="this.form.submit()">
                    <option value="">All Statuses (6 Controls)</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>PENDING</option>
                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>UNDER
                        REVIEW</option>
                    <option value="verified"
                        {{ request('status') === 'verified' || request('status') === 'approved' ? 'selected' : '' }}>
                        VERIFIED</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>REJECTED</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>SUSPENDED
                    </option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>EXPIRED</option>
                </select>
            </div>

            <div class="col-lg-2 col-md-2 text-end d-flex gap-1.5">
                <button type="submit" class="btn btn-gradient-primary btn-sm w-100 py-2"
                    style="font-size: 0.82rem;">Filter</button>
                <a href="{{ route('admin.organizations') }}" class="btn btn-sm btn-outline-secondary py-2"
                    title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- ORGANIZATIONS DATA TABLE -->
<div class="card card-premium">
    <div
        class="card-header bg-transparent py-3.5 px-4 d-flex justify-content-between align-items-center border-bottom flex-wrap gap-3">
        <div>
            <h6 class="fw-bold mb-0 text-dark fs-6">Organizations Directory ({{ $organizations->count() }})</h6>
            <small class="text-muted" style="font-size: 11px;">Inspect licenses, facility locations, compliance
                documents, and control organization statuses.</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex flex-wrap gap-1.5">
                <span class="status-badge-glow badge-pending"><i
                        class="bi bi-hourglass-split me-1"></i>{{ $pendingOrgCount }} Pending</span>
                <span class="status-badge-glow badge-review"><i
                        class="bi bi-search me-1"></i>{{ $underReviewOrgCount ?? 0 }} Under Review</span>
                <span class="status-badge-glow badge-verified"><i
                        class="bi bi-patch-check-fill me-1"></i>{{ $verifiedOrgCount }} Verified</span>
                <span class="status-badge-glow badge-rejected"><i
                        class="bi bi-x-circle me-1"></i>{{ $rejectedOrgCount ?? 0 }} Rejected</span>
                <span class="status-badge-glow badge-suspended"><i
                        class="bi bi-slash-circle me-1"></i>{{ $suspendedOrgCount }} Suspended</span>
                <span class="status-badge-glow badge-expired"><i
                        class="bi bi-clock-history me-1"></i>{{ $expiredOrgCount ?? 0 }} Expired</span>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => 'organizations']) }}"
                class="btn btn-sm btn-gradient-primary ms-2" style="font-size: 0.8rem;">
                <i class="bi bi-download me-1"></i> Export Report
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">
                <tr>
                    <th class="ps-4">Organization & Entity</th>
                    <th>Type</th>
                    <th>License & Registration</th>
                    <th>Physical Facility / Location</th>
                    <th>Verification Status</th>
                    <th>Registered</th>
                    <th class="text-end pe-4">Regulatory Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($organizations as $org)
                <tr>
                    <!-- Organization & Entity -->
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2.5">
                            <div
                                style="width: 40px; height: 40px; background: #071A33; color: #ffffff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 2px solid var(--smt-teal);">
                                {{ strtoupper(substr($org->organization_name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('admin.organizations.show', $org->id) }}"
                                    class="fw-bold text-dark text-decoration-none hover-teal"
                                    style="font-size: 0.9rem;">
                                    {{ $org->organization_name }}
                                </a>
                                <div class="text-muted small">Contact: {{ $org->name }} ({{ $org->email }})</div>
                            </div>
                        </div>
                    </td>

                    <!-- Type -->
                    <td>
                        @if ($org->role === 'manufacturer' || $org->manufacturerProfile)
                        <span
                            class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-2 fw-semibold">
                            <i class="bi bi-building me-1"></i> Manufacturer
                        </span>
                        @elseif ($org->role === 'pharmacy' || ($org->distributorProfile && $org->distributorProfile->organization_type === 'pharmacy'))
                        <span class="badge px-2.5 py-1 rounded-2 fw-semibold"
                            style="background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe;">
                            <i class="bi bi-bag-plus me-1"></i> Pharmacy
                        </span>
                        @else
                        <span
                            class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1 rounded-2 fw-semibold">
                            <i class="bi bi-truck me-1"></i> Distributor
                        </span>
                        @endif
                    </td>

                    <!-- License -->
                    <td>
                        @if ($org->manufacturerProfile)
                        <div><code>{{ $org->manufacturerProfile->license_number }}</code></div>
                        <small class="text-muted" style="font-size: 10px;">Reg:
                            {{ $org->manufacturerProfile->registration_number }}</small>
                        @elseif ($org->distributorProfile)
                        <div><code>{{ $org->distributorProfile->license_number }}</code></div>
                        <small class="text-muted" style="font-size: 10px;">Authorized Entity</small>
                        @endif
                    </td>

                    <!-- Facility Address -->
                    <td>
                        <div class="text-dark small" style="max-width: 240px;">
                            @if ($org->manufacturerProfile)
                            {{ $org->manufacturerProfile->address }}, {{ $org->manufacturerProfile->city }},
                            {{ $org->manufacturerProfile->state }}
                            @elseif ($org->distributorProfile)
                            {{ $org->distributorProfile->address }}, {{ $org->distributorProfile->city }},
                            {{ $org->distributorProfile->state }}
                            @endif
                        </div>
                    </td>

                    <!-- Verification Status -->
                    <td>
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
                        <span
                            class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-bold">{{ strtoupper($org->status) }}</span>
                        @endif
                    </td>

                    <td class="text-muted">{{ $org->created_at->format('M d, Y') }}</td>

                    <!-- Actions -->
                    <td class="text-end pe-4">
                        <div class="d-inline-flex gap-1 align-items-center">
                            <a href="{{ route('admin.organizations.show', $org->id) }}"
                                class="btn btn-sm btn-light border rounded-2 px-2.5 py-1 fw-semibold text-primary"
                                title="Inspect Full Dossier">
                                <i class="bi bi-folder2-open me-1"></i> Dossier
                            </a>

                            <div class="dropdown">
                                <button
                                    class="btn btn-sm btn-light border rounded-2 dropdown-toggle px-2.5 py-1 fw-semibold"
                                    type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-sliders me-1"></i> Status
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 small">
                                    <li class="dropdown-header text-uppercase font-monospace text-muted"
                                        style="font-size: 10px;">Set Organization Status</li>

                                    <!-- PENDING -->
                                    <li>
                                        <form method="POST"
                                            action="{{ route('admin.organizations.update-status', $org->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="pending">
                                            <button type="submit" class="dropdown-item py-1.5 text-warning fw-semibold">
                                                <i class="bi bi-hourglass-split me-2"></i> PENDING
                                            </button>
                                        </form>
                                    </li>

                                    <!-- UNDER REVIEW -->
                                    <li>
                                        <form method="POST"
                                            action="{{ route('admin.organizations.update-status', $org->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="under_review">
                                            <button type="submit" class="dropdown-item py-1.5 text-info fw-semibold">
                                                <i class="bi bi-search me-2"></i> UNDER REVIEW
                                            </button>
                                        </form>
                                    </li>

                                    <!-- VERIFIED -->
                                    <li>
                                        <form method="POST"
                                            action="{{ route('admin.organizations.update-status', $org->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="verified">
                                            <button type="submit" class="dropdown-item py-1.5 text-success fw-semibold">
                                                <i class="bi bi-patch-check-fill me-2"></i> VERIFIED
                                            </button>
                                        </form>
                                    </li>

                                    <!-- REJECTED -->
                                    <li>
                                        <form method="POST"
                                            action="{{ route('admin.organizations.update-status', $org->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="dropdown-item py-1.5 text-danger fw-semibold"
                                                onclick="return confirm('Set status to REJECTED for {{ $org->organization_name }}?');">
                                                <i class="bi bi-x-circle me-2"></i> REJECTED
                                            </button>
                                        </form>
                                    </li>

                                    <!-- SUSPENDED -->
                                    <li>
                                        <form method="POST"
                                            action="{{ route('admin.organizations.update-status', $org->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="suspended">
                                            <button type="submit" class="dropdown-item py-1.5 text-danger fw-semibold"
                                                onclick="return confirm('Set status to SUSPENDED for {{ $org->organization_name }}?');">
                                                <i class="bi bi-slash-circle me-2"></i> SUSPENDED
                                            </button>
                                        </form>
                                    </li>

                                    <!-- EXPIRED -->
                                    <li>
                                        <form method="POST"
                                            action="{{ route('admin.organizations.update-status', $org->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="expired">
                                            <button type="submit"
                                                class="dropdown-item py-1.5 text-secondary fw-semibold"
                                                onclick="return confirm('Set status to EXPIRED for {{ $org->organization_name }}?');">
                                                <i class="bi bi-calendar-x me-2"></i> EXPIRED
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        No pharmaceutical organizations match your search criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection