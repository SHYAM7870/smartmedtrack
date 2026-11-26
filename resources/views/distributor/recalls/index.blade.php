@extends('layouts.distributor')

@section('title', 'Recalls & Safety Mandates | SmartMedTrack')
@section('page-title', 'Recalls & Safety Mandates')
@section('page-subtitle', 'FDA/Regulatory Recall Orders, Quarantine Isolation & Reverse Logistics Tracking')

@section('content')
    <!-- HEADER ACTION BAR -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-shield-exclamation text-danger me-2"></i>Recalls &amp; Safety Mandates
            </h4>
            <p class="text-muted small mb-0">Monitor active manufacturer/regulatory recalls, quarantine warehouse inventory, and track reverse logistics.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('distributor.inventory.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold shadow-sm" style="font-size: 0.85rem;">
                <i class="bi bi-boxes me-1.5"></i> Full Warehouse Inventory
            </a>
            <a href="{{ route('distributor.returns.index') }}" class="btn btn-teal text-white rounded-3 fw-semibold shadow-sm" style="font-size: 0.85rem;">
                <i class="bi bi-arrow-return-left me-1.5"></i> Pharmacy Returns (RMA)
            </a>
        </div>
    </div>

    <!-- KPI SUMMARY ROW -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title text-danger">Active Recalls (System)</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-megaphone-fill"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ $metrics['active_recalls'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Directives</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">Active Safety Alerts</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title text-warning">Warehouse Stock Exposure</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-warning);">{{ $metrics['warehouse_affected_batches'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Batches</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">Warehouse Intersect</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title" style="color: var(--smt-teal);">Quarantined in Vault</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-lock-fill"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-teal);">{{ number_format($metrics['quarantined_units'] ?? 0) }} <span class="fs-6 fw-bold text-muted">Units</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold">Secure Holding Bay</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Downstream Returns Ingested</span>
                    <div class="kpi-icon-wrap icon-tile-navy"><i class="bi bi-truck-flatbed"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($metrics['returns_processed'] ?? 0) }} <span class="fs-6 fw-bold text-muted">Units</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-slate px-2.5 py-1 rounded-pill fw-bold">Reverse Transit Ingest</span>
                </div>
            </div>
        </div>
    </div>

    <!-- RECALLS TABLE CARD -->
    <div class="card border-0 mb-4">
        <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-shield-shaded text-danger me-1.5"></i> Active Manufacturer &amp; Regulatory Recalls aww
                </h6>
                <small class="text-muted" style="font-size: 11px;">Enforce immediate distribution cessation and inspect affected inventory holds</small>
            </div>
            <form method="GET" action="{{ route('distributor.recalls.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input   -group input-group-sm" style="max-width: 220px;">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search Recall #, Drug..." value="{{ request('search') }}">
                </div>
                <select name="recall_class" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
                    <option value="">All Severity Classes</option>
                    <option value="class_1" {{ request('recall_class') == 'class_1' ? 'selected' : '' }}>Class 1 (Critical Hazard)</option>
                    <option value="class_2" {{ request('recall_class') == 'class_2' ? 'selected' : '' }}>Class 2 (Temporary/Reversible)</option>
                    <option value="class_3" {{ request('recall_class') == 'class_3' ? 'selected' : '' }}>Class 3 (Minor Defect)</option>
                </select>
                <select name="status" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="initiated" {{ request('status') == 'initiated' ? 'selected' : '' }}>Initiated</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="quarantine_review" {{ request('status') == 'quarantine_review' ? 'selected' : '' }}>Quarantine Review</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @if(request('search') || request('recall_class') || request('status'))
                    <a href="{{ route('distributor.recalls.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Recall #</th>
                            <th>Medicine &amp; Batch</th>
                            <th>Origin Manufacturer</th>
                            <th>Class / Severity</th>
                            <th>Reason &amp; Subject</th>
                            <th>Your Warehouse Stock</th>
                            <th>Recall Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recalls as $recall)
                            @php
                                $batchNum = $recall->batch->batch_number ?? '';
                                $holding = $distributorInventories[$batchNum] ?? null;
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('distributor.recalls.show', $recall->id) }}" class="fw-bold font-monospace text-decoration-none text-danger">
                                        {{ $recall->recall_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $recall->product->name ?? $recall->product->product_name ?? 'Product' }}</div>
                                    <small class="text-muted">Batch: <span class="badge bg-secondary-subtle text-muted font-monospace">{{ $batchNum }}</span></small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $recall->manufacturer->name ?? 'Origin Manufacturer' }}</div>
                                    <small class="text-muted" style="font-size: 11px;">{{ $recall->initiated_at ? $recall->initiated_at->format('M d, Y') : $recall->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    @if($recall->recall_class === 'class_1')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-exclamation-octagon-fill me-1"></i> Class I (Critical)</span>
                                    @elseif($recall->recall_class === 'class_2')
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i> Class II (Moderate)</span>
                                    @else
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-info-circle-fill me-1"></i> Class III (Minor)</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark small fw-semibold">{{ ucwords(str_replace('_', ' ', $recall->recall_reason_category)) }}</div>
                                    <p class="text-muted small mb-0 text-truncate" style="max-width: 190px; font-size: 11px;">{{ $recall->title }}</p>
                                </td>
                                <td>
                                    @if($holding)
                                        @if($holding->status === 'recalled_quarantine')
                                            <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-lock-fill me-1"></i> Quarantined ({{ number_format($holding->current_stock) }} units)</span>
                                        @else
                                            <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-exclamation-circle-fill me-1"></i> {{ number_format($holding->current_stock) }} units in Stock (Action Req.)</span>
                                        @endif
                                    @else
                                        <span class="badge badge-soft-slate px-2.5 py-1 rounded-pill">0 Units in Stock</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate px-2.5 py-1 rounded-pill text-capitalize">{{ str_replace('_', ' ', $recall->status) }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('distributor.recalls.show', $recall->id) }}" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold">
                                        <i class="bi bi-shield-exclamation me-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-check fs-2 mb-2 text-success opacity-50 d-block"></i>
                                    <p class="mb-0 fw-semibold">No active recalls found matching criteria. Supply chain is operating safely.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($recalls->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $recalls->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
