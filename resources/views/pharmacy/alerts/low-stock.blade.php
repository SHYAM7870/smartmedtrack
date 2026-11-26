@extends('layouts.pharmacy')

@section('title', 'Low Stock Alerts — SmartMedTrack')
@section('page-title', 'Low Stock & Depletion Surveillance')
@section('page-subtitle', 'Monitor critical inventory levels, prevent stock-outs, and trigger reorders')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Out of Stock (0 Units)</span>
                    <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                        <i class="bi bi-x-octagon-fill"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-danger">{{ number_format($outOfStockCount) }}</h3>
                <small class="text-muted">Urgent Reorder Required</small>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Critical Low (&le; 50% Threshold)</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-exclamation-diamond-fill"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-warning">{{ number_format($criticalLowCount) }}</h3>
                <small class="text-muted">Imminent Stock-out Risk</small>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Warning (&le; Reorder Level)</span>
                    <div class="kpi-icon-box" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-info">{{ number_format($warningLowCount) }}</h3>
                <small class="text-muted">Approaching Minimum Buffer</small>
            </div>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Depleted Stock Registry</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Items listed below have breached clinical inventory safety buffers.</p>
                </div>
                <a href="{{ route('pharmacy.orders.create') }}" class="btn btn-teal">
                    <i class="bi bi-cart-plus me-1"></i> Create Restock Order
                </a>
            </div>

            <!-- SEARCH -->
            <form action="{{ route('pharmacy.alerts.low-stock') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search medicine, batch, or category..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-teal px-3 w-100">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                </div>
                @if (request('search'))
                    <div class="col-md-3">
                        <a href="{{ route('pharmacy.alerts.low-stock') }}" class="btn btn-outline-secondary px-3 w-100">
                            Reset
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Medicine / Formulation</th>
                            <th>Batch Reference</th>
                            <th>Current Stock</th>
                            <th>Reorder Level</th>
                            <th>Deficit</th>
                            <th>Stock Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockItems as $item)
                            @php
                                $deficit = max(0, $item->reorder_level - $item->current_stock);
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                    <small class="text-muted">{{ $item->dosage_form ?? 'Standard' }} &bull; {{ $item->category ?? 'General' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate fw-mono">{{ $item->batch_number }}</span>
                                </td>
                                <td>
                                    <span class="fw-800 fs-6 {{ $item->current_stock <= 0 ? 'text-danger' : 'text-warning' }}">
                                        {{ number_format($item->current_stock) }}
                                    </span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ number_format($item->reorder_level) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-soft-danger">-{{ $deficit }} units</span>
                                </td>
                                <td>
                                    @if ($item->current_stock <= 0)
                                        <span class="badge badge-soft-danger"><i class="bi bi-x-circle-fill me-1"></i> Out of Stock</span>
                                    @elseif ($item->current_stock <= ($item->reorder_level / 2))
                                        <span class="badge badge-soft-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Critical Low</span>
                                    @else
                                        <span class="badge badge-soft-warning"><i class="bi bi-exclamation-circle me-1"></i> Low Stock</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pharmacy.orders.create', ['medicine_name' => $item->item_name, 'distributor_id' => $item->distributor_id]) }}" class="btn btn-teal btn-sm py-1 px-2.5">
                                        <i class="bi bi-cart-plus me-1"></i> Reorder
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-circle fs-1 d-block mb-2 text-success opacity-75"></i>
                                    <h6 class="fw-bold">All Inventory Fully Stocked</h6>
                                    <p class="mb-0" style="font-size: 0.85rem;">No medicines currently breach minimum reorder levels.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($lowStockItems->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $lowStockItems->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
