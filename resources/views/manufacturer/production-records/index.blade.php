@extends('layouts.manufacturer')

@section('title', 'Production Records | SmartMedTrack')
@section('page-title', 'Batch Production Records (BPR)')
@section('page-subtitle', 'Shop-floor output logs, actual raw material consumption, and QA compliance sign-off')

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

    {{-- KPI STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Total Runs</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-clipboard2-pulse"></i></span>
                </div>
                <div class="smt-kpi-value">{{ $stats['total_records'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-journal-check me-1"></i> BPR Entries
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Good Output</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-check-circle"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ number_format($stats['total_produced']) }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-boxes me-1"></i> Finished Units
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Scrap Wastage</span>
                    <span class="smt-kpi-icon danger"><i class="bi bi-trash3"></i></span>
                </div>
                <div class="smt-kpi-value text-danger">{{ number_format($stats['total_rejected']) }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-exclamation-octagon me-1"></i> Process Loss
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">QA Approved</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-patch-check"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ $stats['passed_qc'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-shield-check me-1"></i> Active on Ledger
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Pending QA</span>
                    <span class="smt-kpi-icon warning"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="smt-kpi-value text-warning">{{ $stats['pending_qc'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-clock me-1"></i> Under Inspection
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Quarantined</span>
                    <span class="smt-kpi-icon info"><i class="bi bi-shield-exclamation"></i></span>
                </div>
                <div class="smt-kpi-value" style="color: #8B5CF6;">{{ $stats['quarantine'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-pause-circle me-1"></i> Held for Review
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER BAR & CREATE ACTION --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.production-records.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search Record #, Batch #, Product..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <select name="quality_status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All QA Statuses</option>
                        <option value="passed" {{ request('quality_status') == 'passed' ? 'selected' : '' }}>Passed (Approved)</option>
                        <option value="pending_qa" {{ request('quality_status') == 'pending_qa' ? 'selected' : '' }}>Pending QA</option>
                        <option value="quarantine" {{ request('quality_status') == 'quarantine' ? 'selected' : '' }}>Quarantine</option>
                        <option value="failed" {{ request('quality_status') == 'failed' ? 'selected' : '' }}>Failed / Rejected</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="product_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Medicines</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>{{ $prod->product_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2 justify-content-end">
                    @if(request()->anyFilled(['search', 'quality_status', 'product_id']))
                        <a href="{{ route('manufacturer.production-records.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                    @endif
                    <a href="{{ route('manufacturer.production-records.create') }}" class="btn btn-sm btn-teal d-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i> <span>Record Output</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- RECORDS TABLE --}}
    <div class="smt-card">
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Record Code</th>
                            <th>Batch Number</th>
                            <th>Medicine</th>
                            <th>Output & Yield</th>
                            <th>Mfg & Expiry</th>
                            <th>Linked Plan</th>
                            <th>QA Sign-off</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.production-records.show', $record->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                        {{ $record->record_code }}
                                    </a>
                                    <div class="text-muted" style="font-size: 11px;">
                                        <i class="bi bi-clock me-1"></i>{{ $record->created_at->format('d M Y, H:i') }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge neutral font-monospace">
                                        <i class="bi bi-qr-code me-1"></i>{{ $record->batch_number }}
                                    </span>
                                    @if($record->productBatch)
                                        <div class="text-muted mt-0.5" style="font-size: 10px;">Ledger GTIN: <span class="font-monospace">{{ $record->productBatch->gtin }}</span></div>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold">{{ $record->product->product_name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $record->product->dosage_form ?? '' }} • {{ $record->product->strength ?? '' }}</small>
                                </td>
                                <td class="py-3">
                                    <div>
                                        <span class="fw-bold text-success">{{ number_format($record->quantity_produced) }}</span>
                                        <small class="text-muted">{{ $record->unit_of_measurement }}</small>
                                        @if($record->quantity_rejected > 0)
                                            <span class="text-danger small ms-1">({{ number_format($record->quantity_rejected) }} scrap)</span>
                                        @endif
                                    </div>
                                    <div class="d-flex align-items-center gap-1 mt-1">
                                        <span class="smt-badge success" style="font-size: 10px; padding: 0.15rem 0.55rem;">
                                            Yield: {{ $record->yield_percentage }}%
                                        </span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-medium">{{ $record->manufacturing_date->format('d M, Y') }}</div>
                                    <small class="text-muted">Exp: {{ $record->expiry_date->format('d M, Y') }}</small>
                                </td>
                                <td class="py-3">
                                    @if($record->plan)
                                        <a href="{{ route('manufacturer.production-plans.show', $record->plan->id) }}" class="text-decoration-none small fw-semibold" style="color: var(--smt-primary-teal);">
                                            <i class="bi bi-calendar2-range me-1"></i>{{ $record->plan->plan_code }}
                                        </a>
                                    @else
                                        <span class="text-muted small">Direct Run</span>
                                    @endif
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
                                    <span class="smt-badge {{ $qaBadge }} text-capitalize">
                                        {{ str_replace('_', ' ', $record->quality_status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <a href="{{ route('manufacturer.production-records.show', $record->id) }}" class="btn btn-sm btn-outline-teal">
                                        <i class="bi bi-file-earmark-medical me-1"></i> View BPR
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard2-x fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                    <h6 class="fw-bold mb-1">No Production Records Found</h6>
                                    <p class="small mb-3">Record completed production runs to deduct raw materials and generate batch traceability.</p>
                                    <a href="{{ route('manufacturer.production-records.create') }}" class="btn btn-sm btn-teal">
                                        <i class="bi bi-plus-lg me-1"></i> Record Production Output
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($records->hasPages())
                <div class="p-3 border-top" style="border-color: var(--smt-border) !important;">
                    {{ $records->links() }}
                </div>
            @endif
        </div>
    </div>

@endsection
