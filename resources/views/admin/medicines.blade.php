@extends('layouts.admin')

@section('title', 'Medicines & Formulations Catalog | SmartMedTrack Authority')
@section('page-title', 'Medicines Catalog')
@section('page-subtitle', 'Cross-manufacturer master directory of pharmaceutical products, active formulations, and batch links')

@section('content')
<!-- PAGE TITLE & HERO SECTION -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h4 class="fw-bold text-dark mb-0" style="letter-spacing: -0.025em;">Medicines & Formulations Catalog</h4>
            <span class="badge bg-teal-subtle text-teal rounded-pill px-2.5 py-1 small fw-bold">
                <i class="bi bi-shield-check me-1"></i> Authority Master
            </span>
        </div>
        <p class="text-muted small mb-0">Cross-manufacturer master directory of pharmaceutical products, active formulations, and serial batch links.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route('admin.reports.export', ['type' => 'regulatory_summary']) }}" class="btn btn-sm btn-outline-secondary rounded-3 d-inline-flex align-items-center gap-1.5 fw-semibold" title="Export Regulatory Report">
            <i class="bi bi-download"></i>
            <span>Export Dossier</span>
        </a>
        <a href="{{ route('admin.medicines') }}" class="btn btn-sm btn-light border rounded-3 d-inline-flex align-items-center gap-1 text-muted" title="Refresh Catalog">
            <i class="bi bi-arrow-clockwise"></i>
            <span class="d-none d-sm-inline">Refresh</span>
        </a>
    </div>
