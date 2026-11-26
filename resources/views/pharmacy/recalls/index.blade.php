@extends('layouts.pharmacy')

@section('title', 'Recalls & Blocked Stock — SmartMedTrack')
@section('page-title', 'Drug Recalls & Quarantined Stock Management')
@section('page-subtitle', 'National drug recall notices, safety alerts, and pharmacy quarantine enforcement')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Active National Recalls</span>
                    <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-danger">{{ number_format($activeRecallsCount) }}</h3>
                <small class="text-muted">Issued by Health Authorities</small>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">At-Risk Batches in Stock</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
                <h3 class="kpi-value {{ $atRiskCount > 0 ? 'text-danger' : 'text-success' }}">
                    {{ number_format($atRiskCount) }}
                </h3>
                <small class="text-muted">{{ $atRiskCount > 0 ? 'Immediate Quarantine Required!' : 'Zero matching active recalls' }}</small>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Blocked / Quarantined Units</span>
                    <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalBlockedUnits) }}</h3>
                <small class="text-muted">Physically & Digitally Isolated</small>
            </div>
        </div>
    </div>

    <!-- AT RISK INVENTORY ALERT (IF ANY PRESENT) -->
    @if ($atRiskCount > 0)
        <div class="alert alert-danger border-danger-subtle p-4 mb-4 shadow-sm" style="border-radius: 16px;">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-radioactive fs-4 text-danger"></i>
                <h6 class="fw-800 text-danger mb-0">CRITICAL SAFETY ALERT: MATCHING RECALLED BATCHES DETECTED IN YOUR DISPENSARY!</h6>
            </div>
            <p class="mb-3" style="font-size: 0.875rem;">
                The national regulatory ledger detected that your active stock contains batch numbers matching an official safety recall.
                Click <strong>"Block & Quarantine Stock"</strong> below to immediately halt counter dispensing.
            </p>

            <div class="table-responsive bg-white rounded-3 p-2 mb-2 border">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Medicine</th>
                            <th>Batch #</th>
                            <th>Units on Shelf</th>
                            <th>Storage Bay</th>
                            <th class="text-end">Immediate Safety Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($atRiskInventory as $risk)
                            <tr>
                                <td>
                                    <strong>{{ $risk->item_name }}</strong>
                                </td>
                                <td>
                                    <span class="badge badge-soft-danger fw-mono">{{ $risk->batch_number }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ number_format($risk->current_stock) }}</span> units
                                </td>
                                <td>
                                    <small class="text-muted">{{ $risk->storage_location ?? 'Main Dispensary' }}</small>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('pharmacy.recalls.block', $risk->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="action" value="recalled">
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold">
                                            <i class="bi bi-shield-slash-fill me-1"></i> Block & Quarantine
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- CURRENTLY BLOCKED / QUARANTINED INVENTORY -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">
                        <i class="bi bi-lock-fill text-danger me-1"></i> Blocked & Quarantined Dispensary Stock
                    </h5>
                    <small class="text-muted">Items below are strictly prohibited from POS patient dispensing</small>
                </div>
                <span class="badge badge-soft-danger">{{ $blockedInventory->count() }} Batches Blocked</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Medicine / Formulation</th>
                            <th>Batch #</th>
                            <th>Blocked Units</th>
                            <th>Current Status</th>
                            <th>Storage Isolation Bay</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blockedInventory as $blocked)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $blocked->item_name }}</div>
                                    <small class="text-muted">{{ $blocked->category ?? 'General' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate fw-mono">{{ $blocked->batch_number }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold fs-6 text-danger">{{ number_format($blocked->current_stock) }}</span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    @if ($blocked->status === 'recalled')
                                        <span class="badge badge-soft-danger"><i class="bi bi-radioactive me-1"></i> Recalled by Authority</span>
                                    @else
                                        <span class="badge badge-soft-warning"><i class="bi bi-slash-circle me-1"></i> Under Quarantine</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted"><i class="bi bi-box me-1"></i> {{ $blocked->storage_location ?? 'Quarantine Bay' }}</small>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('pharmacy.returns.index') }}" class="btn btn-outline-warning btn-sm py-1 px-2" title="Return to Distributor">
                                            <i class="bi bi-arrow-return-left me-1"></i> Return
                                        </a>
                                        <form action="{{ route('pharmacy.recalls.unblock', $blocked->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirm release from quarantine?');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary btn-sm py-1 px-2" title="Release Quarantine if cleared">
                                                Unblock
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-shield-check fs-2 d-block mb-1 text-success opacity-75"></i>
                                    No medicines are currently blocked or quarantined. All on-shelf stock is safe to dispense.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- OFFICIAL NATIONAL RECALL BULLETINS -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">
                <i class="bi bi-newspaper me-1.5" style="color: var(--smt-teal);"></i> Regulatory Recall Bulletins & Notices
            </h5>
            <small class="text-muted">Master database of recall notices published across the SmartMedTrack surveillance network</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Recall Notice #</th>
                            <th>Formulation & Manufacturer</th>
                            <th>Affected Batch</th>
                            <th>Classification</th>
                            <th>Recall Reason</th>
                            <th>Action Required</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allRecalls as $recall)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $recall->recall_number }}</div>
                                    <small class="text-muted">{{ $recall->initiated_at ? $recall->initiated_at->format('M d, Y') : $recall->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $recall->product->name ?? $recall->title }}</div>
                                    <small class="text-muted">{{ $recall->manufacturer->name ?? 'Licensed Producer' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate fw-mono">{{ $recall->batch->batch_number ?? 'All Batches' }}</span>
                                </td>
                                <td>
                                    @if ($recall->recall_class === 'Class I')
                                        <span class="badge badge-soft-danger fw-bold">Class I (Severe)</span>
                                    @elseif ($recall->recall_class === 'Class II')
                                        <span class="badge badge-soft-warning">Class II (Moderate)</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ $recall->recall_class ?? 'Class III' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 200px;">
                                        {{ $recall->reason_description ?? $recall->recall_reason_category ?? 'Safety notice' }}
                                    </small>
                                </td>
                                <td>
                                    <small class="fw-600 text-dark">{{ $recall->action_required ?? 'Quarantine & Return' }}</small>
                                </td>
                                <td>
                                    @if ($recall->status === 'active' || $recall->status === 'published')
                                        <span class="badge badge-soft-danger">Active</span>
                                    @elseif ($recall->status === 'completed')
                                        <span class="badge badge-soft-success">Resolved</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ ucfirst($recall->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-shield-check fs-2 d-block mb-1 text-success opacity-75"></i>
                                    No active national recalls reported.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($allRecalls->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $allRecalls->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
