@extends('layouts.admin')

@section('title', 'Batches & Recalls | SmartMedTrack')
@section('page-title', 'Product Batches & Regulatory Recalls')
@section('page-subtitle', 'National surveillance over serialized manufacturing batches and quarantine orders')

@section('content')
<!-- KPI STATS -->
<div class="row g-3 mb-4">
    <!-- Card 1: Active Batches in Circulation -->
    <div class="col-sm-6 col-lg-4">
        <div class="kpi-card kpi-teal">
            <div class="kpi-header">
                <span class="kpi-title">Active Batches in Circulation</span>
                <div class="kpi-icon-wrap icon-tile-teal">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
            <div class="kpi-value text-dark" style="color: var(--smt-text-dark) !important;">{{ $totalActive }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    In Circulation
                </span>
                <small class="text-muted" style="font-size: 11px;">Validated Lots</small>
            </div>
        </div>
    </div>

    <!-- Card 2: Recalled Batches -->
    <div class="col-sm-6 col-lg-4">
        <div class="kpi-card kpi-red">
            <div class="kpi-header">
                <span class="kpi-title">Recalled Batches (Quarantined)</span>
                <div class="kpi-icon-wrap icon-tile-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
            <div class="kpi-value text-danger">{{ $totalRecalled }}</div>
            <div class="kpi-footer">
                <span class="badge badge-suspended kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Quarantined
                </span>
                <small class="text-muted" style="font-size: 11px;">Safety Freeze</small>
            </div>
        </div>
    </div>

    <!-- Card 3: Expired Batches -->
    <div class="col-sm-12 col-lg-4">
        <div class="kpi-card kpi-amber">
            <div class="kpi-header">
                <span class="kpi-title">Expired Batches</span>
                <div class="kpi-icon-wrap icon-tile-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div class="kpi-value text-warning">{{ $totalExpired }}</div>
            <div class="kpi-footer">
                <span class="badge badge-pending kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Past Expiry
                </span>
                <small class="text-muted" style="font-size: 11px;">Depleted Shelf-Life</small>
            </div>
        </div>
    </div>
</div>

<!-- BATCHES TABLE -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <h6 class="fw-bold mb-0 text-dark">Production Batches Registry ({{ $batches->count() }})</h6>
        <div class="d-flex align-items-center gap-2">
            <div class="d-flex gap-2">
                <a href="{{ route('admin.batches') }}" class="btn btn-sm btn-light {{ !request('status') ? 'active fw-bold' : '' }}">All</a>
                <a href="{{ route('admin.batches', ['status' => 'active']) }}" class="btn btn-sm btn-light {{ request('status') === 'active' ? 'active fw-bold text-success' : '' }}">Active</a>
                <a href="{{ route('admin.batches', ['status' => 'recalled']) }}" class="btn btn-sm btn-light {{ request('status') === 'recalled' ? 'active fw-bold text-danger' : '' }}">Recalled</a>
                <a href="{{ route('admin.batches', ['status' => 'expired']) }}" class="btn btn-sm btn-light {{ request('status') === 'expired' ? 'active fw-bold text-warning' : '' }}">Expired</a>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => 'batches']) }}" class="btn btn-sm btn-outline-secondary rounded-3 fw-bold ms-2">
                <i class="bi bi-download me-1"></i> Export Report
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                <tr>
                    <th class="ps-4">Batch Number & GTIN</th>
                    <th>Product Name</th>
                    <th>Manufacturer</th>
                    <th>Mfg / Expiry Date</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Regulatory Action</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($batches as $batch)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark font-monospace">{{ $batch->batch_number }}</div>
                        <small class="text-muted">GTIN: {{ $batch->gtin ?? 'N/A' }}</small>
                    </td>
                    <td>
                        <span class="fw-bold text-dark">{{ $batch->product->product_name ?? 'Pharma Product' }}</span>
                        <div class="text-muted" style="font-size: 11px;">{{ $batch->product->dosage_form ?? '' }} &bull; {{ $batch->product->strength ?? '' }}</div>
                    </td>
                    <td>{{ $batch->manufacturer->name ?? 'Manufacturer' }}</td>
                    <td>
                        <div>Mfg: {{ $batch->manufacturing_date->format('M Y') }}</div>
                        <div class="text-muted" style="font-size: 11px;">Exp: {{ $batch->expiry_date->format('M Y') }}</div>
                    </td>
                    <td>{{ number_format($batch->quantity) }} {{ $batch->unit_of_measurement }}</td>
                    <td>
                        @if ($batch->status === 'active')
                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-semibold">Active In Market</span>
                        @elseif ($batch->status === 'recalled')
                            <span class="badge bg-danger text-white px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-exclamation-octagon me-1"></i> RECALLED
                            </span>
                            @if ($batch->recall_reason)
                                <div class="text-danger small mt-1" style="font-size: 10px;">{{ $batch->recall_reason }}</div>
                            @endif
                        @elseif ($batch->status === 'expired')
                            <span class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill fw-semibold">Expired</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-semibold">{{ ucfirst($batch->status) }}</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        @if ($batch->status !== 'recalled')
                            <button type="button" class="btn btn-sm btn-outline-danger fw-semibold px-3 rounded-2" data-bs-toggle="modal" data-bs-target="#recallModal{{ $batch->id }}">
                                <i class="bi bi-exclamation-triangle me-1"></i> Recall
                            </button>

                            <!-- Modal for Recall -->
                            <div class="modal fade text-start" id="recallModal{{ $batch->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <div class="modal-header bg-danger text-white border-0 rounded-top-4">
                                            <h6 class="modal-title fw-bold">Issue Regulatory Recall: {{ $batch->batch_number }}</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('admin.batches.recall', $batch->id) }}">
                                            @csrf
                                            <div class="modal-body p-4">
                                                <p class="text-muted small">This action immediately invalidates QR verification for this batch across all pharmacies and consumer scan portals.</p>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small text-dark">Reason for Recall *</label>
                                                    <textarea name="recall_reason" class="form-control rounded-3 small" rows="3" placeholder="Enter reason (e.g. Temperature excursion, potency defect, packaging compromise)" required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 p-4 pt-0">
                                                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger rounded-3 fw-bold">Confirm Regulatory Recall</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <form method="POST" action="{{ route('admin.batches.lift-recall', $batch->id) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success fw-semibold px-3 rounded-2" onclick="return confirm('Lift recall and restore batch to active status?');">
                                    <i class="bi bi-check-circle me-1"></i> Lift Recall
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No product batches found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
