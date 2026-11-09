@extends('layouts.manufacturer')

@section('title', 'Production & Yield Analytics Report | SmartMedTrack')
@section('page-title', 'Production & Yield Analytics Report')
@section('page-subtitle', 'Comprehensive Manufacturing Execution Logs, Bill of Materials (BOM) Reconciliation & Batch Yield Performance')

@section('content')
    <!-- Aggregate Performance Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Planned Output</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(49, 95, 196, 0.1); color: #315FC4;">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #315FC4;">{{ number_format($totalPlannedUnits) }}</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-info">BOM Targets</span>
                    <span class="text-muted small">Units Scheduled</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Actual Produced</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(13, 148, 136, 0.1); color: #0D9488;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
                <div class="smt-kpi-value text-teal">{{ number_format($totalActualProduced) }}</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-teal">Packaged</span>
                    <span class="text-muted small">Units Finished</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Average Yield %</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(22, 131, 75, 0.1); color: #16834B;">
                        <i class="bi bi-percent"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #16834B;">{{ $avgYieldPercentage }}%</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-success">Efficiency</span>
                    <span class="text-muted small">GMP Target &ge; 95%</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title">Batches Released</span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(139, 92, 246, 0.1); color: #8B5CF6;">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #8B5CF6;">{{ number_format($totalBatchesReleased) }}</div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-teal">QA Released</span>
                    <span class="text-muted small">Market Authorized</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Date Range & Filter Toolbar -->
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.reports.production') }}" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label text-muted small mb-1" style="font-size: 11px;">Start Date</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate->format('Y-m-d') }}" style="background-color: var(--smt-card-bg); color: var(--smt-text-dark); border-color: var(--smt-card-border);">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label text-muted small mb-1" style="font-size: 11px;">End Date</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate->format('Y-m-d') }}" style="background-color: var(--smt-card-bg); color: var(--smt-text-dark); border-color: var(--smt-card-border);">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label text-muted small mb-1" style="font-size: 11px;">Product Catalog</label>
                    <select name="product_id" class="form-select form-select-sm" style="background-color: var(--smt-card-bg); color: var(--smt-text-dark); border-color: var(--smt-card-border);">
                        <option value="">All Products</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->product_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label text-muted small mb-1" style="font-size: 11px;">Execution Status</label>
                    <select name="status" class="form-select form-select-sm" style="background-color: var(--smt-card-bg); color: var(--smt-text-dark); border-color: var(--smt-card-border);">
                        <option value="">All Statuses</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                <div class="col-12 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-teal w-100" title="Apply Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('manufacturer.reports.production.export', request()->all()) }}" class="btn btn-sm btn-outline-secondary" title="Export CSV Report" style="border-color: var(--smt-card-border);">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Production Records Detailed Ledger -->
    <div class="smt-card mb-4">
        <div class="smt-card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background: rgba(13, 148, 136, 0.1); color: #0D9488;">
                    <i class="bi bi-journal-medical"></i>
                </span>
                <span class="smt-card-title">Batch Production Records (BPR) Ledger</span>
            </div>
            <span class="smt-badge smt-badge-teal">{{ $records->count() }} Production Runs</span>
        </div>
        <div class="table-responsive">
            <table class="smt-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">BPR Code</th>
                        <th>Medicine & Dosage</th>
                        <th>Target Batch #</th>
                        <th>Mfg Date</th>
                        <th>Expiry Date</th>
                        <th>Output Produced</th>
                        <th>Rejected</th>
                        <th>Yield Rate</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $rec)
                        @php
                            $yield = (float)$rec->yield_percentage;
                        @endphp
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">
                                <a href="{{ route('manufacturer.production-records.show', $rec->id) }}" class="text-decoration-none" style="color: #0D9488;">
                                    {{ $rec->record_code }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $rec->product->product_name ?? 'Medicine' }}</div>
                                <small class="text-muted">{{ $rec->product->dosage_form ?? 'Oral' }}</small>
                            </td>
                            <td>
                                <span class="smt-badge smt-badge-neutral font-monospace">
                                    {{ $rec->batch ? $rec->batch->batch_number : $rec->batch_number }}
                                </span>
                            </td>
                            <td>
                                {{ $rec->manufacturing_date ? $rec->manufacturing_date->format('d M, Y') : 'N/A' }}
                            </td>
                            <td>
                                {{ $rec->expiry_date ? $rec->expiry_date->format('d M, Y') : 'N/A' }}
                            </td>
                            <td>
                                <span class="fw-bold text-teal">{{ number_format($rec->quantity_produced) }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-danger">{{ number_format($rec->quantity_rejected ?? 0) }}</span>
                            </td>
                            <td>
                                @if($yield >= 95)
                                    <span class="smt-badge smt-badge-success">{{ $yield }}%</span>
                                @elseif($yield >= 85)
                                    <span class="smt-badge smt-badge-info">{{ $yield }}%</span>
                                @else
                                    <span class="smt-badge smt-badge-danger">{{ $yield }}%</span>
                                @endif
                            </td>
                            <td>
                                @if($rec->status === 'completed')
                                    <span class="smt-badge smt-badge-success">Completed</span>
                                @elseif($rec->status === 'in_progress')
                                    <span class="smt-badge smt-badge-warning">In Progress</span>
                                @else
                                    <span class="smt-badge smt-badge-neutral">{{ ucfirst($rec->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('manufacturer.production-records.show', $rec->id) }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                    <i class="bi bi-eye me-1"></i> BPR
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard2-x fs-1 text-teal opacity-50 d-block mb-2"></i>
                                <div>No production records found for the selected date window.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
