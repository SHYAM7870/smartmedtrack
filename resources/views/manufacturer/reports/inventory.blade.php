@extends('layouts.manufacturer')

@section('title', 'Inventory & Stock Valuation Report | SmartMedTrack')
@section('page-title', 'Inventory Valuation & Audit Report')
@section('page-subtitle', 'Cross-Sectional Stock Valuation, Free vs Reserved Allocations, Raw Material Lots & Reservation Locks')

@section('content')
    <!-- Inventory Aggregate Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Total Finished Stock</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(49, 95, 196, 0.1); color: #315FC4;">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #315FC4;">{{ number_format($totalFinishedUnits) }}</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-info">All Batches</span>
                    <span class="text-muted small">Warehouse Inventory</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Free / Available Stock</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(13, 148, 136, 0.1); color: #0D9488;">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
                <div class="smt-kpi-value text-teal">{{ number_format($totalFreeFinishedUnits) }}</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-teal">Unreserved</span>
                    <span class="text-muted small">Sellable Inventory</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Reserved for Orders</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(152, 100, 0, 0.1); color: #986400;">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #986400;">{{ number_format($totalReservedFinishedUnits) }}</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-warning">Allocated</span>
                    <span class="text-muted small">Order Holds</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Raw Material Lots</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(139, 92, 246, 0.1); color: #8B5CF6;">
                        <i class="bi bi-layers"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #8B5CF6;">{{ number_format($totalRawLots) }}</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-teal">API Lots</span>
                    <span class="text-muted small">Raw Quarantine & Active</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Tabs & Export Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <ul class="nav nav-pills gap-2 flex-grow-1" role="tablist">
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3 py-2 fw-600 {{ $tab === 'finished_batches' ? 'active' : '' }}" href="{{ route('manufacturer.reports.inventory', ['tab' => 'finished_batches']) }}" style="{{ $tab === 'finished_batches' ? 'background: #0D9488;' : 'background: var(--smt-card-bg); color: var(--smt-text-dark); border: 1px solid var(--smt-card-border);' }}">
                    <i class="bi bi-boxes me-1"></i> Finished Batches ({{ $batches->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3 py-2 fw-600 {{ $tab === 'raw_materials' ? 'active' : '' }}" href="{{ route('manufacturer.reports.inventory', ['tab' => 'raw_materials']) }}" style="{{ $tab === 'raw_materials' ? 'background: #0D9488;' : 'background: var(--smt-card-bg); color: var(--smt-text-dark); border: 1px solid var(--smt-card-border);' }}">
                    <i class="bi bi-layers-half me-1"></i> Raw Materials ({{ $rawMaterials->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3 py-2 fw-600 {{ $tab === 'reservations' ? 'active' : '' }}" href="{{ route('manufacturer.reports.inventory', ['tab' => 'reservations']) }}" style="{{ $tab === 'reservations' ? 'background: #0D9488;' : 'background: var(--smt-card-bg); color: var(--smt-text-dark); border: 1px solid var(--smt-card-border);' }}">
                    <i class="bi bi-bookmark-check me-1"></i> Stock Reservations ({{ $reservations->count() }})
                </a>
            </li>
        </ul>
        <div class="dropdown">
            <button class="btn btn-sm btn-teal dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3 py-2" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download"></i> <span>Export Report CSV</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border) !important;">
                <li><a class="dropdown-item py-2" href="{{ route('manufacturer.reports.inventory.export', ['type' => 'batches']) }}" style="color: var(--smt-text-dark);"><i class="bi bi-boxes me-2 text-teal"></i> Finished Batches CSV</a></li>
                <li><a class="dropdown-item py-2" href="{{ route('manufacturer.reports.inventory.export', ['type' => 'raw_materials']) }}" style="color: var(--smt-text-dark);"><i class="bi bi-layers-half me-2 text-success"></i> Raw Materials CSV</a></li>
                <li><a class="dropdown-item py-2" href="{{ route('manufacturer.reports.inventory.export', ['type' => 'reservations']) }}" style="color: var(--smt-text-dark);"><i class="bi bi-bookmark-check me-2 text-warning"></i> Stock Reservations CSV</a></li>
            </ul>
        </div>
    </div>

    <!-- Tab 1: Finished Batches -->
    @if($tab === 'finished_batches')
        <div class="smt-card">
            <div class="smt-card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background: rgba(13, 148, 136, 0.1); color: #0D9488;">
                        <i class="bi bi-boxes"></i>
                    </span>
                    <span class="smt-card-title">Finished Pharmaceutical Batches Valuation</span>
                </div>
                <span class="smt-badge smt-badge-teal">{{ $batches->count() }} Batches</span>
            </div>
            <div class="table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Batch Number</th>
                            <th>Medicine & Category</th>
                            <th>Total Units</th>
                            <th>Reserved</th>
                            <th>Free Stock</th>
                            <th>Mfg Date</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($batches as $b)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold">
                                    <a href="{{ route('manufacturer.batches.show', $b->id) }}" class="text-decoration-none" style="color: #0D9488;">
                                        {{ $b->batch_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $b->product->product_name ?? 'Medicine' }}</div>
                                    <small class="text-muted">{{ $b->product->category ?? '' }} • {{ $b->product->dosage_form ?? '' }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($b->quantity) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-warning">{{ number_format($b->quantity_reserved ?? 0) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-teal">{{ number_format($b->free_quantity) }}</span>
                                </td>
                                <td>
                                    {{ $b->manufacturing_date ? $b->manufacturing_date->format('d M, Y') : 'N/A' }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $b->expiry_date ? $b->expiry_date->format('d M, Y') : 'N/A' }}</div>
                                </td>
                                <td>
                                    @if($b->status === 'active')
                                        <span class="smt-badge smt-badge-success">Active</span>
                                    @elseif($b->status === 'quarantined')
                                        <span class="smt-badge smt-badge-warning">Quarantined</span>
                                    @elseif($b->status === 'recalled')
                                        <span class="smt-badge smt-badge-danger">Recalled</span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">{{ ucfirst($b->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('manufacturer.batches.show', $b->id) }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-boxes fs-1 text-teal opacity-50 d-block mb-2"></i>
                                    <div>No finished product batches on record.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tab 2: Raw Materials -->
    @if($tab === 'raw_materials')
        <div class="smt-card">
            <div class="smt-card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background: rgba(13, 148, 136, 0.1); color: #0D9488;">
                        <i class="bi bi-layers-half"></i>
                    </span>
                    <span class="smt-card-title">Raw Materials & APIs Inventory</span>
                </div>
                <span class="smt-badge smt-badge-teal">{{ $rawMaterials->count() }} Lots</span>
            </div>
            <div class="table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Material Code</th>
                            <th>Material Name</th>
                            <th>Lot Number</th>
                            <th>Supplier</th>
                            <th>Available Qty</th>
                            <th>Reserved Qty</th>
                            <th>Unit</th>
                            <th>Expiry</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rawMaterials as $rm)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold">
                                    <a href="{{ route('manufacturer.rawmaterials.show', $rm->id) }}" class="text-decoration-none" style="color: #0D9488;">
                                        {{ $rm->material_code }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $rm->material_name }}</div>
                                    <small class="text-muted">{{ $rm->category }}</small>
                                </td>
                                <td>
                                    <span class="smt-badge smt-badge-neutral font-monospace">{{ $rm->lot_number }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $rm->supplier_name }}</div>
                                </td>
                                <td>
                                    <span class="fw-bold text-teal">{{ number_format($rm->quantity_available, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-warning">{{ number_format($rm->quantity_reserved ?? 0, 2) }}</span>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $rm->unit }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $rm->expiry_date ? $rm->expiry_date->format('d M, Y') : 'N/A' }}</div>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('manufacturer.rawmaterials.show', $rm->id) }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> View Lot
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-layers fs-1 text-teal opacity-50 d-block mb-2"></i>
                                    <div>No raw materials on record.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tab 3: Reservations -->
    @if($tab === 'reservations')
        <div class="smt-card">
            <div class="smt-card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background: rgba(152, 100, 0, 0.1); color: #986400;">
                        <i class="bi bi-bookmark-check"></i>
                    </span>
                    <span class="smt-card-title">Active Stock Reservations Ledger</span>
                </div>
                <span class="smt-badge smt-badge-warning">{{ $reservations->count() }} Records</span>
            </div>
            <div class="table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Reservation Code</th>
                            <th>Item Description</th>
                            <th>Type</th>
                            <th>Reserved Quantity</th>
                            <th>Purpose / Reference</th>
                            <th>Status</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $res)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold" style="color: #0D9488;">
                                    {{ $res->reservation_code }}
                                </td>
                                <td>
                                    @if($res->productBatch)
                                        <div class="fw-bold text-dark">{{ $res->productBatch->batch_number }} - {{ $res->productBatch->product->product_name ?? 'Medicine' }}</div>
                                    @elseif($res->rawMaterial)
                                        <div class="fw-bold text-dark">{{ $res->rawMaterial->material_code }} - {{ $res->rawMaterial->material_name }}</div>
                                    @else
                                        <div class="fw-bold text-dark">N/A</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="smt-badge smt-badge-neutral text-uppercase" style="font-size: 10px;">
                                        {{ str_replace('_', ' ', $res->item_type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-warning">{{ number_format($res->reserved_quantity) }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $res->purpose }}</div>
                                    <small class="text-muted font-monospace">{{ $res->reference_id }}</small>
                                </td>
                                <td>
                                    @if($res->status === 'active')
                                        <span class="smt-badge smt-badge-warning">Active Lock</span>
                                    @elseif($res->status === 'consumed')
                                        <span class="smt-badge smt-badge-success">Consumed</span>
                                    @elseif($res->status === 'released')
                                        <span class="smt-badge smt-badge-info">Released</span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">{{ ucfirst($res->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-muted small">{{ $res->created_at->format('d M, Y - h:i A') }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-bookmark-x fs-1 text-teal opacity-50 d-block mb-2"></i>
                                    <div>No stock reservations found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
