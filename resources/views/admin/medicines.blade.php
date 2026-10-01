@extends('layouts.admin')

@section('title', 'Medicines & Formulations Catalog | SmartMedTrack Authority')
@section('page-title', 'National Medicines & Formulations Catalog')
@section('page-subtitle', 'Cross-manufacturer master directory of pharmaceutical products, active formulations, and batch links')

@section('content')
<!-- BREADCRUMBS -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted"><i class="bi bi-house-door me-1"></i> Dashboard</a></li>
        <li class="breadcrumb-item active text-teal fw-semibold" aria-current="page">Medicines Catalog</li>
    </ol>
</nav>

<!-- 4 KPI SUMMARY CARDS -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Formulations -->
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-teal">
            <div class="kpi-header">
                <span class="kpi-title">Total Formulations</span>
                <div class="kpi-icon-wrap icon-tile-teal">
                    <i class="bi bi-capsule"></i>
                </div>
            </div>
            <div class="kpi-value text-dark">{{ number_format($totalProducts ?? $totalMedicines ?? 0) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Master Catalog
                </span>
                <small class="text-muted" style="font-size: 11px;">Registered Formulas</small>
            </div>
        </div>
    </div>

    <!-- Card 2: Active Formulations -->
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-teal">
            <div class="kpi-header">
                <span class="kpi-title">Active Formulations</span>
                <div class="kpi-icon-wrap icon-tile-teal">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
            <div class="kpi-value text-success" style="color: #10B981 !important;">{{ number_format($activeProducts ?? $activeMedicines ?? 0) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    In Circulation
                </span>
                <small class="text-muted" style="font-size: 11px;">Authorized for Sale</small>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Associated Batches -->
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-amber">
            <div class="kpi-header">
                <span class="kpi-title">Total Associated Batches</span>
                <div class="kpi-icon-wrap icon-tile-warning">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
            <div class="kpi-value text-warning">{{ number_format($totalBatches ?? 0) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-pending kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Serialized Batches
                </span>
                <small class="text-muted" style="font-size: 11px;">
                    @if(isset($recalledBatches) && $recalledBatches > 0)
                        <span class="text-danger fw-semibold">{{ $recalledBatches }} Recalled</span>
                    @else
                        Supply Chain Tracked
                    @endif
                </small>
            </div>
        </div>
    </div>

    <!-- Card 4: Registered Manufacturers -->
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-blue">
            <div class="kpi-header">
                <span class="kpi-title">Registered Manufacturers</span>
                <div class="kpi-icon-wrap icon-tile-blue">
                    <i class="bi bi-building"></i>
                </div>
            </div>
            <div class="kpi-value text-primary">{{ number_format($totalManufacturers ?? $manufacturers->count() ?? 0) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-review kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Origin Facilities
                </span>
                <small class="text-muted" style="font-size: 11px;">Licensed Producers</small>
            </div>
        </div>
    </div>
</div>

<!-- FILTER & SEARCH TOOLBAR -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-lg-4">
        <form method="GET" action="{{ route('admin.medicines') }}" id="filterForm">
            <div class="row g-2 g-md-3 align-items-end">
                <!-- Search Input -->
                <div class="col-12 col-md-4 col-xl-3">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-search me-1"></i> Search Catalog
                    </label>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           class="form-control form-control-sm rounded-3 filter-input" 
                           placeholder="Medicine name, brand, generic, NDC...">
                </div>

                <!-- Manufacturer Select -->
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-building me-1"></i> Manufacturer
                    </label>
                    <select name="manufacturer_id" class="form-select form-select-sm rounded-3 filter-input">
                        <option value="">All Manufacturers</option>
                        @foreach ($manufacturers as $mfg)
                            <option value="{{ $mfg->id }}" {{ (string)request('manufacturer_id') === (string)$mfg->id ? 'selected' : '' }}>
                                {{ $mfg->manufacturerProfile->company_name ?? $mfg->organization_name ?? $mfg->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dosage Form Select -->
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-capsule me-1"></i> Dosage Form
                    </label>
                    <select name="dosage_form" class="form-select form-select-sm rounded-3 filter-input">
                        <option value="">All Dosage Forms</option>
                        @foreach ($dosageForms as $df)
                            <option value="{{ $df }}" {{ request('dosage_form') === $df ? 'selected' : '' }}>
                                {{ $df }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Classification Select -->
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-shield-check me-1"></i> Classification
                    </label>
                    <select name="classification" class="form-select form-select-sm rounded-3 filter-input">
                        <option value="">All Classifications</option>
                        <option value="Prescription (Rx)" {{ request('classification') === 'Prescription (Rx)' ? 'selected' : '' }}>Prescription (Rx)</option>
                        <option value="Over The Counter (OTC)" {{ request('classification') === 'Over The Counter (OTC)' ? 'selected' : '' }}>Over The Counter (OTC)</option>
                        <option value="Controlled Substance" {{ request('classification') === 'Controlled Substance' ? 'selected' : '' }}>Controlled Substance</option>
                    </select>
                </div>

                <!-- Status Select -->
                <div class="col-6 col-md-3 col-xl-1">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-activity me-1"></i> Status
                    </label>
                    <select name="status" class="form-select form-select-sm rounded-3 filter-input">
                        <option value="">All</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="discontinued" {{ request('status') === 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-12 col-md-6 col-xl-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1 rounded-3 fw-bold d-flex align-items-center justify-content-center gap-1">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                    <a href="{{ route('admin.medicines') }}" class="btn btn-sm btn-outline-secondary rounded-3 d-flex align-items-center justify-content-center" title="Reset Filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MEDICINES DATA TABLE -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-transparent py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom-0">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                Medicines & Formulations Directory
                <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-2 fw-semibold" style="font-size: 11px;">
                    {{ $products->total() }} Formulations
                </span>
            </h6>
            <small class="text-muted" style="font-size: 11px;">Consolidated national repository of pharmaceutical products and batch associations</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(request()->anyFilled(['search', 'manufacturer_id', 'dosage_form', 'classification', 'status', 'category']))
                <span class="badge bg-info-subtle text-info rounded-pill px-2.5 py-1 small">
                    <i class="bi bi-funnel me-1"></i> Filtered Results
                </span>
                <a href="{{ route('admin.medicines') }}" class="btn btn-sm btn-light border rounded-3 py-1 px-2 text-muted" style="font-size: 11px;">
                    Clear All
                </a>
            @endif
        </div>
    </div>

    @if ($products->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.04em;">
                    <tr>
                        <th class="ps-4">Medicine / Formulation</th>
                        <th>Manufacturer</th>
                        <th>Category & Classification</th>
                        <th>Dosage & Strength</th>
                        <th>Registration # / NDC</th>
                        <th>Status</th>
                        <th>Batches</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @foreach ($products as $p)
                        @php
                            $mfgName = $p->manufacturer->manufacturerProfile->company_name 
                                ?? $p->manufacturer->organization_name 
                                ?? $p->manufacturer->name 
                                ?? $p->manufacturer_name 
                                ?? 'Origin Manufacturer';
                        @endphp
                        <tr>
                            <!-- Medicine / Formulation -->
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($p->product_image)
                                        <img src="{{ asset('storage/' . $p->product_image) }}" alt="{{ $p->product_name }}" class="rounded-3 object-fit-contain bg-light p-1 border" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.1) !important;">
                                    @else
                                        <div class="rounded-3 bg-light text-secondary d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.1) !important;">
                                            <i class="bi bi-capsule fs-5 text-teal"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <button type="button" class="btn p-0 border-0 fw-bold text-dark text-start text-decoration-none shadow-none" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $p->id }}">
                                            {{ $p->product_name }}
                                        </button>
                                        <div class="text-muted" style="font-size: 11px;">
                                            @if ($p->generic_name)
                                                <span>{{ $p->generic_name }}</span>
                                            @endif
                                            @if ($p->brand_name && $p->brand_name !== $p->product_name)
                                                <span class="text-muted opacity-75"> &bull; Brand: {{ $p->brand_name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Manufacturer -->
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark border px-2.5 py-1 rounded-2 fw-semibold">
                                        <i class="bi bi-building me-1 text-primary"></i>
                                        {{ $mfgName }}
                                    </span>
                                </div>
                                @if($p->manufacturer && $p->manufacturer->email)
                                    <small class="text-muted d-block mt-0.5" style="font-size: 10px;">{{ $p->manufacturer->email }}</small>
                                @endif
                            </td>

                            <!-- Category & Classification -->
                            <td>
                                <div class="mb-1">
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 10px;">
                                        {{ $p->category ?? 'General Medicine' }}
                                    </span>
                                </div>
                                <div>
                                    @if ($p->classification === 'Prescription (Rx)')
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">
                                            <i class="bi bi-prescription2 me-1"></i> Rx Only
                                        </span>
                                    @elseif ($p->classification === 'Over The Counter (OTC)')
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">
                                            <i class="bi bi-shield-check me-1"></i> OTC
                                        </span>
                                    @elseif ($p->classification === 'Controlled Substance')
                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Controlled
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">
                                            {{ $p->classification ?? 'Standard' }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Dosage Form & Strength -->
                            <td>
                                <strong class="text-dark d-block">{{ $p->dosage_form }}</strong>
                                <small class="text-muted d-block" style="font-size: 11px;">{{ $p->strength }}</small>
                            </td>

                            <!-- Registration # / NDC -->
                            <td>
                                <div class="font-monospace text-dark fw-semibold" style="font-size: 11px;">
                                    {{ $p->registration_number ?? 'Pending Reg' }}
                                </div>
                                @if ($p->regulatory_approval_number)
                                    <div class="text-muted font-monospace" style="font-size: 10px;">
                                        Appr: {{ $p->regulatory_approval_number }}
                                    </div>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td>
                                @if ($p->status === 'active')
                                    <span class="badge badge-verified kpi-pill">
                                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                                        Active
                                    </span>
                                @elseif ($p->status === 'under_review')
                                    <span class="badge badge-review kpi-pill">
                                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                                        Under Review
                                    </span>
                                @elseif ($p->status === 'inactive')
                                    <span class="badge badge-pending kpi-pill">
                                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                                        Inactive
                                    </span>
                                @else
                                    <span class="badge badge-suspended kpi-pill">
                                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                                        {{ ucfirst($p->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Associated Batches Count Badge -->
                            <td>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-info rounded-pill px-2.5 py-0.5 fw-bold d-inline-flex align-items-center gap-1 shadow-none" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#batchesModal{{ $p->id }}"
                                        title="View All Associated Batches">
                                    <i class="bi bi-boxes"></i>
                                    <span>{{ $p->batches_count ?? $p->batches->count() }}</span>
                                    <span class="d-none d-md-inline">Batches</span>
                                </button>
                            </td>

                            <!-- Actions -->
                            <td class="pe-4 text-end">
                                <div class="d-inline-flex gap-1">
                                    <!-- View Batches Modal Trigger -->
                                    <button type="button" 
                                            class="btn btn-sm btn-light border px-2.5 py-1 rounded-2 text-teal fw-semibold" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#batchesModal{{ $p->id }}" 
                                            title="Inspect Associated Batches">
                                        <i class="bi bi-boxes me-1"></i> Batches
                                    </button>
                                    
                                    <!-- View Details Modal Trigger -->
                                    <button type="button" 
                                            class="btn btn-sm btn-light border px-2 py-1 rounded-2 text-muted" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#detailsModal{{ $p->id }}" 
                                            title="View Formulation Details">
                                        <i class="bi bi-info-circle"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- BATCH ASSOCIATION MODAL -->
                        <div class="modal fade text-start" id="batchesModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-0 rounded-top-4 pb-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-3 bg-teal-subtle text-teal p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                <i class="bi bi-boxes fs-5"></i>
                                            </div>
                                            <div>
                                                <h6 class="modal-title fw-bold text-dark mb-0">
                                                    Associated Production Batches
                                                </h6>
                                                <small class="text-muted">{{ $p->product_name }} &bull; {{ $mfgName }}</small>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <!-- Medicine Summary Banner -->
                                        <div class="p-3 rounded-3 mb-3 bg-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
                                            <div>
                                                <div class="small fw-bold text-dark">{{ $p->generic_name }} ({{ $p->strength }})</div>
                                                <div class="text-muted" style="font-size: 11px;">
                                                    Dosage: {{ $p->dosage_form }} &bull; Reg: {{ $p->registration_number ?? 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-1 fw-bold">
                                                    {{ $p->batches->count() }} Linked Lots
                                                </span>
                                            </div>
                                        </div>

                                        @if ($p->batches->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                                                        <tr>
                                                            <th>Batch / GTIN</th>
                                                            <th>Mfg / Expiry Date</th>
                                                            <th>Quantity</th>
                                                            <th>Status</th>
                                                            <th class="text-end pe-2">Track & Trace</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="small">
                                                        @foreach ($p->batches as $batch)
                                                            <tr>
                                                                <td>
                                                                    <div class="fw-bold font-monospace text-dark">{{ $batch->batch_number }}</div>
                                                                    <small class="text-muted" style="font-size: 10px;">GTIN: {{ $batch->gtin ?? 'N/A' }}</small>
                                                                </td>
                                                                <td>
                                                                    <div>Mfg: {{ $batch->manufacturing_date ? $batch->manufacturing_date->format('M d, Y') : 'N/A' }}</div>
                                                                    <small class="text-muted" style="font-size: 10px;">
                                                                        Exp: {{ $batch->expiry_date ? $batch->expiry_date->format('M d, Y') : 'N/A' }}
                                                                    </small>
                                                                </td>
                                                                <td>
                                                                    <span class="fw-semibold text-dark">{{ number_format($batch->quantity) }}</span>
                                                                    <span class="text-muted" style="font-size: 10px;">{{ $batch->unit_of_measurement }}</span>
                                                                </td>
                                                                <td>
                                                                    @if ($batch->status === 'active')
                                                                        <span class="badge bg-success-subtle text-success px-2.5 py-0.5 rounded-pill fw-semibold" style="font-size: 10px;">
                                                                            Active
                                                                        </span>
                                                                    @elseif ($batch->status === 'recalled')
                                                                        <span class="badge bg-danger text-white px-2.5 py-0.5 rounded-pill fw-bold" style="font-size: 10px;">
                                                                            Recalled
                                                                        </span>
                                                                    @elseif ($batch->status === 'expired')
                                                                        <span class="badge bg-warning-subtle text-warning px-2.5 py-0.5 rounded-pill fw-semibold" style="font-size: 10px;">
                                                                            Expired
                                                                        </span>
                                                                    @else
                                                                        <span class="badge bg-secondary-subtle text-secondary px-2.5 py-0.5 rounded-pill fw-semibold" style="font-size: 10px;">
                                                                            {{ ucfirst($batch->status) }}
                                                                        </span>
                                                                    @endif
                                                                </td>
                                                                <td class="text-end pe-2">
                                                                    @if(Route::has('admin.track'))
                                                                        <a href="{{ route('admin.track', ['query' => $batch->batch_number]) }}" class="btn btn-sm btn-outline-primary rounded-2 py-0.5 px-2" style="font-size: 11px;">
                                                                            <i class="bi bi-geo-alt me-1"></i> Track
                                                                        </a>
                                                                    @else
                                                                        <a href="{{ url('/admin/track?query=' . urlencode($batch->batch_number)) }}" class="btn btn-sm btn-outline-primary rounded-2 py-0.5 px-2" style="font-size: 11px;">
                                                                            <i class="bi bi-geo-alt me-1"></i> Track
                                                                        </a>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                                <div class="fw-semibold">No Associated Batches Found</div>
                                                <small class="text-muted">This medicine formulation has not yet recorded any serialized manufacturing batches.</small>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer border-0 p-3 pt-0">
                                        <button type="button" class="btn btn-sm btn-light rounded-3 px-3" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PRODUCT DETAILS INSPECTION MODAL -->
                        <div class="modal fade text-start" id="detailsModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-0 rounded-top-4 pb-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-3 bg-primary-subtle text-primary p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                <i class="bi bi-file-earmark-medical fs-5"></i>
                                            </div>
                                            <div>
                                                <h6 class="modal-title fw-bold text-dark mb-0">
                                                    {{ $p->product_name }}
                                                </h6>
                                                <small class="text-muted">Full Regulatory Dossier & Formulation Profile</small>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Generic / Scientific Name</span>
                                                    <span class="fw-bold text-dark">{{ $p->generic_name }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Brand Name</span>
                                                    <span class="fw-bold text-dark">{{ $p->brand_name ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Therapeutic Category</span>
                                                    <span class="fw-semibold text-dark">{{ $p->category }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Classification</span>
                                                    <span class="fw-semibold text-dark">{{ $p->classification }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Dosage Form & Strength</span>
                                                    <span class="fw-semibold text-dark">{{ $p->dosage_form }} &bull; {{ $p->strength }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Packaging Type & UOM</span>
                                                    <span class="fw-semibold text-dark">{{ $p->packaging_type ?? 'Standard' }} ({{ $p->unit_of_measurement }})</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Regulatory Approval Number</span>
                                                    <span class="font-monospace fw-bold text-teal">{{ $p->regulatory_approval_number ?? 'Pending Approval' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Registration / NDC Code</span>
                                                    <span class="font-monospace fw-bold text-dark">{{ $p->registration_number ?? 'Pending Registration' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Shelf Life</span>
                                                    <span class="fw-semibold text-dark">{{ $p->shelf_life ?? '24 Months' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 rounded-3 bg-light border">
                                                    <span class="text-muted small d-block mb-1">Storage Conditions</span>
                                                    <span class="fw-semibold text-dark">{{ $p->storage_conditions ?? 'Store between 15°C and 25°C' }}</span>
                                                </div>
                                            </div>
                                            @if ($p->composition)
                                                <div class="col-12">
                                                    <div class="p-3 rounded-3 bg-light border">
                                                        <span class="text-muted small d-block mb-1">Active Composition & Excipients</span>
                                                        <span class="small text-dark">{{ $p->composition }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                            @if ($p->description)
                                                <div class="col-12">
                                                    <div class="p-3 rounded-3 bg-light border">
                                                        <span class="text-muted small d-block mb-1">Clinical Indications & Formulation Notes</span>
                                                        <span class="small text-dark">{{ $p->description }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-3 pt-0">
                                        <button type="button" class="btn btn-sm btn-light rounded-3 px-3" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="card-footer bg-transparent py-3 px-4 border-top-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing <span class="fw-semibold text-dark">{{ $products->firstItem() ?? 0 }}</span> to <span class="fw-semibold text-dark">{{ $products->lastItem() ?? 0 }}</span> of <span class="fw-semibold text-dark">{{ $products->total() }}</span> formulations
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
    @else
        <!-- EMPTY STATE -->
        <div class="text-center py-5">
            <div class="rounded-circle bg-light p-4 d-inline-flex align-items-center justify-content-center mb-3 text-secondary" style="width: 80px; height: 80px;">
                <i class="bi bi-capsule fs-1 text-teal opacity-75"></i>
            </div>
            <h6 class="fw-bold text-dark mb-1">No Medicines Found</h6>
            <p class="text-muted small mb-3">No formulations matched the specified search terms and regulatory filter criteria.</p>
            <a href="{{ route('admin.medicines') }}" class="btn btn-sm btn-primary rounded-3 px-3 fw-bold">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filters
            </a>
        </div>
    @endif
</div>

<style>
    /* Dark Theme Compatibility for Catalog Page */
    body.dark-theme .filter-input {
        background-color: var(--smt-input-bg) !important;
        border-color: var(--smt-input-border) !important;
        color: var(--smt-text-dark) !important;
    }
    body.dark-theme .filter-input:focus {
        border-color: var(--smt-primary) !important;
        box-shadow: 0 0 0 2px var(--smt-primary-glow) !important;
    }
    body.dark-theme .filter-input option {
        background-color: #0D1C30;
        color: #F8FAFC;
    }
    body.dark-theme .modal-content {
        background-color: #0D1C30 !important;
        color: #F8FAFC !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    body.dark-theme .modal-header,
    body.dark-theme .modal-footer {
        border-color: rgba(255, 255, 255, 0.08) !important;
    }
    body.dark-theme .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
    body.dark-theme .bg-teal-subtle {
        background-color: rgba(0, 191, 166, 0.15) !important;
    }
    body.dark-theme .text-teal {
        color: #00BFA6 !important;
    }
</style>
@endsection
