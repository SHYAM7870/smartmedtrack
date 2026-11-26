@extends('layouts.pharmacy')

@section('title', 'Medicine Returns — SmartMedTrack')
@section('page-title', 'Medicine Returns & Reverse Logistics')
@section('page-subtitle', 'Initiate product returns to distributors for damaged, near-expiry, or recalled stock')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Returns</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-arrow-return-left"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalReturnsCount) }}</h3>
                <small class="text-muted">Return Requests</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Pending Distributor Review</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-warning">{{ number_format($pendingReturnsCount) }}</h3>
                <small class="text-muted">Under RMA Processing</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Approved / Completed</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-check2-all"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-success">{{ number_format($completedReturnsCount) }}</h3>
                <small class="text-muted">Credit Notes Issued</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Credit / Refund</span>
                    <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <h3 class="kpi-value">${{ number_format($totalRefundAmount, 2) }}</h3>
                <small class="text-muted">Reclaimed Capital</small>
            </div>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Return Requisitions Registry</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Track returns filed with distributors, damaged stock write-offs, and refund status.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-teal" data-bs-toggle="modal" data-bs-target="#initiateReturnModal">
                        <i class="bi bi-plus-lg me-1"></i> Initiate Return Requisition
                    </button>
                </div>
            </div>

            <!-- FILTERS -->
            <form action="{{ route('pharmacy.returns.index') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search RMA return #, medicine name, or batch..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-teal px-3">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('pharmacy.returns.index') }}" class="btn btn-outline-secondary px-3">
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
                            <th>Return RMA #</th>
                            <th>Medicine & Batch</th>
                            <th>Target Distributor</th>
                            <th>Quantity</th>
                            <th>Reason</th>
                            <th>Refund Estimate</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($returns as $ret)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $ret->return_number }}</div>
                                    <small class="text-muted">{{ $ret->created_at->format('M d, Y &bull; H:i') }}</small>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $ret->item_name }}</div>
                                    <span class="badge badge-soft-slate fw-mono">{{ $ret->batch_number }}</span>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $ret->distributor->name ?? 'Distributor Center' }}</div>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ number_format($ret->quantity_returned) }}</span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    <span class="badge badge-soft-warning text-capitalize">{{ str_replace('_', ' ', $ret->return_reason) }}</span>
                                </td>
                                <td>
                                    @if ($ret->refund_amount)
                                        <span class="fw-bold text-success">${{ number_format($ret->refund_amount, 2) }}</span>
                                    @else
                                        <span class="text-muted">TBD</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($ret->status === 'approved')
                                        <span class="badge badge-soft-success"><i class="bi bi-check-circle me-1"></i> Approved</span>
                                    @elseif ($ret->status === 'completed')
                                        <span class="badge badge-soft-teal"><i class="bi bi-check2-all me-1"></i> Completed</span>
                                    @elseif ($ret->status === 'pending')
                                        <span class="badge badge-soft-warning"><i class="bi bi-hourglass me-1"></i> Pending</span>
                                    @elseif ($ret->status === 'rejected')
                                        <span class="badge badge-soft-danger"><i class="bi bi-x-circle me-1"></i> Rejected</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ ucfirst($ret->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-arrow-return-left fs-1 d-block mb-2 opacity-50"></i>
                                    <h6 class="fw-bold">No Returns Recorded</h6>
                                    <p class="mb-3" style="font-size: 0.85rem;">All stock remains in active distribution or sale.</p>
                                    <button type="button" class="btn btn-teal btn-sm" data-bs-toggle="modal" data-bs-target="#initiateReturnModal">
                                        <i class="bi bi-plus-lg me-1"></i> Initiate Return
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($returns->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $returns->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- INITIATE RETURN MODAL -->
<div class="modal fade" id="initiateReturnModal" tabindex="-1" aria-labelledby="initiateReturnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title fw-bold" id="initiateReturnModalLabel">
                    <i class="bi bi-arrow-return-left me-1.5" style="color: var(--smt-teal);"></i> Initiate Medicine Return Requisition
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pharmacy.returns.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Select In-Stock Medicine to Return <span class="text-danger">*</span></label>
                            <select name="pharmacy_inventory_id" class="form-select" required onchange="setReturnMax(this)">
                                <option value="">Choose item from dispensary stock...</option>
                                @foreach ($availableInventory as $inv)
                                    <option value="{{ $inv->id }}" data-stock="{{ $inv->current_stock }}" data-distributor="{{ $inv->distributor_id }}">
                                        {{ $inv->item_name }} (Batch: {{ $inv->batch_number }} | In Stock: {{ $inv->current_stock }} units)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Quantity to Return <span class="text-danger">*</span></label>
                            <input type="number" id="returnQtyInput" name="quantity_returned" class="form-control" min="1" value="1" required>
                            <small class="text-muted" id="returnStockHelp">Units will be deducted immediately from active stock.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Return Reason <span class="text-danger">*</span></label>
                            <select name="return_reason" class="form-select" required>
                                <option value="near_expiry">Near Expiry / Shelf-Life Reached</option>
                                <option value="expired">Expired Stock</option>
                                <option value="damaged">Damaged Packaging / Compromised Container</option>
                                <option value="recalled">Official Recall Notice</option>
                                <option value="overstock">Overstocked / Slow Moving Item</option>
                                <option value="wrong_item">Incorrect Item Delivered</option>
                                <option value="other">Other Clinical Reason</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Target Distributor</label>
                            <select id="returnDistributorSelect" name="distributor_id" class="form-select">
                                <option value="">Original Source Distributor</option>
                                @foreach ($distributors as $dist)
                                    <option value="{{ $dist->id }}">{{ $dist->name }} ({{ $dist->distributorProfile->company_name ?? 'Hub' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Reason Details & Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Provide additional context for distributor credit assessment..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal px-4">
                        <i class="bi bi-send me-1"></i> Submit Return Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function setReturnMax(select) {
        if (!select.value) return;
        const opt = select.options[select.selectedIndex];
        const stock = opt.getAttribute('data-stock');
        const distId = opt.getAttribute('data-distributor');

        const qtyInput = document.getElementById('returnQtyInput');
        qtyInput.max = stock;
        document.getElementById('returnStockHelp').textContent = `Maximum returnable quantity: ${stock} units.`;

        if (distId) {
            const distSelect = document.getElementById('returnDistributorSelect');
            distSelect.value = distId;
        }
    }
</script>
@endpush
@endsection
