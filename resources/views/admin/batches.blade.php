@extends('layouts.admin')

@section('title', 'Batches & Recalls | SmartMedTrack')
@section('page-title', 'Product Batches & Regulatory Recalls')
@section('page-subtitle', 'Monitor manufacturing batches, product expiry, and regulatory recall actions')

@push('styles')
<style>
    .batch-page{--bp-ink:#172b4d;--bp-muted:#718096;--bp-line:#e8edf3;--bp-bg:#f7f9fc;color:var(--bp-ink)}
    .batch-page .stat-card,.batch-page .panel{background:#fff;border:1px solid var(--bp-line);border-radius:18px;box-shadow:0 5px 22px rgba(20,40,75,.045)}
    .batch-page .stat-card{height:100%;padding:22px;transition:transform .2s ease,box-shadow .2s ease}
    .batch-page .stat-card:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(20,40,75,.08)}
    .batch-page .stat-icon{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;font-size:19px}
    .batch-page .stat-label{font-size:12px;font-weight:700;color:var(--bp-muted);letter-spacing:.045em;text-transform:uppercase}
    .batch-page .stat-number{font-size:32px;font-weight:800;letter-spacing:-1px;line-height:1.2;margin:15px 0 9px}
    .batch-page .stat-note{font-size:12px;color:var(--bp-muted)}
    .batch-page .panel-head{padding:22px 24px;border-bottom:1px solid var(--bp-line)}
    .batch-page .panel-title{font-weight:800;font-size:16px;margin:0}
    .batch-page .panel-subtitle{font-size:12px;color:var(--bp-muted);margin-top:5px}
    .batch-page .filter-tabs{display:flex;gap:6px;flex-wrap:wrap}
    .batch-page .filter-tabs .btn{border:1px solid var(--bp-line);background:#fff;color:#64748b;border-radius:10px;font-size:12px;font-weight:700;padding:8px 12px}
    .batch-page .filter-tabs .btn.active{background:#e8f7f4;border-color:#bce8df;color:#087f70}
    .batch-page .table{width:100%;margin:0}
    .batch-page .table thead th{padding:10px 10px;background:#f8fafc;color:#718096;border-bottom:1px solid var(--bp-line);font-size:10px;letter-spacing:.05em;text-transform:uppercase;font-weight:800;white-space:nowrap}
    .batch-page .table tbody td{padding:11px 10px;border-color:#eef2f7;vertical-align:middle;font-size:12px}
    .batch-page .table tbody tr:hover{background:#fbfdff}
    .batch-page .batch-code{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;font-weight:800;color:#243b60}
    .batch-page .subtext{font-size:11px;color:var(--bp-muted);margin-top:5px}
    .batch-page .status-pill{display:inline-flex;align-items:center;gap:6px;border-radius:999px;padding:6px 10px;font-size:10px;font-weight:800}
    .batch-page .status-pill:before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
    .batch-page .status-active{background:#e8f8ef;color:#16834b}
    .batch-page .status-recalled{background:#fff0f0;color:#c53737}
    .batch-page .status-expired{background:#fff6df;color:#a96b00}
    .batch-page .status-other{background:#eef2f7;color:#64748b}
    .batch-page .action-btn{border-radius:9px;font-size:11px;font-weight:750;padding:7px 11px}
    .batch-page .empty-state{padding:55px 20px;text-align:center;color:var(--bp-muted)}
    .batch-page .empty-icon{width:54px;height:54px;border-radius:17px;background:#f0f5f9;display:grid;place-items:center;font-size:23px;margin:0 auto 14px;color:#8b9bb0}
    .batch-page .modal-content{border:0;border-radius:18px;overflow:hidden}
    .batch-page .modal-header{padding:20px 24px}
    .batch-page .modal-body,.batch-page .modal-footer{padding:20px 24px}
    @media(max-width:767px){.batch-page .panel-head{padding:18px}.batch-page .stat-card{padding:18px}.batch-page .stat-number{font-size:28px}}
</style>
@endpush

@section('content')
@php
    $selectedStatus = request('status');
@endphp

<div class="batch-page">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge rounded-pill px-3 py-2" style="background:#e8f7f4;color:#087f70">
                    <i class="bi bi-shield-check me-1"></i> Regulatory oversight
                </span>
                <span class="small text-muted">Live registry</span>
            </div>
            <h4 class="fw-bold mb-1" style="color:#172b4d;letter-spacing:-.5px">Batch intelligence</h4>
            <p class="text-muted small mb-0">Track inventory status and take action on potentially unsafe products.</p>
        </div>
        <a href="{{ route('admin.reports.export', ['type' => 'batches']) }}" class="btn btn-dark rounded-3 px-3 py-2 fw-semibold">
            <i class="bi bi-download me-2"></i>Export report
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Active batches</span>
                    <span class="stat-icon" style="background:#e5f7f3;color:#078574"><i class="bi bi-boxes"></i></span>
                </div>
                <div class="stat-number">{{ number_format($totalActive) }}</div>
                <div class="stat-note"><i class="bi bi-check-circle-fill me-1 text-success"></i>Validated lots in circulation</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Recalled batches</span>
                    <span class="stat-icon" style="background:#fff0f0;color:#cf3f45"><i class="bi bi-exclamation-triangle"></i></span>
                </div>
                <div class="stat-number" style="color:#c53737">{{ number_format($totalRecalled) }}</div>
                <div class="stat-note"><i class="bi bi-shield-fill-exclamation me-1 text-danger"></i>Under safety quarantine</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Expired batches</span>
                    <span class="stat-icon" style="background:#fff5df;color:#b77908"><i class="bi bi-clock-history"></i></span>
                </div>
                <div class="stat-number" style="color:#a96b00">{{ number_format($totalExpired) }}</div>
                <div class="stat-note"><i class="bi bi-calendar-x me-1 text-warning"></i>Past shelf-life date</div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
            <div>
                <h5 class="panel-title">Production batches registry</h5>
                <div class="panel-subtitle">{{ $batches->count() }} batch record(s) in this view</div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET" action="{{ route('admin.batches') }}" class="d-flex align-items-center">
                    @if($selectedStatus)
                        <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    @endif
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search batch or GTIN..." value="{{ request('search') }}" style="border-radius:10px 0 0 10px;font-size:12px;border:1px solid var(--bp-line)">
                        <button type="submit" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0;border:1px solid var(--bp-line);border-left:0;font-size:12px"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <div class="filter-tabs" role="group" aria-label="Filter batches by status">
                    <a href="{{ route('admin.batches', array_filter(['search' => request('search')])) }}" class="btn {{ !$selectedStatus ? 'active' : '' }}">All batches</a>
                    <a href="{{ route('admin.batches', array_filter(['status' => 'active', 'search' => request('search')])) }}" class="btn {{ $selectedStatus === 'active' ? 'active' : '' }}">Active</a>
                    <a href="{{ route('admin.batches', array_filter(['status' => 'recalled', 'search' => request('search')])) }}" class="btn {{ $selectedStatus === 'recalled' ? 'active' : '' }}">Recalled</a>
                    <a href="{{ route('admin.batches', array_filter(['status' => 'expired', 'search' => request('search')])) }}" class="btn {{ $selectedStatus === 'expired' ? 'active' : '' }}">Expired</a>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="ps-3" style="width: 22%;">Batch / GTIN</th>
                        <th style="width: 22%;">Product</th>
                        <th style="width: 18%;">Manufacturer</th>
                        <th style="width: 15%;">Manufactured / Expires</th>
                        <th style="width: 8%;">Quantity</th>
                        <th style="width: 8%;">Status</th>
                        <th class="text-end pe-3" style="width: 7%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($batches as $batch)
                    @php
                        $batchStatus = strtolower($batch->status ?? 'unknown');
                        $statusClass = match($batchStatus) {
                            'active' => 'status-active',
                            'recalled' => 'status-recalled',
                            'expired' => 'status-expired',
                            default => 'status-other',
                        };
                    @endphp
                    <tr>
                        <td class="ps-3">
                            <div class="batch-code">{{ $batch->batch_number }}</div>
                            <div class="subtext">GTIN: {{ $batch->gtin ?: 'Not provided' }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $batch->product->product_name ?? 'Pharma Product' }}</div>
                            <div class="subtext">{{ $batch->product->dosage_form ?? 'Dosage not set' }}{{ $batch->product?->strength ? ' · '.$batch->product->strength : '' }}</div>
                        </td>
                        <td>{{ $batch->manufacturer->name ?? 'Manufacturer' }}</td>
                        <td>
                            <div class="fw-semibold">{{ $batch->manufacturing_date ? $batch->manufacturing_date->format('M Y') : '—' }}</div>
                            <div class="subtext">Expiry: {{ $batch->expiry_date ? $batch->expiry_date->format('M Y') : '—' }}</div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ number_format($batch->quantity) }}</div>
                            <div class="subtext">{{ $batch->unit_of_measurement }}</div>
                        </td>
                        <td>
                            <span class="status-pill {{ $statusClass }}">{{ ucfirst($batchStatus) }}</span>
                            @if($batchStatus === 'recalled' && $batch->recall_reason)
                                <div class="subtext text-danger" style="max-width:180px;white-space:normal">{{ $batch->recall_reason }}</div>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            @if($batchStatus === 'recalled')
                                <form method="POST" action="{{ route('admin.batches.lift-recall', $batch->id) }}" class="d-inline" onsubmit="return confirm('Lift recall and restore this batch to active status?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success action-btn text-nowrap">
                                        <i class="bi bi-check-circle me-1"></i>Lift recall
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-danger action-btn text-nowrap" data-bs-toggle="modal" data-bs-target="#recallModal{{ $batch->id }}">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Recall
                                </button>
                            @endif
                        @if($batchStatus !== 'recalled')
                        <div class="modal fade" id="recallModal{{ $batch->id }}" tabindex="-1" aria-labelledby="recallTitle{{ $batch->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <div>
                                            <h5 class="modal-title fw-bold" id="recallTitle{{ $batch->id }}">Issue regulatory recall</h5>
                                            <div class="small text-white-50 mt-1">Batch {{ $batch->batch_number }}</div>
                                        </div>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.batches.recall', $batch->id) }}">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="alert alert-danger border-0 rounded-3 small">
                                                <i class="bi bi-shield-exclamation me-2"></i>
                                                Confirm that this batch must be quarantined. Follow your organization's recall procedure.
                                            </div>
                                            <label for="recallReason{{ $batch->id }}" class="form-label fw-bold small">Reason for recall <span class="text-danger">*</span></label>
                                            <textarea id="recallReason{{ $batch->id }}" name="recall_reason" class="form-control rounded-3" rows="4" placeholder="Describe the safety or quality issue…" required></textarea>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger rounded-3 fw-bold"><i class="bi bi-shield-fill-exclamation me-2"></i>Confirm recall</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                                <h6 class="fw-bold text-dark">No batches found</h6>
                                <p class="small mb-0">There are no product batches matching this status filter.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