</div>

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
            <div class="kpi-value">{{ number_format($totalProducts ?? $totalMedicines ?? 0) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Master Catalog
                </span>
                <small class="text-muted">Registered Formulas</small>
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
            <div class="kpi-value" style="color: #0D9488 !important;">{{ number_format($activeProducts ?? $activeMedicines ?? 0) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    In Circulation
                </span>
                <small class="text-muted">Authorized for Sale</small>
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
            <div class="kpi-value" style="color: #D97706 !important;">{{ number_format($totalBatches ?? 0) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-pending kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Serialized Batches
                </span>
                <small>
                    @if(isset($recalledBatches) && $recalledBatches > 0)
                        <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $recalledBatches }} Recalled</span>
                    @else
                        <span class="text-muted">Supply Chain Tracked</span>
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
            <div class="kpi-value" style="color: #2563EB !important;">{{ number_format($totalManufacturers ?? (isset($manufacturers) ? $manufacturers->count() : 0)) }}</div>
            <div class="kpi-footer">
                <span class="badge badge-review kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Origin Facilities
                </span>
                <small class="text-muted">Licensed Producers</small>
            </div>
        </div>
    </div>
</div>

<!-- FILTER & SEARCH TOOLBAR -->
<div class="card border-0 mb-4 filter-card">
    <div class="card-body p-3 p-lg-3.5">
        <form method="GET" action="{{ route('admin.medicines') }}" id="filterForm">
            <div class="row g-2 g-md-2.5 align-items-end">
                <!-- Search Input -->
                <div class="col-12 col-md-4 col-xl-3">
                    <label class="form-label mb-1.5 filter-label">Search Catalog</label>
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-2.5 text-muted" style="font-size: 0.8rem;"></i>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               class="form-control form-control-sm rounded-2 ps-4 filter-input" 
                               placeholder="Medicine name, brand, generic, NDC...">
                    </div>
                </div>

                <!-- Manufacturer Select -->
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label mb-1.5 filter-label">Manufacturer</label>
                    <select name="manufacturer_id" class="form-select form-select-sm rounded-2 filter-input">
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
                    <label class="form-label mb-1.5 filter-label">Dosage Form</label>
                    <select name="dosage_form" class="form-select form-select-sm rounded-2 filter-input">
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
                    <label class="form-label mb-1.5 filter-label">Classification</label>
                    <select name="classification" class="form-select form-select-sm rounded-2 filter-input">
                        <option value="">All Classifications</option>
                        <option value="Prescription (Rx)" {{ request('classification') === 'Prescription (Rx)' ? 'selected' : '' }}>Prescription (Rx)</option>
                        <option value="Over The Counter (OTC)" {{ request('classification') === 'Over The Counter (OTC)' ? 'selected' : '' }}>Over The Counter (OTC)</option>
                        <option value="Controlled Substance" {{ request('classification') === 'Controlled Substance' ? 'selected' : '' }}>Controlled Substance</option>
                    </select>
                </div>

                <!-- Status Select -->
                <div class="col-6 col-md-3 col-xl-1">
                    <label class="form-label mb-1.5 filter-label">Status</label>
                    <select name="status" class="form-select form-select-sm rounded-2 filter-input">
                        <option value="">All</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="discontinued" {{ request('status') === 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-12 col-md-6 col-xl-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-teal flex-grow-1 rounded-2 fw-bold d-flex align-items-center justify-content-center gap-1.5" style="height: 33px;">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                    <a href="{{ route('admin.medicines') }}" class="btn btn-sm btn-outline-secondary rounded-2 d-flex align-items-center justify-content-center px-2.5" style="height: 33px;" title="Reset Filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>

            <!-- ACTIVE FILTERS CHIP BAR -->
            @if(request()->anyFilled(['search', 'manufacturer_id', 'dosage_form', 'classification', 'status', 'category']))
                <div class="d-flex flex-wrap align-items-center gap-1.5 mt-2.5 pt-2 border-top border-subtle small">
                    <span class="text-muted small fw-semibold me-1"><i class="bi bi-funnel me-1"></i>Active filters:</span>
                    @if(request('search'))
                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">Search: "{{ request('search') }}"</span>
                    @endif
                    @if(request('dosage_form'))
                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">Dosage: {{ request('dosage_form') }}</span>
                    @endif
                    @if(request('classification'))
                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">Class: {{ request('classification') }}</span>
                    @endif
                    @if(request('status'))
                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">Status: {{ ucfirst(request('status')) }}</span>
                    @endif
                    <a href="{{ route('admin.medicines') }}" class="text-danger text-decoration-none small fw-bold ms-auto">
                        <i class="bi bi-x-circle me-1"></i>Clear all
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<!-- MEDICINES DATA TABLE CARD -->
<div class="card border-0 mb-4 overflow-hidden">
    <div class="card-header bg-transparent py-3 px-3.5 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.95rem;">
                    Medicines & Formulations Directory
                </h6>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill fw-semibold" style="font-size: 11px;">
                    {{ $products->total() }} Formulations
                </span>
            </div>
            <small class="text-muted" style="font-size: 11.5px;">Consolidated national repository of pharmaceutical products and batch associations</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(request()->anyFilled(['search', 'manufacturer_id', 'dosage_form', 'classification', 'status', 'category']))
                <span class="badge bg-teal-subtle text-teal rounded-pill px-2.5 py-1 small">
                    <i class="bi bi-check2 me-1"></i> Filtered Results
                </span>
            @endif
        </div>
    </div>

    @if ($products->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 modern-table">
                <thead>
                    <tr>
                        <th class="ps-3.5" style="min-width: 260px;">Medicine / Formulation</th>
                        <th style="min-width: 170px;">Manufacturer</th>
                        <th style="min-width: 160px;">Category & Classification</th>
                        <th style="min-width: 130px;">Dosage & Strength</th>
                        <th style="min-width: 140px;">Registration # / NDC</th>
                        <th style="min-width: 110px;">Status</th>
                        <th style="min-width: 110px;">Batches</th>
                        <th class="pe-3.5 text-end" style="min-width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $p)
                        @php
                            $mfgName = $p->manufacturer->manufacturerProfile->company_name 
                                ?? $p->manufacturer->organization_name 
                                ?? $p->manufacturer->name 
                                ?? $p->manufacturer_name 
                                ?? 'Origin Manufacturer';
                            $batchCount = $p->batches_count ?? $p->batches->count();
                        @endphp
                        <tr>
                            <!-- Medicine / Formulation -->
                            <td class="ps-3.5">
                                <div class="d-flex align-items-center gap-2.5">
                                    @if ($p->product_image)
                                        <img src="{{ asset('storage/' . $p->product_image) }}" alt="{{ $p->product_name }}" class="product-thumb">
                                    @else
                                        <div class="product-thumb-placeholder">
                                            <i class="bi bi-capsule"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <button type="button" class="product-name-link" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $p->id }}" title="Click to view regulatory dossier">
                                            {{ $p->product_name }}
                                        </button>
                                        <div class="text-muted d-flex align-items-center gap-1.5 flex-wrap" style="font-size: 11.5px; line-height: 1.3;">
                                            @if ($p->generic_name)
                                                <span>{{ $p->generic_name }}</span>
                                            @endif
                                            @if ($p->brand_name && $p->brand_name !== $p->product_name)
                                                <span class="opacity-50">&bull;</span>
                                                <span class="text-muted opacity-80">Brand: {{ $p->brand_name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Manufacturer -->
                            <td>
                                <div class="d-flex align-items-center gap-1.5">
                                    <span class="mfg-pill">
                                        <i class="bi bi-building text-primary"></i>
                                        <span class="text-truncate" style="max-width: 150px;">{{ $mfgName }}</span>
                                    </span>
                                </div>
                                @if($p->manufacturer && $p->manufacturer->email)
                                    <small class="text-muted d-block mt-0.5" style="font-size: 10.5px;">{{ $p->manufacturer->email }}</small>
                                @endif
                            </td>

                            <!-- Category & Classification -->
                            <td>
                                <div class="mb-1">
                                    <span class="badge-category">
                                        {{ $p->category ?? 'General Medicine' }}
                                    </span>
                                </div>
                                <div>
                                    @if ($p->classification === 'Prescription (Rx)')
                                        <span class="badge-rx">
                                            <i class="bi bi-prescription2"></i> Rx Only
                                        </span>
                                    @elseif ($p->classification === 'Over The Counter (OTC)')
                                        <span class="badge-otc">
                                            <i class="bi bi-shield-check"></i> OTC
                                        </span>
                                    @elseif ($p->classification === 'Controlled Substance')
                                        <span class="badge-controlled">
                                            <i class="bi bi-exclamation-triangle-fill"></i> Controlled
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 10px;">
                                            {{ $p->classification ?? 'Standard' }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Dosage Form & Strength -->
                            <td>
                                <div class="fw-semibold text-dark">{{ $p->dosage_form }}</div>
                                <small class="text-muted d-block" style="font-size: 11px;">{{ $p->strength }}</small>
                            </td>

                            <!-- Registration # / NDC -->
                            <td>
                                <div class="font-monospace fw-semibold code-tag">
                                    {{ $p->registration_number ?? 'Pending Reg' }}
                                </div>
                                @if ($p->regulatory_approval_number)
                                    <div class="text-muted font-monospace mt-0.5" style="font-size: 10px;">
                                        Appr: {{ $p->regulatory_approval_number }}
                                    </div>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td>
                                @if ($p->status === 'active')
                                    <span class="status-chip status-active">
                                        <span class="chip-dot"></span>
                                        Active
                                    </span>
                                @elseif ($p->status === 'under_review')
                                    <span class="status-chip status-review">
                                        <span class="chip-dot"></span>
                                        Under Review
                                    </span>
                                @elseif ($p->status === 'inactive')
                                    <span class="status-chip status-inactive">
                                        <span class="chip-dot"></span>
                                        Inactive
                                    </span>
                                @else
                                    <span class="status-chip status-suspended">
                                        <span class="chip-dot"></span>
                                        {{ ucfirst($p->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Associated Batches Count Badge -->
                            <td>
                                <button type="button" 
                                        class="btn btn-sm btn-batch-pill" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#batchesModal{{ $p->id }}"
                                        title="View All Associated Batches">
                                    <i class="bi bi-boxes text-teal"></i>
                                    <span class="fw-bold">{{ $batchCount }}</span>
                                    <span>{{ $batchCount === 1 ? 'Batch' : 'Batches' }}</span>
                                </button>
                            </td>

                            <!-- Actions -->
                            <td class="pe-3.5 text-end">
                                <div class="d-inline-flex align-items-center gap-1.5">
                                    <!-- View Batches Modal Trigger -->
                                    <button type="button" 
                                            class="btn btn-sm btn-light border rounded-2 px-2 py-1 text-teal fw-semibold action-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#batchesModal{{ $p->id }}" 
                                            title="Inspect Associated Batches">
                                        <i class="bi bi-boxes me-1"></i> Batches
                                    </button>
                                    
                                    <!-- View Details Modal Trigger -->
                                    <button type="button" 
                                            class="btn btn-sm btn-light border rounded-2 px-2 py-1 text-muted action-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#detailsModal{{ $p->id }}" 
                                            title="View Formulation Details">
                                        <i class="bi bi-info-circle"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div> <!-- end table-responsive -->

        <!-- MODALS (Rendered outside table to prevent HTML parsing errors) -->
        @foreach ($products as $p)
            @php
                $mfgName = $p->manufacturer->manufacturerProfile->company_name 
                    ?? $p->manufacturer->organization_name 
                    ?? $p->manufacturer->name 
                    ?? $p->manufacturer_name 
                    ?? 'Origin Manufacturer';
            @endphp

            <!-- BATCH ASSOCIATION MODAL -->
            <div class="modal fade text-start" id="batchesModal{{ $p->id }}" tabindex="-1" aria-labelledby="batchesModalLabel{{ $p->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content rounded-3 border-0 shadow">
                        <div class="modal-header border-bottom pb-3">
                            <div class="d-flex align-items-center gap-2.5">
                                <div class="rounded-2 bg-teal-subtle text-teal p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-boxes fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="modal-title fw-bold text-dark mb-0" id="batchesModalLabel{{ $p->id }}">
                                        Associated Production Batches
                                    </h6>
                                    <small class="text-muted">{{ $p->product_name }} &bull; {{ $mfgName }}</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3.5">
                            <!-- Medicine Summary Banner -->
                            <div class="p-3 rounded-2 mb-3 bg-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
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
                                    <table class="table table-hover align-middle mb-0 small">
                                        <thead class="table-light text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.05em;">
                                            <tr>
                                                <th>Batch / GTIN</th>
                                                <th>Mfg / Expiry Date</th>
                                                <th>Quantity</th>
                                                <th>Status</th>
                                                <th class="text-end pe-2">Track & Trace</th>
                                            </tr>
                                        </thead>
                                        <tbody>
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
                                                            <span class="status-chip status-active" style="font-size: 10.5px;">
                                                                <span class="chip-dot"></span> Active
                                                            </span>
                                                        @elseif ($batch->status === 'recalled')
                                                            <span class="status-chip status-suspended" style="font-size: 10.5px;">
                                                                <span class="chip-dot"></span> Recalled
                                                            </span>
                                                        @elseif ($batch->status === 'expired')
                                                            <span class="status-chip status-inactive" style="font-size: 10.5px;">
                                                                <span class="chip-dot"></span> Expired
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary-subtle text-secondary px-2 py-0.5 rounded-pill" style="font-size: 10px;">
                                                                {{ ucfirst($batch->status) }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end pe-2">
                                                        <a href="{{ route('admin.traceability', ['search' => $batch->batch_number]) }}" class="btn btn-sm btn-outline-teal rounded-2 py-0.5 px-2" style="font-size: 11px;">
                                                            <i class="bi bi-geo-alt me-1"></i> Track
                                                        </a>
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
                        <div class="modal-footer border-top p-2.5">
                            <button type="button" class="btn btn-sm btn-light rounded-2 px-3" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PRODUCT DETAILS INSPECTION MODAL -->
            <div class="modal fade text-start" id="detailsModal{{ $p->id }}" tabindex="-1" aria-labelledby="detailsModalLabel{{ $p->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content rounded-3 border-0 shadow">
                        <div class="modal-header border-bottom pb-3">
                            <div class="d-flex align-items-center gap-2.5">
                                <div class="rounded-2 bg-primary-subtle text-primary p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-file-earmark-medical fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="modal-title fw-bold text-dark mb-0" id="detailsModalLabel{{ $p->id }}">
                                        {{ $p->product_name }}
                                    </h6>
                                    <small class="text-muted">Full Regulatory Dossier & Formulation Profile</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3.5">
                            <div class="row g-2.5">
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Generic / Scientific Name</span>
                                        <span class="fw-bold text-dark">{{ $p->generic_name }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Brand Name</span>
                                        <span class="fw-bold text-dark">{{ $p->brand_name ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Therapeutic Category</span>
                                        <span class="fw-semibold text-dark">{{ $p->category }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Classification</span>
                                        <span class="fw-semibold text-dark">{{ $p->classification }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Dosage Form & Strength</span>
                                        <span class="fw-semibold text-dark">{{ $p->dosage_form }} &bull; {{ $p->strength }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Packaging Type & UOM</span>
                                        <span class="fw-semibold text-dark">{{ $p->packaging_type ?? 'Standard' }} ({{ $p->unit_of_measurement }})</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Regulatory Approval Number</span>
                                        <span class="font-monospace fw-bold text-teal">{{ $p->regulatory_approval_number ?? 'Pending Approval' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Registration / NDC Code</span>
                                        <span class="font-monospace fw-bold text-dark">{{ $p->registration_number ?? 'Pending Registration' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Shelf Life</span>
                                        <span class="fw-semibold text-dark">{{ $p->shelf_life ?? '24 Months' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 rounded-2 bg-light border">
                                        <span class="text-muted small d-block mb-0.5">Storage Conditions</span>
                                        <span class="fw-semibold text-dark">{{ $p->storage_conditions ?? 'Store between 15°C and 25°C' }}</span>
                                    </div>
                                </div>
                                @if ($p->composition)
                                    <div class="col-12">
                                        <div class="p-2.5 rounded-2 bg-light border">
                                            <span class="text-muted small d-block mb-0.5">Active Composition & Excipients</span>
                                            <span class="small text-dark">{{ $p->composition }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if ($p->description)
                                    <div class="col-12">
                                        <div class="p-2.5 rounded-2 bg-light border">
                                            <span class="text-muted small d-block mb-0.5">Clinical Indications & Formulation Notes</span>
                                            <span class="small text-dark">{{ $p->description }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer border-top p-2.5">
                            <button type="button" class="btn btn-sm btn-light rounded-2 px-3" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- PAGINATION -->
        <div class="card-footer bg-transparent py-3 px-3.5 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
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
            <div class="rounded-circle bg-light p-3.5 d-inline-flex align-items-center justify-content-center mb-3 text-secondary" style="width: 64px; height: 64px;">
                <i class="bi bi-capsule fs-2 text-teal opacity-75"></i>
            </div>
            <h6 class="fw-bold text-dark mb-1">No Formulations Found</h6>
            <p class="text-muted small mb-3">No medicines matched the specified search keywords and filter criteria.</p>
            <a href="{{ route('admin.medicines') }}" class="btn btn-sm btn-teal rounded-2 px-3">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filters
            </a>
        </div>
    @endif
</div>

<style>
    /* ── PAGE SPECIFIC POLISH ── */
    .filter-card {
        box-shadow: var(--smt-shadow-xs) !important;
    }

    .filter-label {
        font-size: 0.76rem !important;
        font-weight: 700 !important;
        color: var(--smt-text-muted) !important;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .filter-input {
        background-color: var(--smt-input-bg) !important;
        border-color: var(--smt-input-border) !important;
        color: var(--smt-text-dark) !important;
        font-size: 0.82rem !important;
        height: 33px;
        transition: border-color var(--smt-transition-fast), box-shadow var(--smt-transition-fast);
    }

    .filter-input:focus {
        border-color: var(--smt-admin-primary) !important;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15) !important;
    }

    /* Product Thumbnail */
    .product-thumb {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        object-fit: contain;
        background: var(--smt-table-head);
        padding: 2px;
        border: 1px solid var(--smt-border);
        flex-shrink: 0;
    }

    .product-thumb-placeholder {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: rgba(13, 148, 136, 0.08);
        color: #0D9488;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        border: 1px solid rgba(13, 148, 136, 0.2);
        flex-shrink: 0;
    }

    body.dark-theme .product-thumb-placeholder {
        background: rgba(13, 148, 136, 0.18);
        color: #2DD4BF;
        border-color: rgba(45, 212, 191, 0.3);
    }

    .product-name-link {
        background: none;
        border: none;
        padding: 0;
        font-weight: 650;
        color: var(--smt-text-dark);
        text-align: left;
        font-size: 0.88rem;
        line-height: 1.25;
        transition: color var(--smt-transition-fast);
    }

    .product-name-link:hover {
        color: var(--smt-admin-primary);
        text-decoration: underline;
    }

    /* Manufacturer Pill */
    .mfg-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--smt-text-dark);
    }

    /* Category Badge */
    .badge-category {
        display: inline-flex;
        align-items: center;
        padding: 2px 7px;
        font-size: 10px;
        font-weight: 650;
        border-radius: 4px;
        background: rgba(148, 163, 184, 0.12);
        color: var(--smt-text-muted);
        border: 1px solid rgba(148, 163, 184, 0.22);
    }

    /* Code Tag */
    .code-tag {
        font-size: 11px;
        color: var(--smt-text-dark);
        display: inline-block;
        padding: 1.5px 6px;
        background: rgba(148, 163, 184, 0.1);
        border: 1px solid rgba(148, 163, 184, 0.2);
        border-radius: 4px;
    }

    /* Modern Status Chips */
    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 5.5px;
        font-size: 11.5px;
        font-weight: 650;
        padding: 2.5px 8px;
        border-radius: 9999px;
        white-space: nowrap;
    }

    .status-chip .chip-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: currentColor;
    }

    .status-active {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .status-review {
        background: rgba(245, 158, 11, 0.1);
        color: #D97706;
        border: 1px solid rgba(245, 158, 11, 0.25);
    }
    .status-inactive {
        background: rgba(100, 116, 139, 0.1);
        color: #475569;
        border: 1px solid rgba(100, 116, 139, 0.25);
    }
    .status-suspended {
        background: rgba(239, 68, 68, 0.1);
        color: #DC2626;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }

    body.dark-theme .status-active { background: rgba(16, 185, 129, 0.18); color: #34D399; border-color: rgba(52, 211, 153, 0.3); }
    body.dark-theme .status-review { background: rgba(245, 158, 11, 0.18); color: #FBBF24; border-color: rgba(251, 191, 36, 0.3); }
    body.dark-theme .status-inactive { background: rgba(148, 163, 184, 0.15); color: #CBD5E1; border-color: rgba(203, 213, 225, 0.3); }
    body.dark-theme .status-suspended { background: rgba(239, 68, 68, 0.18); color: #F87171; border-color: rgba(248, 113, 113, 0.3); }

    /* Batches Pill Button */
    .btn-batch-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2.5px 9px;
        font-size: 11.5px;
        border-radius: 9999px;
        background: rgba(13, 148, 136, 0.08);
        border: 1px solid rgba(13, 148, 136, 0.25);
        color: var(--smt-text-dark);
        font-weight: 550;
        transition: all var(--smt-transition-fast);
    }

    .btn-batch-pill:hover {
        background: rgba(13, 148, 136, 0.16);
        border-color: #0D9488;
        transform: translateY(-1px);
    }

    body.dark-theme .btn-batch-pill {
        background: rgba(13, 148, 136, 0.15);
        border-color: rgba(45, 212, 191, 0.3);
        color: #F8FAFC;
    }

    /* Action Buttons in Row */
    .action-btn {
        font-size: 11.5px !important;
        font-weight: 600 !important;
        transition: all var(--smt-transition-fast);
    }

    .action-btn:hover {
        background-color: var(--smt-table-head) !important;
        border-color: var(--smt-admin-primary) !important;
        color: var(--smt-admin-primary) !important;
    }

    /* Modern Table Headers & Rows */
    .modern-table thead th {
        font-size: 0.72rem !important;
        font-weight: 750 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        color: var(--smt-text-muted) !important;
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
        background-color: var(--smt-table-head) !important;
        border-bottom: 1px solid var(--smt-border) !important;
    }

    .modern-table tbody td {
        padding-top: 0.85rem !important;
        padding-bottom: 0.85rem !important;
        border-bottom: 1px solid var(--smt-table-border) !important;
        font-size: 0.84rem;
    }
</style>
@endsection
