@extends('layouts.manufacturer')

@section('title', 'Product Recalls & Returns | SmartMedTrack')
@section('page-title', 'Product Recalls & Reverse Logistics')
@section('page-subtitle', 'Emergency Batch Quarantine, Supply Chain Recall Manifests & Stock Recovery Tracking')

@section('content')
    <!-- Metrics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Total Recalls</span>
                    <span class="smt-kpi-icon danger"><i class="bi bi-arrow-repeat"></i></span>
                </div>
                <div class="smt-kpi-value text-danger">{{ number_format($stats['total']) }}</div>
                <div class="smt-kpi-foot">Historical Regulatory Incidents</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Active Recalls</span>
                    <span class="smt-kpi-icon warning"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="smt-kpi-value text-warning">{{ number_format($stats['active_recalls']) }}</div>
                <div class="smt-kpi-foot">Under Active Recovery</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Stock Recovered</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-box-arrow-in-down-left"></i></span>
                </div>
                <div class="smt-kpi-value" style="color: var(--smt-primary-teal);">{{ number_format($stats['total_returned_units']) }}</div>
                <div class="smt-kpi-foot">Units in Secure Quarantine</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Completed & Closed</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-check2-all"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ number_format($stats['completed']) }}</div>
                <div class="smt-kpi-foot">Final Reconciled Disposition</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.recalls.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search recall #, medicine, batch..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="recall_class" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All FDA Recall Classes</option>
                        <option value="class_1" {{ request('recall_class') === 'class_1' ? 'selected' : '' }}>Class I (Critical / Life Threatening)</option>
                        <option value="class_2" {{ request('recall_class') === 'class_2' ? 'selected' : '' }}>Class II (Temporary Health Risk)</option>
                        <option value="class_3" {{ request('recall_class') === 'class_3' ? 'selected' : '' }}>Class III (Minor Defect / Labeling)</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Recall Statuses</option>
                        <option value="initiated" {{ request('status') === 'initiated' ? 'selected' : '' }}>Initiated (Broadcasted)</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress (Recovering)</option>
                        <option value="quarantine_review" {{ request('status') === 'quarantine_review' ? 'selected' : '' }}>Quarantine Inspection</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed & Reconciled</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2 justify-content-end">
                    @if(request()->hasAny(['search', 'recall_class', 'status']))
                        <a href="{{ route('manufacturer.recalls.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                    <a href="{{ route('manufacturer.recalls.create') }}" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                        <i class="bi bi-exclamation-octagon"></i> <span>Initiate Recall</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Recalls Table Card -->
    <div class="smt-card">
        <div class="smt-card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-exclamation fs-5 text-danger"></i>
                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Product Batch Recalls Registry</h6>
            </div>
            <span class="smt-badge smt-badge-danger">{{ $recalls->total() }} Recalls</span>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Recall ID</th>
                            <th class="py-3">Product & Batch</th>
                            <th class="py-3">Class & Risk</th>
                            <th class="py-3">Affected Units</th>
                            <th class="py-3">Stock Recovered</th>
                            <th class="py-3">Recovery Rate</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Initiated</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recalls as $recall)
                            @php
                                $recRate = $recall->recovery_percentage;
                            @endphp
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.recalls.show', $recall->id) }}" class="fw-bold text-danger text-decoration-none d-flex align-items-center gap-1 font-monospace">
                                        <i class="bi bi-exclamation-octagon"></i> {{ $recall->recall_number }}
                                    </a>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold" style="color: var(--smt-text-dark);">{{ $recall->product->product_name ?? 'Medicine' }}</div>
                                    @if($recall->batch)
                                        <span class="smt-badge smt-badge-neutral font-monospace" style="font-size: 10px;">
                                            Batch: {{ $recall->batch->batch_number }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($recall->recall_class === 'class_1')
                                        <span class="smt-badge smt-badge-danger">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Class I (Critical)
                                        </span>
                                    @elseif($recall->recall_class === 'class_2')
                                        <span class="smt-badge smt-badge-warning">
                                            Class II (Moderate)
                                        </span>
                                    @else
                                        <span class="smt-badge smt-badge-info">
                                            Class III (Minor)
                                        </span>
                                    @endif
                                    <div class="small mt-1" style="font-size: 11px; color: var(--smt-text-muted);">{{ ucwords(str_replace('_', ' ', $recall->recall_reason_category)) }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-text-dark);">{{ number_format($recall->affected_quantity) }}</span> <small style="color: var(--smt-text-muted);">units</small>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-primary-teal);">{{ number_format($recall->returned_quantity) }}</span> <small style="color: var(--smt-text-muted);">units</small>
                                    <div style="font-size: 10px; color: var(--smt-text-muted);">{{ $recall->returns->count() }} return lot(s)</div>
                                </td>
                                <td class="py-3" style="max-width: 140px;">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="small fw-bold {{ $recRate >= 80 ? 'text-success' : 'text-primary' }}">{{ $recRate }}%</span>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 6px; background: rgba(148, 163, 184, 0.2);">
                                        <div class="progress-bar rounded-pill {{ $recRate >= 80 ? 'bg-success' : ($recRate >= 40 ? 'bg-teal' : 'bg-warning') }}" role="progressbar" style="width: {{ min(100, $recRate) }}%"></div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    @if($recall->status === 'initiated')
                                        <span class="smt-badge smt-badge-danger">
                                            <i class="bi bi-broadcast me-1"></i> Initiated
                                        </span>
                                    @elseif($recall->status === 'in_progress')
                                        <span class="smt-badge smt-badge-warning">
                                            <i class="bi bi-arrow-repeat me-1"></i> In Progress
                                        </span>
                                    @elseif($recall->status === 'quarantine_review')
                                        <span class="smt-badge smt-badge-neutral">
                                            <i class="bi bi-shield-lock me-1"></i> Quarantine Review
                                        </span>
                                    @elseif($recall->status === 'completed' || $recall->status === 'closed')
                                        <span class="smt-badge smt-badge-success">
                                            <i class="bi bi-check-all me-1"></i> Completed
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div style="color: var(--smt-text-dark);">{{ $recall->initiated_at ? $recall->initiated_at->format('d M, Y') : 'N/A' }}</div>
                                    <small style="color: var(--smt-text-muted);">{{ $recall->initiated_at ? $recall->initiated_at->format('h:i A') : '' }}</small>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <a href="{{ route('manufacturer.recalls.show', $recall->id) }}" class="btn btn-sm btn-outline-teal d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-box-arrow-in-down-left"></i> Track Returns
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5" style="color: var(--smt-text-muted);">
                                    <i class="bi bi-shield-check fs-1 text-success d-block mb-2"></i>
                                    <h6 style="color: var(--smt-text-dark);">No batch recalls on record.</h6>
                                    <p class="small mb-3">All batches are currently in good standing across the national supply chain.</p>
                                    <a href="{{ route('manufacturer.recalls.create') }}" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-exclamation-octagon me-1"></i> Initiate Recall If Necessary
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($recalls->hasPages())
                <div class="p-3 border-top" style="border-color: var(--smt-card-border) !important;">
                    {{ $recalls->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
