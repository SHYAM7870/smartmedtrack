@extends('layouts.distributor')

@section('title', 'Recall #' . $recall->recall_number . ' - Distributor Portal')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Header with Breadcrumb and Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('distributor.recalls.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fas fa-arrow-left me-1"></i> Back to Recalls
                </a>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 font-monospace fw-bold">
                    Recall Directive: <span class="text-danger font-monospace">{{ $recall->recall_number }}</span>
                </span>
            </div>
            <h1 class="h3 fw-bold text-dark mb-0">Safety Directive & Quarantine Protocol</h1>
            <p class="text-muted small mb-0">Regulatory enforcement, reverse logistics chain, and immediate isolation monitoring</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if($inventory && $inventory->status !== 'recalled_quarantine' && $inventory->current_stock > 0)
                <button class="btn btn-danger shadow-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#quarantineModal">
                    <i class="fas fa-lock me-1"></i> Quarantine Warehouse Stock Now
                </button>
            @endif
            <button class="btn btn-warning shadow-sm rounded-pill px-3 text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#pharmacyReturnModal">
                <i class="fas fa-undo me-1"></i> Intake Pharmacy Return
            </button>
            @if($inventory && $inventory->current_stock > 0)
                <button class="btn btn-teal shadow-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#returnToMfrModal">
                    <i class="fas fa-truck-loading me-1"></i> Return Stock to Manufacturer
                </button>
            @endif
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

    <div class="row g-4">
        <!-- Main Details Left Column -->
        <div class="col-lg-8">
            <!-- Recall Notice Overview Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center" style="border-left: 4px solid #C2413B !important;">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-tile-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                        </div>
                        <h6 class="m-0 fw-bold text-danger">Safety Notice & Directive</h6>
                    </div>
                    @if($recall->recall_class === 'class_1')
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 rounded-pill"><i class="fas fa-biohazard me-1"></i> Class I - Critical Hazard</span>
                    @elseif($recall->recall_class === 'class_2')
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1 rounded-pill"><i class="fas fa-exclamation-circle me-1"></i> Class II - Moderate Risk</span>
                    @else
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-1 rounded-pill"><i class="fas fa-info-circle me-1"></i> Class III - Minor Defect</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <h4 class="fw-bold text-dark mb-2">{{ $recall->title }}</h4>
                    <p class="text-muted mb-4 fs-6">{{ $recall->reason_description }}</p>

                    <div class="alert bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-3 d-flex align-items-start gap-3 p-3 mb-4">
                        <i class="fas fa-shield-virus fa-2x text-warning mt-1"></i>
                        <div>
                            <strong class="d-block text-dark mb-1">Distributor / Pharmacy Mandatory Action:</strong>
                            <span class="text-secondary small">{{ $recall->action_required ?: 'Immediately cease distribution, quarantine all existing warehouse stock in secure holding, and accept returns from downstream pharmacies.' }}</span>
                        </div>
                    </div>

                    <div class="row g-3 p-3 bg-light rounded-3 border">
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Medicine Name</span>
                            <span class="fw-bold text-dark fs-5">{{ $recall->product->name ?? $recall->product->product_name ?? 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Recalled Batch Number</span>
                            <span class="badge bg-secondary font-monospace fs-6 px-3 py-1">{{ $recall->batch->batch_number ?? 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Category / Reason</span>
                            <span class="badge bg-white text-dark border fs-6 px-2 py-1">{{ ucwords(str_replace('_', ' ', $recall->recall_reason_category)) }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Recall Initiation Date</span>
                            <span class="fw-semibold text-dark">{{ $recall->initiated_at ? $recall->initiated_at->format('M d, Y H:i') : $recall->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Downstream Returns Logged by Distributor -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="fas fa-truck-loading text-primary"></i>
                        </div>
                        <h6 class="m-0 fw-bold text-dark">Recalled Stock Ingested from Pharmacies</h6>
                    </div>
                    <button class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-medium" data-bs-toggle="modal" data-bs-target="#pharmacyReturnModal">
                        <i class="fas fa-plus me-1"></i> Ingest Pharmacy Return
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Ref #</th>
                                    <th>Pharmacy / Facility</th>
                                    <th>Quantity</th>
                                    <th>Lot Condition</th>
                                    <th>Disposition</th>
                                    <th class="pe-4">Date Logged</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recall->returns as $ret)
                                    <tr>
                                        <td class="ps-4 font-monospace fw-bold text-primary">{{ $ret->return_reference }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $ret->source_name }}</div>
                                            <small class="text-muted">{{ $ret->source_location }}</small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border px-2 py-1 fs-6">{{ number_format($ret->quantity_returned) }}</span></td>
                                        <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">{{ ucwords(str_replace('_', ' ', $ret->lot_condition)) }}</span></td>
                                        <td><span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="fas fa-lock me-1"></i> {{ ucwords(str_replace('_', ' ', $ret->disposition_status)) }}</span></td>
                                        <td class="pe-4"><small class="text-muted">{{ $ret->created_at->format('M d, Y H:i') }}</small></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fas fa-box-open fa-3x mb-3 text-secondary opacity-50"></i>
                                            <p class="mb-0 fw-medium">No downstream pharmacy returns logged for this recall yet.</p>
                                            <small class="text-muted">Use the action button above to log return intake from health facilities.</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Right Column -->
        <div class="col-lg-4">
            <!-- Warehouse Holding Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="border-top: 4px solid {{ $inventory && $inventory->status === 'recalled_quarantine' ? '#C2413B' : ($inventory ? '#B7791F' : '#15803D') }} !important;">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fas fa-warehouse text-secondary"></i>
                        <span>Your Warehouse Exposure</span>
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($inventory)
                        <div class="p-3 bg-light rounded-3 mb-3 border">
                            <span class="text-muted small d-block mb-1">Stock on Hand:</span>
                            <div class="fw-bold fs-3 text-dark">{{ number_format($inventory->current_stock) }} units</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small">Current Status:</span>
                            @if($inventory->status === 'recalled_quarantine')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-6"><i class="fas fa-lock me-1"></i> Quarantined Vault</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-6"><i class="fas fa-exclamation-triangle me-1"></i> Active in Stock (Quarantine Req.)</span>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-muted small">Location:</span>
                            <span class="fw-semibold text-dark font-monospace">{{ $inventory->storage_location }}</span>
                        </div>

                        <div class="d-grid gap-2">
                            @if($inventory->status !== 'recalled_quarantine' && $inventory->current_stock > 0)
                                <button class="btn btn-danger rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#quarantineModal">
                                    <i class="fas fa-lock me-1"></i> Lock & Quarantine Stock
                                </button>
                            @else
                                <div class="alert alert-success py-2 small mb-0 text-center rounded-pill border-0 shadow-none">
                                    <i class="fas fa-check-circle me-1"></i> Inventory safely locked in quarantine vault.
                                </div>
                            @endif

                            @if($inventory->current_stock > 0)
                                <button class="btn btn-outline-teal rounded-pill" data-bs-toggle="modal" data-bs-target="#returnToMfrModal">
                                    <i class="fas fa-truck-loading me-1"></i> Ship Back to Manufacturer
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h6 class="fw-bold text-dark">Zero Stock On Hand</h6>
                            <p class="small text-muted mb-0">Your warehouse has no registered inventory holding for Batch {{ $recall->batch->batch_number ?? '' }}.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Manufacturer Details Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fas fa-industry text-secondary"></i> Origin Manufacturer
                    </h6>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-1">{{ $recall->manufacturer->name ?? 'Manufacturer' }}</h5>
                    <p class="text-muted small mb-3"><i class="fas fa-envelope me-1"></i> {{ $recall->manufacturer->email ?? 'N/A' }}</p>
                    <hr class="my-3">
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total System Affected:</span>
                            <span class="fw-semibold text-dark">{{ number_format($recall->affected_quantity) }} units</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Quarantined:</span>
                            <span class="fw-semibold text-danger">{{ number_format($recall->quarantined_quantity) }} units</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Returned:</span>
                            <span class="fw-semibold text-success">{{ number_format($recall->returned_quantity) }} units</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Quarantine Warehouse Stock -->
@if($inventory)
<div class="modal fade" id="quarantineModal" tabindex="-1" aria-labelledby="quarantineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('distributor.recalls.quarantine', $recall->id) }}">
            @csrf
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-danger text-white py-3 px-4 border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold" id="quarantineModalLabel">
                        <i class="fas fa-lock me-2"></i> Quarantine Warehouse Stock
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-dark mb-3">
                        You are about to lock <strong>{{ number_format($inventory->current_stock) }} units</strong> of batch 
                        <span class="badge bg-secondary font-monospace">{{ $recall->batch->batch_number ?? '' }}</span> into the secure quarantine vault.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Designated Quarantine Bay / Vault</label>
                        <input type="text" name="quarantine_location" class="form-control rounded-3" value="Quarantine Vault Bay Q-1 (Locked)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Compliance Notes</label>
                        <textarea name="quarantine_notes" class="form-control rounded-3" rows="2" placeholder="Physically tagged with red RECALLED tape..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="fas fa-lock me-1"></i> Confirm Immediate Quarantine
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Modal: Intake Pharmacy Return -->
<div class="modal fade" id="pharmacyReturnModal" tabindex="-1" aria-labelledby="pharmacyReturnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('distributor.recalls.pharmacy-return', $recall->id) }}">
            @csrf
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-warning text-dark py-3 px-4 border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold" id="pharmacyReturnModalLabel">
                        <i class="fas fa-undo me-2"></i> Ingest Pharmacy / Hospital Recalled Return
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Returning Pharmacy / Hospital Name <span class="text-danger">*</span></label>
                        <input type="text" name="pharmacy_name" class="form-control rounded-3" placeholder="e.g. St. Jude Memorial Care Pharmacy" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Facility Location / Address</label>
                        <input type="text" name="pharmacy_location" class="form-control rounded-3" placeholder="City / Branch dock">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark">Quantity Returned <span class="text-danger">*</span></label>
                            <input type="number" name="quantity_returned" class="form-control rounded-3" min="1" required placeholder="Units count">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark">Package Condition <span class="text-danger">*</span></label>
                            <select name="lot_condition" class="form-select rounded-3" required>
                                <option value="sealed" selected>Sealed Box</option>
                                <option value="opened">Opened Package</option>
                                <option value="damaged">Damaged / Leaking</option>
                                <option value="expired">Expired</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Inspection & Seal Notes</label>
                        <textarea name="inspection_notes" class="form-control rounded-3" rows="2" placeholder="Condition verified by pharmacist dock receiving..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4 shadow-sm">
                        <i class="fas fa-save me-1"></i> Save Recalled Return
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Return to Manufacturer -->
@if($inventory && $inventory->current_stock > 0)
<div class="modal fade" id="returnToMfrModal" tabindex="-1" aria-labelledby="returnToMfrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('distributor.recalls.return-to-manufacturer', $recall->id) }}">
            @csrf
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-navy text-white py-3 px-4 border-0 rounded-top-4" style="background-color: #14243A;">
                    <h5 class="modal-title fw-bold" id="returnToMfrModalLabel">
                        <i class="fas fa-truck-loading me-2 text-teal"></i> Ship Recalled Stock to Manufacturer
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Quantity to Ship <span class="text-danger">*</span></label>
                        <input type="number" name="quantity_to_ship" class="form-control rounded-3" min="1" max="{{ $inventory->current_stock }}" value="{{ $inventory->current_stock }}" required>
                        <div class="form-text small">Max available in warehouse: {{ $inventory->current_stock }} units.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Carrier / Logistics Provider <span class="text-danger">*</span></label>
                        <input type="text" name="carrier_name" class="form-control rounded-3" value="SecurePharma Reverse Express" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Custom Tracking Code (Optional)</label>
                        <input type="text" name="tracking_code" class="form-control rounded-3" placeholder="Auto-generated if left blank">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Dispatch Notes</label>
                        <textarea name="shipping_notes" class="form-control rounded-3" rows="2" placeholder="Manifest details, hazardous seal tags..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="fas fa-paper-plane me-1"></i> Dispatch Reverse Shipment
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
