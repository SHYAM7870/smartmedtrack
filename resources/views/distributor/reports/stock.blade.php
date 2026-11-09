@extends('layouts.distributor')

@section('title', 'Warehouse Stock & Inventory Report - Distributor Portal')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Header with Action -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i> Warehouse Stock & Valuation Report
            </h1>
            <p class="text-muted small mb-0">Detailed stock levels, total inventory valuation, storage locations, and recent audit movements.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('distributor.reports.stock.export', request()->all()) }}" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                <i class="fas fa-file-csv me-1"></i> Export Stock CSV
            </a>
            <a href="{{ route('distributor.reports.shipments') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
                <i class="fas fa-truck-moving me-1"></i> View Shipment Reports
            </a>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Total Stock Valuation</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="fas fa-sack-dollar"></i></div>
                </div>
                <div class="kpi-value text-teal">${{ number_format($stats['total_valuation'] ?? 0, 2) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-currency-dollar me-1"></i> Asset Valuation</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Total Units on Hand</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="fas fa-boxes-stacked"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($stats['total_units'] ?? 0) }} Units</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-box-seam me-1"></i> Vault Inventory</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-purple">
                <div class="kpi-header">
                    <span class="kpi-title">Total SKU Batches</span>
                    <div class="kpi-icon-wrap icon-tile-purple"><i class="fas fa-barcode"></i></div>
                </div>
                <div class="kpi-value" style="color: #8b5cf6;">{{ $stats['total_skus'] ?? 0 }} Batches</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-review"><i class="bi bi-tags me-1"></i> Active SKUs</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-red">
                <div class="kpi-header">
                    <span class="kpi-title">Quarantined Stock</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="fas fa-lock"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ number_format($stats['quarantined_units'] ?? 0) }} Units</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-suspended"><i class="bi bi-shield-x me-1"></i> Restricted Vault</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Table Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="fas fa-list-check text-primary"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Warehouse Inventory & Valuation Breakdown</h5>
                    <small class="text-muted">Itemized batch holdings, financial valuation, and stock health</small>
                </div>
            </div>
            <form method="GET" action="{{ route('distributor.reports.stock') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 220px;">
                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Search Item, Batch..." value="{{ request('search') }}">
                </div>
                <select name="category" class="form-select form-select-sm rounded-pill px-3" style="width: 150px;" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm rounded-pill px-3" style="width: 140px;" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="in_stock" {{ request('status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                    <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                    <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    <option value="recalled_quarantine" {{ request('status') == 'recalled_quarantine' ? 'selected' : '' }}>Quarantined</option>
                </select>
                @if(request('search') || request('category') || request('status'))
                    <a href="{{ route('distributor.reports.stock') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Medicine & Details</th>
                            <th>Batch & Expiry</th>
                            <th>Location</th>
                            <th>Stock Count</th>
                            <th>Unit Price</th>
                            <th>Total Value</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            @php
                                $val = $item->current_stock * ($item->unit_price ?? 0);
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                    <small class="text-muted">{{ $item->generic_name }} • <span class="badge bg-light text-dark border">{{ $item->category }}</span></small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-muted font-monospace">{{ $item->batch_number }}</span>
                                    <small class="text-muted d-block">Exp: {{ optional($item->expiry_date)->format('M d, Y') ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark"><i class="fas fa-location-dot text-teal me-1"></i> {{ $item->storage_location ?? 'Bay Not Set' }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold fs-6 text-dark">{{ number_format($item->current_stock) }}</span>
                                    <small class="text-muted">{{ $item->unit_of_measurement ?? 'units' }}</small>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold">${{ number_format($item->unit_price ?? 0, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success fs-6">${{ number_format($val, 2) }}</span>
                                </td>
                                <td class="pe-4">
                                    @if($item->status === 'in_stock')
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-check-circle me-1"></i> In Stock</span>
                                    @elseif($item->status === 'low_stock')
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-exclamation-triangle me-1"></i> Low Stock</span>
                                    @elseif($item->status === 'out_of_stock')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-times-circle me-1"></i> Out of Stock</span>
                                    @elseif($item->status === 'recalled_quarantine')
                                        <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-lock me-1"></i> Quarantined</span>
                                    @else
                                        <span class="badge bg-light text-dark">{{ $item->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-boxes fa-3x mb-3 text-secondary opacity-50"></i>
                                    <p class="mb-0 fw-medium text-dark">No warehouse stock items matching current filter criteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($items->hasPages())
            <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                {{ $items->links() }}
            </div>
        @endif
    </div>

    <!-- Recent Adjustments Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center gap-2">
            <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="fas fa-history text-primary"></i>
            </div>
            <h6 class="m-0 fw-bold text-dark">Recent Inventory Adjustments & Audit Movements</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Time</th>
                            <th>Item & Batch</th>
                            <th>Adjustment Type</th>
                            <th>Before</th>
                            <th>Change</th>
                            <th>After</th>
                            <th class="pe-4">Reason / Explanation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAdjustments as $adj)
                            <tr>
                                <td class="ps-4 small text-muted">{{ $adj->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $adj->inventory->item_name ?? 'Item' }}</div>
                                    <small class="badge bg-secondary-subtle text-muted font-monospace">{{ $adj->inventory->batch_number ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ ucwords(str_replace('_', ' ', $adj->adjustment_type)) }}</span>
                                </td>
                                <td>{{ number_format($adj->quantity_before) }}</td>
                                <td>
                                    @if($adj->quantity_change > 0)
                                        <span class="badge badge-soft-teal px-2 py-1 rounded-pill fw-bold">+{{ number_format($adj->quantity_change) }}</span>
                                    @elseif($adj->quantity_change < 0)
                                        <span class="badge badge-soft-danger px-2 py-1 rounded-pill fw-bold">{{ number_format($adj->quantity_change) }}</span>
                                    @else
                                        <span class="badge bg-secondary">0</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-dark">{{ number_format($adj->quantity_after) }}</td>
                                <td class="pe-4 small text-muted">{{ $adj->reason }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No recent inventory adjustments on file.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
