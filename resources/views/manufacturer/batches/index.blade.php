@extends('layouts.manufacturer')

@section('title', 'Finished Batches & Expiry Management | SmartMedTrack')
@section('page-title', 'Medicine Batches & Expiry Surveillance')
@section('page-subtitle', 'Manage National Ledger Batches, Real-Time Shelf-Life Tracking & Expiry Date Adjustments')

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
                    <span class="smt-kpi-label">Total Batches</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-boxes"></i></span>
                </div>
                <div class="smt-kpi-value">{{ $stats['total'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-upc-scan me-1"></i> National Registry
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Active Batches</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-check-circle"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ $stats['active'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-broadcast me-1"></i> In Circulation
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Near Expiry</span>
                    <span class="smt-kpi-icon warning"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="smt-kpi-value text-warning">{{ $stats['near_expiry'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-exclamation-circle me-1"></i> ≤ 90 Days Left
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Expired</span>
                    <span class="smt-kpi-icon danger"><i class="bi bi-calendar-x"></i></span>
                </div>
                <div class="smt-kpi-value text-danger">{{ $stats['expired'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-slash-circle me-1"></i> Do Not Dispense
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Quarantined</span>
                    <span class="smt-kpi-icon info"><i class="bi bi-pause-circle"></i></span>
                </div>
                <div class="smt-kpi-value" style="color: #8B5CF6;">{{ $stats['quarantine'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-shield-slash me-1"></i> Held for QA
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Recalled</span>
                    <span class="smt-kpi-icon danger"><i class="bi bi-arrow-return-left"></i></span>
                </div>
                <div class="smt-kpi-value text-danger">{{ $stats['recalled'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-exclamation-triangle me-1"></i> Emergency Hold
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER BAR & ACTION --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.batches.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search Batch #, GTIN, Medicine..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active (In Good Standing)</option>
                        <option value="near_expiry" {{ request('status') == 'near_expiry' ? 'selected' : '' }}>Near Expiry (≤ 90 Days)</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="quarantined" {{ request('status') == 'quarantined' ? 'selected' : '' }}>Quarantined</option>
                        <option value="recalled" {{ request('status') == 'recalled' ? 'selected' : '' }}>Recalled</option>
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
                <div class="col-12 col-md-2 d-flex gap-2 justify-content-end">
                    @if(request()->anyFilled(['search', 'status', 'product_id']))
                        <a href="{{ route('manufacturer.batches.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                    @endif
                    <a href="{{ route('manufacturer.batches.create') }}" class="btn btn-sm btn-teal d-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i> <span>Register Batch</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- BATCHES TABLE --}}
    <div class="smt-card">
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Batch Identifier</th>
                            <th>Medicine & Formulation</th>
                            <th>Total Volume</th>
                            <th>Manufacturing Date</th>
                            <th>Expiry Date & Shelf Life</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($batches as $batch)
                            @php
                                $days = $batch->days_to_expiry;
                                $isExpired = $batch->is_expired;
                                $isNearExpiry = $batch->is_near_expiry;
                            @endphp
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.batches.show', $batch->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                        {{ $batch->batch_number }}
                                    </a>
                                    <div class="text-muted" style="font-size: 11px;">
                                        <i class="bi bi-upc-scan me-1"></i>GTIN: <span class="font-monospace">{{ $batch->gtin }}</span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold">{{ $batch->product->product_name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $batch->product->dosage_form ?? '' }} • {{ $batch->product->strength ?? '' }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-primary-teal);">{{ number_format($batch->quantity) }}</span>
                                    <small class="text-muted">{{ $batch->unit_of_measurement }}</small>
                                    @if($batch->productionRecord)
                                        <div class="text-muted" style="font-size: 10px;">
                                            <i class="bi bi-clipboard2-check me-1"></i>BPR: {{ $batch->productionRecord->record_code }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div class="fw-medium">{{ $batch->manufacturing_date->format('d M, Y') }}</div>
                                    <small class="text-muted">{{ $batch->manufacturing_date->diffForHumans() }}</small>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-semibold {{ $isExpired ? 'text-danger' : ($isNearExpiry ? 'text-warning' : 'text-success') }}">
                                            {{ $batch->expiry_date->format('d M, Y') }}
                                        </span>
                                        <button type="button" class="btn btn-xs btn-outline-secondary p-0 px-1" title="Set / Extend Expiry" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#expiryModal" 
                                                data-batch-id="{{ $batch->id }}" 
                                                data-batch-no="{{ $batch->batch_number }}" 
                                                data-current-expiry="{{ $batch->expiry_date->format('Y-m-d') }}" 
                                                data-mfg-date="{{ $batch->manufacturing_date->format('Y-m-d') }}">
                                            <i class="bi bi-pencil-square" style="font-size: 11px;"></i>
                                        </button>
                                    </div>
                                    @if($isExpired)
                                        <span class="smt-badge danger mt-1" style="font-size: 10px; padding: 0.15rem 0.5rem;">Expired ({{ abs($days) }}d ago)</span>
                                    @elseif($isNearExpiry)
                                        <span class="smt-badge warning mt-1" style="font-size: 10px; padding: 0.15rem 0.5rem;">Expiring soon ({{ $days }}d left)</span>
                                    @else
                                        <small class="text-muted" style="font-size: 11px;">{{ $days }} days remaining</small>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @php
                                        $sBadge = match($batch->status) {
                                            'active'      => 'success',
                                            'quarantined' => 'warning',
                                            'recalled'    => 'danger',
                                            'expired'     => 'neutral',
                                            default       => 'neutral'
                                        };
                                    @endphp
                                    <span class="smt-badge {{ $sBadge }} text-capitalize">{{ $batch->status }}</span>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('manufacturer.batches.show', $batch->id) }}">
                                                    <i class="bi bi-eye text-primary me-2"></i> Batch Dossier & QR
                                                </a>
                                            </li>
                                            <li>
                                                <button type="button" class="dropdown-item text-warning" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#expiryModal" 
                                                        data-batch-id="{{ $batch->id }}" 
                                                        data-batch-no="{{ $batch->batch_number }}" 
                                                        data-current-expiry="{{ $batch->expiry_date->format('Y-m-d') }}" 
                                                        data-mfg-date="{{ $batch->manufacturing_date->format('Y-m-d') }}">
                                                    <i class="bi bi-calendar-check me-2"></i> Set / Extend Expiry
                                                </button>
                                            </li>
                                            @if($batch->status === 'active')
                                                <li>
                                                    <form action="{{ route('manufacturer.batches.update-status', $batch->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="quarantined">
                                                        <button type="submit" class="dropdown-item text-warning">
                                                            <i class="bi bi-pause-circle me-2"></i> Place in Quarantine
                                                        </button>
                                                    </form>
                                                </li>
                                            @elseif($batch->status === 'quarantined')
                                                <li>
                                                    <form action="{{ route('manufacturer.batches.update-status', $batch->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="active">
                                                        <button type="submit" class="dropdown-item text-success">
                                                            <i class="bi bi-check-circle me-2"></i> Restore to Active
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-boxes fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                    <h6 class="fw-bold mb-1">No Finished Batches Found</h6>
                                    <p class="small mb-3">Register a finished medicine batch or execute a production run to generate trackable batches.</p>
                                    <a href="{{ route('manufacturer.batches.create') }}" class="btn btn-sm btn-teal">
                                        <i class="bi bi-plus-lg me-1"></i> Register New Batch
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($batches->hasPages())
                <div class="p-3 border-top" style="border-color: var(--smt-border) !important;">
                    {{ $batches->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- SET EXPIRY MODAL --}}
    <div class="modal fade" id="expiryModal" tabindex="-1" aria-labelledby="expiryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form id="expiryForm" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold" id="expiryModalLabel" style="color: var(--smt-text-dark);"><i class="bi bi-calendar-check text-teal me-1"></i> Set / Update Batch Expiry Date</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="p-2.5 mb-3 rounded-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                            <small class="text-muted d-block">Updating Expiry for Batch:</small>
                            <strong class="font-monospace" style="color: var(--smt-primary-teal);" id="modalBatchNo">BAT-XXXX</strong>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Expiry Date <span class="text-danger">*</span></label>
                            <input type="date" name="expiry_date" id="modalExpiryDate" class="form-control" required>
                            <small class="text-muted" style="font-size: 11px;">Must be after manufacturing date (<span id="modalMfgDate"></span>)</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Expiry Adjustment Reason / Study Notes</label>
                            <input type="text" name="expiry_reason" class="form-control" placeholder="e.g. Accelerated Stability Study Passed, Re-test cleared">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-teal">Save Expiry Date</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL INTERACTION SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const expiryModal = document.getElementById('expiryModal');
            if (expiryModal) {
                expiryModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const batchId = button.getAttribute('data-batch-id');
                    const batchNo = button.getAttribute('data-batch-no');
                    const currentExpiry = button.getAttribute('data-current-expiry');
                    const mfgDate = button.getAttribute('data-mfg-date');

                    const form = document.getElementById('expiryForm');
                    form.action = `/manufacturer/batches/${batchId}/set-expiry`;

                    document.getElementById('modalBatchNo').textContent = batchNo;
                    document.getElementById('modalExpiryDate').value = currentExpiry;
                    document.getElementById('modalMfgDate').textContent = mfgDate;
                });
            }
        });
    </script>

@endsection
