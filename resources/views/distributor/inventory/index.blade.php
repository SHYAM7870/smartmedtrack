@extends('layouts.distributor')

@section('title', 'Warehouse Inventory & Stock Management | SmartMedTrack')
@section('page-title', 'Warehouse Inventory & Stock Management')
@section('page-subtitle', 'Monitor Stock Levels, Reorder Thresholds, Manufacturer Origins & Perform Stock Adjustments')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- KPI METRICS ROW -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Stocked SKUs</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-capsule"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($metrics['total_items']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-box-seam me-1"></i> Active Catalog</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Total Units in Stock</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-boxes"></i></div>
                </div>
                <div class="kpi-value text-teal">{{ number_format($metrics['total_stock_units']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-check2-circle me-1"></i> Available Inventory</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-header">
                    <span class="kpi-title">Low Stock Alerts</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
                <div class="kpi-value text-warning">{{ number_format($metrics['low_stock_alerts']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-pending"><i class="bi bi-arrow-repeat me-1"></i> Below Reorder Point</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-red">
                <div class="kpi-header">
                    <span class="kpi-title">Near Expiry / Out</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-calendar-x"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ number_format($metrics['near_expiry_count'] + $metrics['out_of_stock']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-suspended"><i class="bi bi-shield-alert me-1"></i> Needs Action</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN INVENTORY CARD -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-boxes text-primary"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Distributor Warehouse Inventory Master</h5>
                    <small class="text-muted">Real-time inventory levels, manufacturer provenance, storage bays, and quantity adjustments</small>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- SEARCH -->
                <form method="GET" action="{{ route('distributor.inventory.index') }}" class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Search drug, batch..." value="{{ request('search') }}">
                    </div>

                    <select name="status" class="form-select form-select-sm rounded-pill px-3" style="width: 140px;" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="in_stock" {{ request('status') === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                        <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                        <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    </select>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('distributor.inventory.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Clear</a>
                    @endif
                </form>

                <!-- ADD STOCK ITEM BUTTON -->
                <button type="button" class="btn btn-sm btn-teal text-white rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addStockModal">
                    <i class="bi bi-plus-circle-fill me-1"></i> Add Stock Item
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Medicine Item & Specs</th>
                            <th>Batch Reference</th>
                            <th>Manufacturer & Origin</th>
                            <th>Storage Location</th>
                            <th>Current Stock</th>
                            <th>Reorder Threshold</th>
                            <th>Unit Price</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Stock Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inventories as $inv)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $inv->item_name }}</div>
                                    <small class="text-muted" style="font-size: 11px;">
                                        {{ $inv->dosage_form }} • {{ $inv->strength ?? 'Std' }} • {{ $inv->category }}
                                    </small>
                                </td>

                                <td>
                                    <span class="badge bg-secondary-subtle text-muted font-monospace">{{ $inv->batch_number }}</span>
                                    @if ($inv->expiry_date)
                                        <div class="small text-muted mt-0.5" style="font-size: 10px;">
                                            Exp: {{ $inv->expiry_date->format('M Y') }}
                                        </div>
                                    @endif
                                </td>

                                <!-- MANUFACTURER & ORIGIN -->
                                <td>
                                    @if ($inv->manufacturer_source_type === 'other')
                                        <div class="d-flex align-items-center gap-1.5 mb-0.5">
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 10px;">
                                                <i class="bi bi-building-exclamation me-1"></i> External Supplier
                                            </span>
                                        </div>
                                        <div class="fw-bold text-dark small">{{ $inv->custom_manufacturer_name ?? 'External Manufacturer' }}</div>
                                        @if ($inv->custom_manufacturer_details)
                                            <small class="text-muted d-block text-truncate" style="max-width: 180px; font-size: 10.5px;" title="{{ $inv->custom_manufacturer_details }}">
                                                {{ $inv->custom_manufacturer_details }}
                                            </small>
                                        @endif
                                        @if ($inv->invoice_file)
                                            <a href="{{ asset('storage/' . $inv->invoice_file) }}" target="_blank" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none mt-1 d-inline-flex align-items-center gap-1" style="font-size: 10px;">
                                                <i class="bi bi-file-earmark-pdf"></i> View Invoice
                                            </a>
                                        @endif
                                    @else
                                        <div class="d-flex align-items-center gap-1.5 mb-0.5">
                                            <span class="badge bg-teal-subtle text-teal border border-teal-subtle rounded-pill px-2 py-0.5" style="font-size: 10px;">
                                                <i class="bi bi-shield-check me-1"></i> Registered Manufacturer
                                            </span>
                                        </div>
                                        <div class="fw-bold text-dark small">{{ $inv->source_display_name }}</div>
                                        @if ($inv->manufacturer && $inv->manufacturer->manufacturerProfile && $inv->manufacturer->manufacturerProfile->license_number)
                                            <small class="text-muted d-block font-monospace" style="font-size: 10px;">Lic: {{ $inv->manufacturer->manufacturerProfile->license_number }}</small>
                                        @elseif ($inv->manufacturer && $inv->manufacturer->email)
                                            <small class="text-muted d-block" style="font-size: 10px;">{{ $inv->manufacturer->email }}</small>
                                        @endif
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark small"><i class="bi bi-geo-alt text-teal me-1"></i>{{ $inv->storage_location }}</div>
                                </td>

                                <td>
                                    <span class="fw-bold fs-6 {{ $inv->current_stock <= 0 ? 'text-danger' : ($inv->current_stock <= $inv->reorder_level ? 'text-warning' : 'text-teal') }}">
                                        {{ number_format($inv->current_stock) }}
                                    </span>
                                    <small class="text-muted">{{ $inv->unit_of_measurement }}</small>
                                </td>

                                <td>
                                    <span class="text-muted fw-semibold small">{{ number_format($inv->reorder_level) }} {{ $inv->unit_of_measurement }}</span>
                                </td>

                                <td>
                                    <span class="fw-bold text-dark">${{ number_format($inv->unit_price, 2) }}</span>
                                </td>

                                <td>
                                    @if ($inv->current_stock <= 0)
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">Out of Stock</span>
                                    @elseif ($inv->current_stock <= $inv->reorder_level)
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">Low Stock Alert</span>
                                    @else
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold">Optimal Stock</span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <!-- Origin & Supplier Details Modal Button -->
                                        <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#originModal{{ $inv->id }}" title="View Manufacturer Origin & Source Details">
                                            <i class="bi bi-info-circle"></i>
                                        </button>

                                        <!-- Update Stock Modal Button -->
                                        <button type="button" class="btn btn-sm btn-outline-teal rounded-pill px-2.5 fw-medium" data-bs-toggle="modal" data-bs-target="#updateStockModal{{ $inv->id }}" title="Adjust or Add Stock">
                                            <i class="bi bi-sliders me-1"></i>
                                        </button>

                                        <!-- Adjustment History Button -->
                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2" data-bs-toggle="modal" data-bs-target="#historyModal{{ $inv->id }}" title="View Stock History">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                    </div>

                                    <!-- MODAL: ORIGIN & MANUFACTURER DETAILS -->
                                    <div class="modal fade" id="originModal{{ $inv->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <div class="modal-header border-bottom pb-3 pt-3 px-4">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="rounded-3 bg-teal-subtle text-teal p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                            <i class="bi bi-building fs-5"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="modal-title fw-bold text-dark mb-0">Manufacturer Provenance & Origin</h6>
                                                            <small class="text-muted">{{ $inv->item_name }} (Batch: {{ $inv->batch_number }})</small>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4 text-start">
                                                    <div class="p-3 bg-light rounded-3 mb-3 border">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <span class="text-muted small">Provenance Channel:</span>
                                                            @if ($inv->manufacturer_source_type === 'other')
                                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 small">
                                                                    <i class="bi bi-building-exclamation me-1"></i> Other / External Supplier
                                                                </span>
                                                            @else
                                                                <span class="badge bg-teal-subtle text-teal border border-teal-subtle rounded-pill px-2.5 py-1 small">
                                                                    <i class="bi bi-shield-check me-1"></i> Registered Licensed Manufacturer
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <span class="text-muted small">Manufacturer Name:</span>
                                                            <span class="fw-bold text-dark">{{ $inv->source_display_name }}</span>
                                                        </div>
                                                        @if ($inv->manufacturer && $inv->manufacturer->manufacturerProfile && $inv->manufacturer->manufacturerProfile->license_number)
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <span class="text-muted small">Regulatory License:</span>
                                                                <span class="font-monospace fw-semibold">{{ $inv->manufacturer->manufacturerProfile->license_number }}</span>
                                                            </div>
                                                        @endif
                                                        @if ($inv->manufacturer && $inv->manufacturer->email)
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <span class="text-muted small">Official Email:</span>
                                                                <span>{{ $inv->manufacturer->email }}</span>
                                                            </div>
                                                        @endif
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="text-muted small">Registered At:</span>
                                                            <span class="text-muted small">{{ $inv->created_at ? $inv->created_at->format('M d, Y H:i') : 'N/A' }}</span>
                                                        </div>
                                                    </div>

                                                    @if ($inv->custom_manufacturer_details)
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold small text-dark mb-1">Supplier Origin & Facility Details</label>
                                                            <div class="p-2.5 bg-white border rounded-3 small text-dark">
                                                                {{ $inv->custom_manufacturer_details }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ($inv->invoice_file)
                                                        <div class="p-3 rounded-3 border bg-primary-subtle border-primary-subtle mb-3">
                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <i class="bi bi-file-earmark-pdf fs-3 text-primary"></i>
                                                                    <div>
                                                                        <div class="fw-bold small text-primary">Commercial Invoice / Delivery Bill Attached</div>
                                                                        <small class="text-muted" style="font-size: 10.5px;">Document verified and stored securely</small>
                                                                    </div>
                                                                </div>
                                                                <a href="{{ asset('storage/' . $inv->invoice_file) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                                                    <i class="bi bi-box-arrow-up-right me-1"></i> View Invoice
                                                                </a>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="row g-2 small text-muted pt-2 border-top">
                                                        <div class="col-6">
                                                            <span>Storage Bay: </span><strong class="text-dark">{{ $inv->storage_location }}</strong>
                                                        </div>
                                                        <div class="col-6">
                                                            <span>Unit Price: </span><strong class="text-dark">${{ number_format($inv->unit_price, 2) }}</strong>
                                                        </div>
                                                        <div class="col-6">
                                                            <span>Current Units: </span><strong class="text-dark">{{ number_format($inv->current_stock) }} {{ $inv->unit_of_measurement }}</strong>
                                                        </div>
                                                        <div class="col-6">
                                                            <span>Expiry Date: </span><strong class="text-dark">{{ $inv->expiry_date ? $inv->expiry_date->format('M d, Y') : 'N/A' }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-0 pb-3 px-4 bg-light rounded-bottom-4">
                                                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL: UPDATE STOCK QUANTITY -->
                                    <div class="modal fade" id="updateStockModal{{ $inv->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <form method="POST" action="{{ route('distributor.inventory.update-stock', $inv->id) }}">
                                                    @csrf
                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-sliders text-teal me-2"></i>Update Stock: {{ $inv->item_name }}</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                                            <div class="d-flex justify-content-between small mb-1">
                                                                <span class="text-muted">Current Stock:</span>
                                                                <span class="fw-bold text-teal fs-6">{{ number_format($inv->current_stock) }} {{ $inv->unit_of_measurement }}</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between small">
                                                                <span class="text-muted">Batch Reference:</span>
                                                                <span class="fw-bold font-monospace">{{ $inv->batch_number }}</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between small mt-1">
                                                                <span class="text-muted">Origin Source:</span>
                                                                <span class="fw-bold text-dark">{{ $inv->source_display_name }}</span>
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Adjustment Type <span class="text-danger">*</span></label>
                                                            <select name="adjustment_type" class="form-select rounded-3" required>
                                                                <option value="add_stock">Add Received / Restocked Units (+)</option>
                                                                <option value="deduct_stock">Deduct Dispensed / Dispatched Units (-)</option>
                                                                <option value="manual_set">Manual Override / Physical Audit Reconciliation (=)</option>
                                                                <option value="reorder_level_update">Update Reorder Threshold / Safety Level</option>
                                                                <option value="location_update">Relocate Warehouse Storage Location</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Quantity (Units / Boxes)</label>
                                                            <input type="number" name="adjustment_quantity" class="form-control rounded-3" placeholder="Enter units to add or deduct" value="100" min="0">
                                                        </div>

                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold small text-dark">Reorder Level Threshold</label>
                                                                <input type="number" name="reorder_level" class="form-control rounded-3" value="{{ $inv->reorder_level }}" min="0">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold small text-dark">Storage Bay Location</label>
                                                                <input type="text" name="storage_location" class="form-control rounded-3" value="{{ $inv->storage_location }}">
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Reason / Reference Audit Note <span class="text-danger">*</span></label>
                                                            <input type="text" name="reason" class="form-control rounded-3" placeholder="e.g. Inbound shipment verified intake, physical cycle count" value="Stock adjustment & intake" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                                                            <i class="bi bi-check2-circle me-1"></i> Apply Stock Update
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL: ADJUSTMENT AUDIT HISTORY -->
                                    <div class="modal fade" id="historyModal{{ $inv->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                    <h6 class="modal-title fw-bold text-dark"><i class="bi bi-clock-history text-primary me-2"></i>Stock Adjustment Audit Trail: {{ $inv->item_name }}</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4 text-start">
                                                    @if ($inv->adjustments->isNotEmpty())
                                                        <ul class="list-group list-group-flush small">
                                                            @foreach ($inv->adjustments as $adj)
                                                                <li class="list-group-item px-0 py-2 border-bottom">
                                                                    <div class="d-flex justify-content-between">
                                                                        <span class="fw-bold text-capitalize text-dark">{{ str_replace('_', ' ', $adj->adjustment_type) }}</span>
                                                                        <span class="font-monospace fw-bold {{ $adj->quantity_change >= 0 ? 'text-success' : 'text-danger' }}">
                                                                            {{ $adj->quantity_change > 0 ? '+' : '' }}{{ $adj->quantity_change }} units
                                                                        </span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                                                                        <span>Before: {{ $adj->quantity_before }} -> After: {{ $adj->quantity_after }}</span>
                                                                        <span>{{ $adj->created_at ? $adj->created_at->format('M d, Y H:i') : '' }}</span>
                                                                    </div>
                                                                    <div class="text-muted fst-italic mt-1" style="font-size: 11px;">"{{ $adj->reason }}"</div>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <div class="text-center py-4 text-muted">No stock adjustments logged yet.</div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-boxes fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                    <div class="fw-semibold text-dark">No Warehouse Inventory Records Found</div>
                                    <small class="text-muted">Click "Add Stock Item" above to register existing or inbound pharmaceutical stock.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($inventories->hasPages())
                <div class="p-3 border-top d-flex justify-content-end bg-light">
                    {{ $inventories->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL: ADD NEW STOCK ITEM WITH MANUFACTURER SOURCE OPTIONS -->
    <div class="modal fade" id="addStockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                <form method="POST" action="{{ route('distributor.inventory.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold text-dark"><i class="bi bi-plus-circle text-teal me-2"></i>Register New Stock Item into Warehouse</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <!-- 2 OPTIONS: MANUFACTURER PROVENANCE SOURCE -->
                        <div class="p-3 rounded-3 mb-3 border bg-light">
                            <label class="form-label fw-bold small text-dark d-block mb-2">
                                <i class="bi bi-building me-1 text-teal"></i> Manufacturer Origin / Supplier Source <span class="text-danger">*</span>
                            </label>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <div class="p-2.5 rounded-3 border bg-white h-100 d-flex align-items-start gap-2 cursor-pointer" onclick="document.getElementById('sourceTypeExisting').checked = true; toggleManufacturerSource();">
                                        <input class="form-check-input mt-1 flex-shrink-0" type="radio" name="manufacturer_source_type" id="sourceTypeExisting" value="existing" checked onchange="toggleManufacturerSource()">
                                        <label class="form-check-label fw-semibold text-dark small" for="sourceTypeExisting">
                                            <span class="d-block fw-bold text-teal"><i class="bi bi-check-circle-fill me-1"></i> Existing Registered Manufacturer</span>
                                            <span class="text-muted d-block" style="font-size: 11px;">Select from verified national licensed drug manufacturers</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2.5 rounded-3 border bg-white h-100 d-flex align-items-start gap-2 cursor-pointer" onclick="document.getElementById('sourceTypeOther').checked = true; toggleManufacturerSource();">
                                        <input class="form-check-input mt-1 flex-shrink-0" type="radio" name="manufacturer_source_type" id="sourceTypeOther" value="other" onchange="toggleManufacturerSource()">
                                        <label class="form-check-label fw-semibold text-dark small" for="sourceTypeOther">
                                            <span class="d-block fw-bold text-primary"><i class="bi bi-building-add me-1"></i> Other / External Manufacturer</span>
                                            <span class="text-muted d-block" style="font-size: 11px;">Specify external supplier name, details &amp; upload invoice</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- OPTION 1: EXISTING MANUFACTURER DROPDOWN -->
                            <div id="existingManufacturerSection" class="mt-3">
                                <label class="form-label fw-semibold small text-dark">
                                    Choose Registered Manufacturer <span class="text-danger">*</span>
                                </label>
                                <select name="manufacturer_id" id="manufacturerSelect" class="form-select rounded-3">
                                    <option value="">-- Select Origin Manufacturer --</option>
                                    @foreach ($manufacturers as $mfg)
                                        @php
                                            $mfgTitle = $mfg->manufacturerProfile->company_name ?? $mfg->organization_name ?? $mfg->name;
                                            $mfgLic = $mfg->manufacturerProfile->license_number ?? '';
                                        @endphp
                                        <option value="{{ $mfg->id }}">
                                            {{ $mfgTitle }} {{ $mfgLic ? '(' . $mfgLic . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted" style="font-size: 11px;">Select the verified pharmaceutical manufacturer supplying this batch.</small>
                            </div>

                            <!-- OPTION 2: OTHER / EXTERNAL MANUFACTURER INPUTS (3 INPUTS: NAME, DETAILS, INVOICE FILE) -->
                            <div id="otherManufacturerSection" class="mt-3 d-none">
                                <div class="alert alert-warning border-0 p-2.5 mb-2.5 rounded-3 small text-warning-emphasis bg-warning-subtle d-flex align-items-center gap-2">
                                    <i class="bi bi-info-circle-fill fs-5"></i>
                                    <div>Provide the external supplier credentials and attach the commercial invoice or bill of supply.</div>
                                </div>
                                <div class="row g-2.5">
                                    <!-- 1. Manufacturer Name -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-dark">
                                            Manufacturer / Supplier Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="custom_manufacturer_name" id="customManufacturerName" class="form-control rounded-3" placeholder="e.g. Pfizer Global Labs, Cipla Pharma">
                                    </div>

                                    <!-- 3. Invoice Upload -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-dark">
                                            Invoice Document / Bill <span class="text-primary">(File Upload)</span>
                                        </label>
                                        <input type="file" name="invoice_file" id="invoiceFileInput" class="form-control rounded-3" accept=".pdf,.png,.jpg,.jpeg">
                                        <small class="text-muted" style="font-size: 10px;">PDF, PNG, JPG invoice or packing bill (Max 10MB)</small>
                                    </div>

                                    <!-- 2. Manufacturer Details -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-dark">
                                            Manufacturer Details, Origin Facility &amp; Notes
                                        </label>
                                        <textarea name="custom_manufacturer_details" id="customManufacturerDetails" rows="2" class="form-control rounded-3" placeholder="e.g. Facility Address: Plot 12 Biotech Park, License: EX-MFG-9982, Contact: supply@externalpharma.com, Batch Cert #104"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PRODUCT SPECIFICATIONS -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Medicine / Brand Name <span class="text-danger">*</span></label>
                                <input type="text" name="item_name" class="form-control rounded-3" placeholder="e.g. Paracetamol 650mg Extra" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Generic Molecule Name</label>
                                <input type="text" name="generic_name" class="form-control rounded-3" placeholder="e.g. Acetaminophen">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-select rounded-3" required>
                                    <option value="Antibiotics">Antibiotics</option>
                                    <option value="Analgesics & Pain">Analgesics &amp; Pain</option>
                                    <option value="Cardiovascular">Cardiovascular</option>
                                    <option value="Antipyretics">Antipyretics</option>
                                    <option value="Respiratory">Respiratory</option>
                                    <option value="Vaccines & Biologics">Vaccines &amp; Biologics</option>
                                    <option value="General" selected>General Healthcare</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Dosage Form <span class="text-danger">*</span></label>
                                <select name="dosage_form" class="form-select rounded-3" required>
                                    <option value="Tablet" selected>Tablet</option>
                                    <option value="Capsule">Capsule</option>
                                    <option value="Syrup">Syrup</option>
                                    <option value="Injection">Injection</option>
                                    <option value="Vial">Vial</option>
                                    <option value="Ointment">Ointment</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Strength</label>
                                <input type="text" name="strength" class="form-control rounded-3" placeholder="e.g. 500mg, 10ml">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Batch Identifier Number <span class="text-danger">*</span></label>
                                <input type="text" name="batch_number" class="form-control rounded-3 font-monospace" placeholder="e.g. BATCH-2026-X1" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Initial Quantity Stocked <span class="text-danger">*</span></label>
                                <input type="number" name="current_stock" class="form-control rounded-3" placeholder="e.g. 500" value="500" min="0" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Reorder Alert Threshold <span class="text-danger">*</span></label>
                                <input type="number" name="reorder_level" class="form-control rounded-3" placeholder="e.g. 50" value="50" min="0" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Storage Bay Location <span class="text-danger">*</span></label>
                                <input type="text" name="storage_location" class="form-control rounded-3" placeholder="e.g. Bay 3 / Shelf A" value="Main Logistics Bay 1" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Expiry Date</label>
                                <input type="date" name="expiry_date" class="form-control rounded-3" value="{{ date('Y-m-d', strtotime('+2 years')) }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Unit Price ($) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="unit_price" class="form-control rounded-3" placeholder="e.g. 14.50" value="12.00" min="0" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Unit of Measurement <span class="text-danger">*</span></label>
                                <input type="text" name="unit_of_measurement" class="form-control rounded-3" placeholder="e.g. Boxes, Bottles, Cartons" value="Boxes" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Storage Notes</label>
                                <input type="text" name="notes" class="form-control rounded-3" placeholder="e.g. Keep stored in dry humidity control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Register Stock
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleManufacturerSource() {
        const isExisting = document.getElementById('sourceTypeExisting').checked;
        const existingSection = document.getElementById('existingManufacturerSection');
        const otherSection = document.getElementById('otherManufacturerSection');
        const mfgSelect = document.getElementById('manufacturerSelect');
        const customName = document.getElementById('customManufacturerName');

        if (isExisting) {
            existingSection.classList.remove('d-none');
            otherSection.classList.add('d-none');
            if (customName) {
                customName.removeAttribute('required');
            }
        } else {
            existingSection.classList.add('d-none');
            otherSection.classList.remove('d-none');
            if (customName) {
                customName.setAttribute('required', 'required');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleManufacturerSource();
    });
</script>
@endpush
@endsection
