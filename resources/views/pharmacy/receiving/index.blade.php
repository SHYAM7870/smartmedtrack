@extends('layouts.pharmacy')

@section('title', 'Inbound Receiving — SmartMedTrack')
@section('page-title', 'Inbound Consignments & Receiving Dock')
@section('page-subtitle', 'Verify quantities, inspect seals, and accept shipments into dispensary inventory')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Inbound</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-box-arrow-in-down"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalIncoming) }}</h3>
                <small class="text-muted">Total Consignments</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Ready for QA Inspection</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-warning">{{ number_format($readyToInspect) }}</h3>
                <small class="text-muted">At Pharmacy Receiving Dock</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Accepted & Stocked</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-success">{{ number_format($receivedCount) }}</h3>
                <small class="text-muted">Added to Stock Catalog</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Discrepancy / Issues</span>
                    <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                        <i class="bi bi-exclamation-octagon"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-danger">{{ number_format($issuesReported) }}</h3>
                <small class="text-muted">Under Investigation</small>
            </div>
        </div>
    </div>

    <!-- MAIN TABLE -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Inbound Receiving Ledger</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Inspect physical seals, check carton quantities, and stock verified batches.</p>
                </div>
            </div>

            <!-- FILTERS -->
            <form action="{{ route('pharmacy.receiving.index') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search tracking #, batch #, or origin..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>At Dock (Ready to Inspect)</option>
                        <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                        <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted / Received</option>
                        <option value="issue_reported" {{ request('status') === 'issue_reported' ? 'selected' : '' }}>Issue Reported</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-teal px-3">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('pharmacy.receiving.index') }}" class="btn btn-outline-secondary px-3">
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
                            <th>Tracking & Manifest</th>
                            <th>Origin Distributor</th>
                            <th>Batch Reference</th>
                            <th>Quantity</th>
                            <th>Shipping Status</th>
                            <th>QA Receiving Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($incomingShipments as $shipment)
                            <tr>
                                <td>
                                    <a href="{{ route('pharmacy.receiving.show', $shipment->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                        {{ $shipment->tracking_number }}
                                    </a>
                                    <div class="text-muted" style="font-size: 11px;">
                                        Dispatched: {{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, Y') : $shipment->created_at->format('M d, Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $shipment->distributor->name ?? 'Distributor Center' }}</div>
                                    <small class="text-muted">{{ $shipment->origin ?? 'Warehouse Hub' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate fw-mono">{{ $shipment->batch_number }}</span>
                                </td>
                                <td>
                                    <span class="fw-800 fs-6">{{ number_format($shipment->quantity) }}</span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    @if ($shipment->status === 'delivered')
                                        <span class="badge badge-soft-warning"><i class="bi bi-geo-alt-fill me-1"></i> At Pharmacy Dock</span>
                                    @elseif ($shipment->status === 'in_transit')
                                        <span class="badge badge-soft-blue"><i class="bi bi-truck me-1"></i> In Transit</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ ucfirst($shipment->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($shipment->status === 'accepted' || $shipment->pharmacy_received_at)
                                        <span class="badge badge-soft-success"><i class="bi bi-check2-all me-1"></i> Stocked</span>
                                    @elseif ($shipment->status === 'issue_reported')
                                        <span class="badge badge-soft-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Discrepancy</span>
                                    @else
                                        <span class="badge badge-soft-warning"><i class="bi bi-clock me-1"></i> Pending QA Check</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pharmacy.receiving.show', $shipment->id) }}" class="btn btn-sm btn-teal py-1 px-2.5">
                                        Inspect & Receive
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
                                        <h6 class="fw-bold">No Inbound Shipments Found</h6>
                                        <p class="mb-0" style="font-size: 0.85rem;">There are no consignments currently listed under this criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($incomingShipments->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $incomingShipments->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
