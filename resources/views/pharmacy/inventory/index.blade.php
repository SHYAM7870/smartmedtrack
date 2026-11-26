@extends('layouts.pharmacy')

@section('title', 'Dispensary Inventory — SmartMedTrack')
@section('page-title', 'Dispensary Inventory & Stock Ledger')
@section('page-subtitle', 'Real-time medicine stock tracking, batch numbers, expiry dates, and shelf allocations')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Units in Stock</span>
                    <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalStockUnits) }}</h3>
                <small class="text-muted">On Dispensary Shelves</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Low Stock Items</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-warning">{{ number_format($lowStockCount) }}</h3>
                <small class="text-muted">Below Reorder Level</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Out of Stock</span>
                    <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                        <i class="bi bi-x-octagon"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-danger">{{ number_format($outOfStockCount) }}</h3>
                <small class="text-muted">Replenishment Needed</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Expiring &le; 90 Days</span>
                    <div class="kpi-icon-box" style="background: rgba(234, 88, 12, 0.1); color: #EA580C;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <h3 class="kpi-value" style="color: #EA580C;">{{ number_format($nearExpiryCount) }}</h3>
                <small class="text-muted">Shelf-Life Surveillance</small>
            </div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Medicine Stock Directory</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Catalog of all medicines, formulations, active batches, and storage bays.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-teal" data-bs-toggle="modal" data-bs-target="#addStockModal">
                        <i class="bi bi-plus-lg me-1"></i> Add Stock / Direct Intake
                    </button>
                    <a href="{{ route('pharmacy.reports.inventory.export') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-download me-1"></i> Export CSV
                    </a>
                </div>
            </div>

            <!-- SEARCH & FILTERS -->
            <form action="{{ route('pharmacy.inventory.index') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search medicine, batch #, or active ingredient..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active (In Stock)</option>
                        <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                        <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                        <option value="recalled" {{ request('status') === 'recalled' ? 'selected' : '' }}>Recalled</option>
                        <option value="quarantined" {{ request('status') === 'quarantined' ? 'selected' : '' }}>Quarantined</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-teal w-100">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'status', 'category']))
                        <a href="{{ route('pharmacy.inventory.index') }}" class="btn btn-outline-secondary px-2.5" title="Reset Filters">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Medicine / Formulation</th>
                            <th>Batch & Expiry</th>
                            <th>Current Stock</th>
                            <th>Unit Retail Price</th>
                            <th>Total Valuation</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th class="text-end">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inventories as $item)
                            @php
                                $val = ($item->current_stock ?? 0) * ($item->unit_price ?? 0);
                                $days = $item->days_to_expiry;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('pharmacy.inventory.show', $item->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                        {{ $item->item_name }}
                                    </a>
                                    <div class="text-muted" style="font-size: 11px;">
                                        {{ $item->dosage_form ?? 'Standard' }} &bull; {{ $item->category ?? 'General' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-mono fw-bold text-dark" style="font-size: 0.85rem;">{{ $item->batch_number }}</div>
                                    <small class="text-muted">
                                        Exp: {{ $item->expiry_date ? \Carbon\Carbon::parse($item->expiry_date)->format('M d, Y') : 'N/A' }}
                                        @if ($days !== null && $days <= 30 && $days >= 0)
                                            <span class="badge badge-soft-danger ms-1">{{ $days }}d left</span>
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <span class="fw-800 fs-6 {{ $item->current_stock <= $item->reorder_level ? 'text-warning' : 'text-dark' }}">
                                        {{ number_format($item->current_stock) }}
                                    </span>
                                    <small class="text-muted d-block" style="font-size: 11px;">Min: {{ $item->reorder_level }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">${{ number_format($item->unit_price, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-600 text-muted">${{ number_format($val, 2) }}</span>
                                </td>
                                <td>
                                    <small class="text-muted"><i class="bi bi-geo-alt me-0.5"></i> {{ $item->storage_location ?? 'Main Dispensary' }}</small>
                                </td>
                                <td>
                                    @if ($item->status === 'active')
                                        <span class="badge badge-soft-success">In Stock</span>
                                    @elseif ($item->status === 'low_stock')
                                        <span class="badge badge-soft-warning">Low Stock</span>
                                    @elseif ($item->status === 'out_of_stock')
                                        <span class="badge badge-soft-danger">Out of Stock</span>
                                    @elseif ($item->status === 'recalled')
                                        <span class="badge badge-soft-danger"><i class="bi bi-shield-x me-1"></i> Recalled</span>
                                    @elseif ($item->status === 'quarantined')
                                        <span class="badge badge-soft-warning"><i class="bi bi-slash-circle me-1"></i> Quarantined</span>
                                    @elseif ($item->status === 'expired')
                                        <span class="badge badge-soft-danger">Expired</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ ucfirst($item->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pharmacy.inventory.show', $item->id) }}" class="btn btn-sm btn-outline-teal py-1 px-2.5">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-boxes fs-1 d-block mb-2 opacity-50"></i>
                                    <h6 class="fw-bold">No Medicine Stock Records</h6>
                                    <p class="mb-3" style="font-size: 0.85rem;">Stock verified shipments from the Inbound Dock or add direct stock manually.</p>
                                    <button type="button" class="btn btn-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addStockModal">
                                        <i class="bi bi-plus-lg me-1"></i> Add Direct Stock
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($inventories->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $inventories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- ADD DIRECT STOCK MODAL -->
<div class="modal fade" id="addStockModal" tabindex="-1" aria-labelledby="addStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title fw-bold" id="addStockModalLabel">
                    <i class="bi bi-plus-circle me-1.5" style="color: var(--smt-teal);"></i> Add Direct Stock / Manual Intake
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pharmacy.inventory.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Medicine / Brand Name <span class="text-danger">*</span></label>
                            <input type="text" name="item_name" class="form-control" placeholder="e.g. Paracetamol 650mg Extra-Relief" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Batch Number <span class="text-danger">*</span></label>
                            <input type="text" name="batch_number" class="form-control" placeholder="e.g. BAT-2026-9901" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Dosage Form</label>
                            <input type="text" name="dosage_form" class="form-control" placeholder="e.g. Tablet, Capsule, Syrup" value="Tablet">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Category</label>
                            <input type="text" name="category" class="form-control" placeholder="e.g. Analgesics, Antibiotics" value="General">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Quantity (Units) <span class="text-danger">*</span></label>
                            <input type="number" name="current_stock" class="form-control" min="1" value="100" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Reorder Threshold</label>
                            <input type="number" name="reorder_level" class="form-control" min="1" value="20" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Unit Retail Price ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="unit_price" class="form-control" value="10.00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Storage Location / Bay</label>
                            <input type="text" name="storage_location" class="form-control" placeholder="e.g. Shelf A-01" value="Dispensary Shelf A-01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Manufacture Date</label>
                            <input type="date" name="manufacture_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Expiry Date <span class="text-danger">*</span></label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Source Distributor (Optional)</label>
                            <select name="distributor_id" class="form-select">
                                <option value="">Select Distributor (if known)</option>
                                @foreach ($distributors as $dist)
                                    <option value="{{ $dist->id }}">{{ $dist->name }} ({{ $dist->distributorProfile->company_name ?? 'Hub' }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal px-4">
                        <i class="bi bi-check-lg me-1"></i> Save to Inventory
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
