@extends('layouts.distributor')

@section('title', 'Manage Customer Returns (RMA) - Distributor Portal')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Header with Action -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">
                <i class="fas fa-undo-alt text-warning me-2"></i> Pharmacy & Customer Returns (RMA)
            </h1>
            <p class="text-muted small mb-0">Track returned batches, inspect quality, manage quarantine/destruction, or return to active inventory.</p>
        </div>
        <div>
            <button class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#newReturnModal">
                <i class="fas fa-plus-circle me-1"></i> Log New Return RMA
            </button>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-header">
                    <span class="kpi-title">Total Returns Logged</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-box-arrow-in-left"></i></div>
                </div>
                <div class="kpi-value text-warning">{{ $metrics['total_returns'] ?? 0 }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-pending"><i class="bi bi-receipt me-1"></i> Logged Inflow</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Under QA Inspection</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-search"></i></div>
                </div>
                <div class="kpi-value">{{ $metrics['pending_inspection'] ?? 0 }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-review"><i class="bi bi-hourglass-split me-1"></i> Pending Verification</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Restocked into Stock</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-check2-circle"></i></div>
                </div>
                <div class="kpi-value text-teal">{{ $metrics['restocked'] ?? 0 }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-box-seam me-1"></i> Available Inventory</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-red">
                <div class="kpi-header">
                    <span class="kpi-title">Quarantined / Destroyed</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-shield-x"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ $metrics['quarantined_destroyed'] ?? 0 }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-suspended"><i class="bi bi-slash-circle me-1"></i> Isolated Hazardous</span>
                </div>
            </div>
        </div>
    </div>

    @if(session('success_message'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-lg me-2 text-success"></i>
                <div class="fw-medium">{{ session('success_message') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error_message'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg me-2 text-danger"></i>
                <div class="fw-medium">{{ session('error_message') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Returns Table Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="fas fa-list-alt text-primary"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Logged Returns & RMA Pipeline</h5>
                    <small class="text-muted">Inspect received items, assess conditions, and apply disposition decisions</small>
                </div>
            </div>
            <form method="GET" action="{{ route('distributor.returns.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 240px;">
                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Search RMA, Client..." value="{{ request('search') }}">
                </div>
                <select name="disposition" class="form-select form-select-sm rounded-pill px-3" style="width: 170px;" onchange="this.form.submit()">
                    <option value="">All Dispositions</option>
                    <option value="pending_inspection" {{ request('disposition') == 'pending_inspection' ? 'selected' : '' }}>Pending Inspection</option>
                    <option value="restocked_inventory" {{ request('disposition') == 'restocked_inventory' ? 'selected' : '' }}>Restocked</option>
                    <option value="quarantined_vault" {{ request('disposition') == 'quarantined_vault' ? 'selected' : '' }}>Quarantined Vault</option>
                    <option value="scheduled_destruction" {{ request('disposition') == 'scheduled_destruction' ? 'selected' : '' }}>Scheduled Destruction</option>
                    <option value="returned_to_manufacturer" {{ request('disposition') == 'returned_to_manufacturer' ? 'selected' : '' }}>Returned to Manufacturer</option>
                </select>
                @if(request('disposition') || request('search'))
                    <a href="{{ route('distributor.returns.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">RMA #</th>
                            <th>Product & Batch</th>
                            <th>Client / Facility</th>
                            <th>Qty</th>
                            <th>Reason</th>
                            <th>Condition</th>
                            <th>Disposition</th>
                            <th>Received At</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $return)
                            <tr>
                                <td class="ps-4 fw-bold font-monospace text-teal">
                                    <a href="{{ route('distributor.returns.show', $return->id) }}" class="text-teal text-decoration-none">
                                        {{ $return->return_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $return->item_name }}</div>
                                    <small class="text-muted">Batch: <span class="badge bg-secondary-subtle text-muted font-monospace">{{ $return->batch_number }}</span></small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $return->client_name }}</div>
                                    <small class="badge bg-light text-dark border">{{ ucfirst($return->source_type) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fs-6">{{ number_format($return->quantity_returned) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-semibold">{{ ucwords(str_replace('_', ' ', $return->return_reason)) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-semibold">{{ ucwords(str_replace('_', ' ', $return->condition)) }}</span>
                                </td>
                                <td>
                                    @if($return->disposition === 'pending_inspection')
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-clock me-1"></i> Inspection Required</span>
                                    @elseif($return->disposition === 'restocked_inventory')
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-check-circle me-1"></i> Restocked</span>
                                    @elseif($return->disposition === 'quarantined_vault')
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-shield-alt me-1"></i> Quarantined</span>
                                    @elseif($return->disposition === 'scheduled_destruction')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-trash-alt me-1"></i> Destruction</span>
                                    @elseif($return->disposition === 'returned_to_manufacturer')
                                        <span class="badge bg-secondary-subtle text-dark px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-arrow-left me-1"></i> Returned to Mfr</span>
                                    @else
                                        <span class="badge bg-light text-dark">{{ $return->disposition }}</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $return->received_at ? $return->received_at->format('M d, Y H:i') : $return->created_at->format('M d, Y') }}</small>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('distributor.returns.show', $return->id) }}" class="btn btn-sm btn-outline-teal rounded-pill px-3">
                                        <i class="fas fa-eye me-1"></i> View / QA
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-undo fa-3x mb-3 text-secondary opacity-50"></i>
                                    <p class="mb-0 fw-medium text-dark">No returns or RMA requests found matching criteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($returns->hasPages())
            <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal: Log New Return RMA -->
<div class="modal fade" id="newReturnModal" tabindex="-1" aria-labelledby="newReturnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('distributor.returns.store') }}">
            @csrf
            <div class="modal-content border-0 shadow-lg rounded-4 text-start">
                <div class="modal-header bg-navy text-white py-3 px-4 border-0 rounded-top-4" style="background-color: #14243A;">
                    <h5 class="modal-title fw-bold" id="newReturnModalLabel">
                        <i class="fas fa-undo-alt me-2 text-teal"></i> Log New Pharmacy / Client Return (RMA)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Client / Facility Source <span class="text-danger">*</span></label>
                            <select name="source_type" class="form-select rounded-3" required>
                                <option value="pharmacy" selected>Community Pharmacy</option>
                                <option value="hospital">Hospital / Clinic</option>
                                <option value="recall_mandate">Regulatory Recall Mandate</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Client / Pharmacy Name <span class="text-danger">*</span></label>
                            <input type="text" name="client_name" class="form-control rounded-3" placeholder="e.g. City Central Care Pharmacy" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Select Inventory Item (Optional)</label>
                            <select name="inventory_id" class="form-select rounded-3" id="inventory_select">
                                <option value="">-- Choose Existing Warehouse Item (Optional) --</option>
                                @foreach($inventories as $inv)
                                    <option value="{{ $inv->id }}" data-name="{{ $inv->item_name }}" data-batch="{{ $inv->batch_number }}">
                                        {{ $inv->item_name }} (Batch: {{ $inv->batch_number }}) - Stock: {{ $inv->current_stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Linked Pharmacy Order (Optional)</label>
                            <select name="pharmacy_order_id" class="form-select rounded-3">
                                <option value="">-- None / Standalone RMA --</option>
                                @foreach($orders as $ord)
                                    <option value="{{ $ord->id }}">{{ $ord->order_number }} - {{ $ord->pharmacy_name }} ({{ $ord->status }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Medicine / Item Name <span class="text-danger">*</span></label>
                            <input type="text" name="item_name" id="item_name_input" class="form-control rounded-3" placeholder="e.g. Amoxicillin 500mg" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Batch Number <span class="text-danger">*</span></label>
                            <input type="text" name="batch_number" id="batch_number_input" class="form-control rounded-3 font-monospace" placeholder="e.g. BATCH-2026-X1" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Quantity Returned <span class="text-danger">*</span></label>
                            <input type="number" name="quantity_returned" class="form-control rounded-3" min="1" required placeholder="Units count">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Physical Condition <span class="text-danger">*</span></label>
                            <select name="condition" class="form-select rounded-3" required>
                                <option value="unopened_salable" selected>Unopened & Salable</option>
                                <option value="damaged_outer">Damaged Outer Box</option>
                                <option value="broken_seal">Broken / Opened Seal</option>
                                <option value="quarantined">Quarantined / Defective</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Initial Disposition <span class="text-danger">*</span></label>
                            <select name="disposition" class="form-select rounded-3" required>
                                <option value="pending_inspection" selected>Pending QA Inspection</option>
                                <option value="restocked_inventory">Restock into Inventory</option>
                                <option value="quarantined_vault">Hold in Quarantine Vault</option>
                                <option value="scheduled_destruction">Scheduled Destruction</option>
                                <option value="returned_to_manufacturer">Return to Manufacturer</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Reason for Return <span class="text-danger">*</span></label>
                            <select name="return_reason" class="form-select rounded-3" required>
                                <option value="wrong_item">Wrong Item Shipped / Overdelivery</option>
                                <option value="damaged_in_transit">Damaged in Transit</option>
                                <option value="expired_stock">Expired Stock</option>
                                <option value="customer_returned">Customer / Patient Returned</option>
                                <option value="regulatory_recall">Regulatory Recall Mandate</option>
                                <option value="near_expiry_exchange">Near-Expiry Stock Exchange</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Refund / Credit Amount ($)</label>
                            <input type="number" step="0.01" name="refund_amount" class="form-control rounded-3" placeholder="0.00">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">Inspection / Intake Notes</label>
                            <textarea name="inspection_notes" class="form-control rounded-3" rows="2" placeholder="Details regarding batch integrity, courier tracking, temperature compliance..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="fas fa-save me-1"></i> Register RMA Return
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('inventory_select');
    if (select) {
        select.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.name) {
                document.getElementById('item_name_input').value = opt.dataset.name;
                document.getElementById('batch_number_input').value = opt.dataset.batch;
            }
        });
    }
});
</script>
@endsection
