@extends('layouts.manufacturer')

@section('title', 'Production Plan ' . $plan->plan_code . ' | SmartMedTrack')
@section('page-title', 'Production Plan: ' . $plan->plan_code)
@section('page-subtitle', 'Bill of Materials (BOM) Breakdown & Execution Records')

@section('content')

    {{-- FLASH MESSAGES --}}
    @if (session('success_message'))
        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-check-circle-fill text-success"></i> {{ session('success_message') }}
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ session('error_message') }}
        </div>
    @endif

    {{-- TOP ACTION & STATUS BANNER --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <h4 class="fw-bold mb-0 font-monospace" style="color: var(--smt-text-dark);">{{ $plan->plan_code }}</h4>
                        @php
                            $sBadge = match($plan->status) {
                                'completed'   => 'success',
                                'in_progress' => 'teal',
                                'scheduled'   => 'info',
                                'draft'       => 'neutral',
                                'cancelled'   => 'danger',
                                default       => 'neutral'
                            };
                            $pBadge = match($plan->priority) {
                                'urgent' => 'danger',
                                'high'   => 'warning',
                                'medium' => 'info',
                                'low'    => 'neutral',
                                default  => 'neutral'
                            };
                        @endphp
                        <span class="smt-badge {{ $sBadge }} text-capitalize px-3 py-1">{{ str_replace('_', ' ', $plan->status) }}</span>
                        <span class="smt-badge {{ $pBadge }} text-uppercase px-2.5 py-1" style="font-size: 10px;">{{ $plan->priority }} Priority</span>
                    </div>
                    <p class="text-muted mb-0 small">
                        Medicine: <strong style="color: var(--smt-primary-teal);">{{ $plan->product->product_name ?? 'N/A' }}</strong> 
                        ({{ $plan->product->dosage_form ?? '' }} - {{ $plan->product->strength ?? '' }})
                        @if($plan->target_batch_number)
                            • Target Batch: <span class="font-monospace fw-semibold" style="color: var(--smt-text-dark);">{{ $plan->target_batch_number }}</span>
                        @endif
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manufacturer.production-plans.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Back to Plans
                    </a>
                    @if($plan->status !== 'completed' && $plan->status !== 'cancelled')
                        <a href="{{ route('manufacturer.production-records.create', ['plan_id' => $plan->id]) }}" class="btn btn-sm btn-teal">
                            <i class="bi bi-play-fill me-1"></i> Record Production Run
                        </a>
                        <a href="{{ route('manufacturer.production-plans.edit', $plan->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil me-1"></i> Edit Plan
                        </a>
                    @endif

                    {{-- Status Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-info dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Change Status
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                <form action="{{ route('manufacturer.production-plans.update-status', $plan->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="scheduled">
                                    <button class="dropdown-item {{ $plan->status == 'scheduled' ? 'active' : '' }}">Mark as Scheduled</button>
                                </form>
                            </li>
                            <li>
                                <form action="{{ route('manufacturer.production-plans.update-status', $plan->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="in_progress">
                                    <button class="dropdown-item {{ $plan->status == 'in_progress' ? 'active' : '' }}">Mark as In Progress</button>
                                </form>
                            </li>
                            <li>
                                <form action="{{ route('manufacturer.production-plans.update-status', $plan->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button class="dropdown-item {{ $plan->status == 'completed' ? 'active' : '' }}">Mark as Completed</button>
                                </form>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('manufacturer.production-plans.update-status', $plan->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="cancelled">
                                    <button class="dropdown-item text-danger {{ $plan->status == 'cancelled' ? 'active' : '' }}">Cancel Plan</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PROGRESS & METRICS --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Planned Volume</small>
                <div class="fs-4 fw-bold mt-1" style="color: var(--smt-primary-teal);">{{ number_format($plan->planned_quantity) }} {{ $plan->unit_of_measurement }}</div>
                <small class="text-muted">Target quota for work order</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Actual Produced Output</small>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($plan->total_produced) }} {{ $plan->unit_of_measurement }}</div>
                <small class="text-success fw-medium">{{ $plan->progress_percentage }}% of quota achieved</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Schedule Window</small>
                <div class="fw-semibold mt-1" style="font-size: 0.95rem; color: var(--smt-text-dark);">
                    {{ $plan->planned_start_date->format('M d') }} - {{ $plan->planned_end_date->format('M d, Y') }}
                </div>
                <small class="text-muted">{{ $plan->planned_start_date->diffInDays($plan->planned_end_date) }} days runtime window</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Line & Lead</small>
                <div class="fw-semibold mt-1" style="font-size: 0.95rem; color: var(--smt-text-dark);">
                    {{ $plan->assigned_line ?? 'Unassigned Line' }}
                </div>
                <small class="text-muted">Lead: {{ $plan->supervisor_name ?? 'Supervisor not specified' }}</small>
            </div>
        </div>
    </div>

    {{-- SECTION 1: BILL OF MATERIALS (BOM) & STOCK READINESS --}}
    <div class="smt-card mb-4">
        <div class="smt-card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.12); color: #38BDF8;">
                    <i class="bi bi-layers-half fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Allocated Bill of Materials (BOM)</h6>
                    <small class="text-muted">Raw material lots, required consumption, and live stock readiness</small>
                </div>
            </div>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Raw Material / Lot</th>
                            <th>Category</th>
                            <th>Required Qty</th>
                            <th>Current Stock</th>
                            <th>Stock Readiness</th>
                            <th class="pe-4">Stage / Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plan->items as $item)
                            @php
                                $mat = $item->rawMaterial;
                                $isSufficient = $mat && ($mat->quantity_available >= $item->planned_quantity);
                            @endphp
                            <tr>
                                <td class="ps-4 py-3">
                                    @if($mat)
                                        <a href="{{ route('manufacturer.rawmaterials.show', $mat->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                            {{ $mat->material_name }}
                                        </a>
                                        <div class="text-muted" style="font-size: 11px;">Lot #<span class="font-monospace">{{ $mat->lot_number }}</span> • {{ $mat->supplier_name }}</div>
                                    @else
                                        <span class="text-danger">Raw material deleted</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge neutral">{{ $mat->category ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-primary-teal);">{{ number_format($item->planned_quantity, 3) }}</span> {{ $item->unit }}
                                </td>
                                <td class="py-3">
                                    @if($mat)
                                        <span class="{{ $isSufficient ? 'text-success fw-semibold' : 'text-danger fw-semibold' }}">
                                            {{ number_format($mat->quantity_available, 3) }} {{ $mat->unit }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($mat)
                                        @if($isSufficient)
                                            <span class="smt-badge success" style="font-size: 10px;">
                                                <i class="bi bi-check2-circle me-1"></i> Stock Available
                                            </span>
                                        @else
                                            <span class="smt-badge danger" style="font-size: 10px;">
                                                <i class="bi bi-exclamation-octagon me-1"></i> Shortage (Restock)
                                            </span>
                                        @endif
                                    @else
                                        <span class="smt-badge neutral">Missing</span>
                                    @endif
                                </td>
                                <td class="py-3 pe-4 text-muted small">
                                    {{ $item->notes ?? 'Standard BOM allocation' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No raw materials allocated in this plan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SECTION 2: EXECUTED PRODUCTION RECORDS --}}
    <div class="smt-card">
        <div class="smt-card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: #10B981;">
                    <i class="bi bi-clipboard2-pulse fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Executed Production Runs (BPR Records)</h6>
                    <small class="text-muted">Recorded output runs linked to this production plan</small>
                </div>
            </div>
            @if($plan->status !== 'completed' && $plan->status !== 'cancelled')
                <a href="{{ route('manufacturer.production-records.create', ['plan_id' => $plan->id]) }}" class="btn btn-sm btn-teal">
                    <i class="bi bi-plus-lg me-1"></i> New Output Record
                </a>
            @endif
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Record Code</th>
                            <th>Batch Number</th>
                            <th>Good Units</th>
                            <th>Scrap / Rejected</th>
                            <th>Yield %</th>
                            <th>Mfg / Exp Date</th>
                            <th>QA Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plan->records as $record)
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.production-records.show', $record->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                        {{ $record->record_code }}
                                    </a>
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge neutral font-monospace">{{ $record->batch_number }}</span>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold text-success">{{ number_format($record->quantity_produced) }}</span> {{ $record->unit_of_measurement }}
                                </td>
                                <td class="py-3">
                                    <span class="text-danger fw-semibold">{{ number_format($record->quantity_rejected) }}</span>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-primary-teal);">{{ $record->yield_percentage }}%</span>
                                </td>
                                <td class="py-3">
                                    <div>{{ $record->manufacturing_date->format('d M, Y') }}</div>
                                    <small class="text-muted">Exp: {{ $record->expiry_date->format('d M, Y') }}</small>
                                </td>
                                <td class="py-3">
                                    @php
                                        $qaBadge = match($record->quality_status) {
                                            'passed'     => 'success',
                                            'pending_qa' => 'warning',
                                            'failed'     => 'danger',
                                            'quarantine' => 'neutral',
                                            default      => 'neutral'
                                        };
                                    @endphp
                                    <span class="smt-badge {{ $qaBadge }} text-capitalize">{{ str_replace('_', ' ', $record->quality_status) }}</span>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <a href="{{ route('manufacturer.production-records.show', $record->id) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye me-1"></i> Dossier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard2-x fs-2 d-block mb-1 text-muted" style="opacity: 0.5;"></i>
                                    No manufacturing runs recorded yet for this plan.
                                    @if($plan->status !== 'completed' && $plan->status !== 'cancelled')
                                        <div class="mt-2">
                                            <a href="{{ route('manufacturer.production-records.create', ['plan_id' => $plan->id]) }}" class="btn btn-sm btn-teal">
                                                <i class="bi bi-play-fill me-1"></i> Record First Run
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
