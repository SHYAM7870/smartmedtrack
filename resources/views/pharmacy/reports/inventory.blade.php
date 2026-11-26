@extends('layouts.pharmacy')

@section('title', 'Inventory Valuation Report — SmartMedTrack')
@section('page-title', 'Inventory Valuation & Audit Report')
@section('page-subtitle', 'Comprehensive stock valuation, batch audit trail, and category breakdown')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI SUMMARY STRIP -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Inventory Valuation</span>
                    <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-teal">${{ number_format($totalValuation, 2) }}</h3>
                <small class="text-muted">Total Capital Valuation</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total SKUs & Units</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalItems) }} <small class="fs-6 text-muted">SKUs</small></h3>
                <small class="text-muted">{{ number_format($totalUnits) }} Total Units on Shelf</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Active Healthy Stock</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-success">{{ number_format($activeItems) }}</h3>
                <small class="text-muted">Certified Compliant</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">At Risk (Low / Blocked)</span>
                    <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-danger">{{ number_format($lowStockItems + $outOfStockItems + $recalledOrQuarantined) }}</h3>
                <small class="text-muted">Needs Administrative Attention</small>
            </div>
        </div>
    </div>

    <!-- MAIN REPORT CARD -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Dispensary Stock Valuation Register</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Live itemized pricing, batch allocations, and financial valuations.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('pharmacy.reports.inventory.export') }}" class="btn btn-teal">
                        <i class="bi bi-download me-1"></i> Download CSV Spreadsheet
                    </a>
                </div>
            </div>

            <!-- FILTERS -->
            <form action="{{ route('pharmacy.reports.inventory') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search item or batch..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                        <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                        <option value="recalled" {{ request('status') === 'recalled' ? 'selected' : '' }}>Recalled</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-teal px-3">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('pharmacy.reports.inventory') }}" class="btn btn-outline-secondary px-3">
                            <i class="bi bi-x-circle me-1"></i> Reset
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
                            <th>Batch #</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Unit Price</th>
                            <th>Total Valuation</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inventories as $inv)
                            @php
                                $val = ($inv->current_stock ?? 0) * ($inv->unit_price ?? 0);
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $inv->item_name }}</div>
                                    <small class="text-muted">{{ $inv->dosage_form ?? 'Standard' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate fw-mono">{{ $inv->batch_number }}</span>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $inv->category ?? 'General' }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ number_format($inv->current_stock) }}</span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">${{ number_format($inv->unit_price, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-800 text-teal">${{ number_format($val, 2) }}</span>
                                </td>
                                <td>
                                    @if ($inv->status === 'active')
                                        <span class="badge badge-soft-success">Active</span>
                                    @elseif ($inv->status === 'low_stock')
                                        <span class="badge badge-soft-warning">Low Stock</span>
                                    @elseif ($inv->status === 'out_of_stock')
                                        <span class="badge badge-soft-danger">Out of Stock</span>
                                    @elseif ($inv->status === 'recalled')
                                        <span class="badge badge-soft-danger">Recalled</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ ucfirst($inv->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard-x fs-1 d-block mb-2 opacity-50"></i>
                                    No inventory records available to generate report.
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
@endsection
