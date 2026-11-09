@extends('layouts.distributor')

@section('title', 'Return RMA #' . $returnItem->return_number . ' - Distributor Portal')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Header with Back button -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('distributor.returns.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fas fa-arrow-left me-1"></i> Back to Returns
                </a>
                <span class="badge bg-secondary-subtle text-muted border px-2.5 py-1 font-monospace fw-bold">
                    RMA: {{ $returnItem->return_number }}
                </span>
            </div>
            <h1 class="h3 mb-0 text-dark fw-bold">Customer Return & Disposition Dossier</h1>
            <p class="text-muted small mb-0">Managed under Reverse Logistics and Batch Disposition Tracking</p>
        </div>
        <div>
            <button class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#updateDispositionModal">
                <i class="fas fa-clipboard-check me-1"></i> Update Disposition & QA
            </button>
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
        <!-- Return Overview Left Column -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="fas fa-info-circle text-primary"></i>
                        </div>
                        <h6 class="m-0 fw-bold text-dark">Return Authorization Details</h6>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">RMA Tracking Number</span>
                            <span class="fw-bold fs-5 text-teal font-monospace">{{ $returnItem->return_number }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Current Disposition Status</span>
                            @if($returnItem->disposition === 'pending_inspection')
                                <span class="badge badge-soft-warning px-3 py-1.5 rounded-pill fs-6 fw-bold"><i class="fas fa-clock me-1"></i> Pending Inspection</span>
                            @elseif($returnItem->disposition === 'restocked_inventory')
                                <span class="badge badge-soft-teal px-3 py-1.5 rounded-pill fs-6 fw-bold"><i class="fas fa-check-circle me-1"></i> Restocked into Inventory</span>
                            @elseif($returnItem->disposition === 'quarantined_vault')
                                <span class="badge badge-soft-blue px-3 py-1.5 rounded-pill fs-6 fw-bold"><i class="fas fa-shield-alt me-1"></i> Quarantined in Vault</span>
                            @elseif($returnItem->disposition === 'scheduled_destruction')
                                <span class="badge badge-soft-danger px-3 py-1.5 rounded-pill fs-6 fw-bold"><i class="fas fa-trash-alt me-1"></i> Scheduled Destruction</span>
                            @elseif($returnItem->disposition === 'returned_to_manufacturer')
                                <span class="badge bg-secondary-subtle text-dark px-3 py-1.5 rounded-pill fs-6 fw-bold"><i class="fas fa-arrow-left me-1"></i> Returned to Manufacturer</span>
                            @else
                                <span class="badge bg-light text-dark fs-6">{{ $returnItem->disposition }}</span>
                            @endif
                        </div>

                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Medicine / Item</span>
                            <span class="fw-bold text-dark fs-5">{{ $returnItem->item_name }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Batch Number</span>
                            <span class="badge bg-secondary-subtle text-muted font-monospace fs-6 px-2.5 py-1">{{ $returnItem->batch_number }}</span>
                        </div>

                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Quantity Returned</span>
                            <span class="fw-bold fs-4 text-dark">{{ number_format($returnItem->quantity_returned) }}</span> units
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Physical Condition</span>
                            <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fs-6 fw-semibold">{{ ucwords(str_replace('_', ' ', $returnItem->condition)) }}</span>
                        </div>

                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Return Reason</span>
                            <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fs-6 fw-semibold">{{ ucwords(str_replace('_', ' ', $returnItem->return_reason)) }}</span>
                        </div>

                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Refund / Credit Amount</span>
                            <span class="fw-bold text-success fs-5">${{ number_format($returnItem->refund_amount ?? 0, 2) }}</span>
                        </div>

                        <div class="col-12 mt-3">
                            <span class="text-muted small d-block mb-1">Intake & Inspection Notes</span>
                            <div class="p-3 bg-light rounded-3 border text-dark">
                                {{ $returnItem->inspection_notes ?: 'No specific inspection notes recorded.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Right Column -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fas fa-store text-secondary"></i> Origin Customer / Facility
                    </h6>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-1">{{ $returnItem->client_name }}</h5>
                    <span class="badge bg-light text-dark border mb-3">{{ ucfirst($returnItem->source_type) }}</span>
                    <hr class="my-3">
                    <div class="small d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Processed By:</span>
                            <span class="fw-semibold text-dark">{{ $returnItem->processedByUser->name ?? 'Staff' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Received Date:</span>
                            <span class="fw-semibold text-dark">{{ $returnItem->received_at ? $returnItem->received_at->format('M d, Y H:i') : $returnItem->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Last Updated:</span>
                            <span class="fw-semibold text-dark">{{ $returnItem->updated_at->format('M d, Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Update Disposition -->
<div class="modal fade" id="updateDispositionModal" tabindex="-1" aria-labelledby="updateDispositionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('distributor.returns.update-disposition', $returnItem->id) }}">
            @csrf
            <div class="modal-content border-0 shadow-lg rounded-4 text-start">
                <div class="modal-header bg-navy text-white py-3 px-4 border-0 rounded-top-4" style="background-color: #14243A;">
                    <h5 class="modal-title fw-bold" id="updateDispositionModalLabel">
                        <i class="fas fa-clipboard-check me-2 text-teal"></i> Update RMA Disposition
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Select New Disposition <span class="text-danger">*</span></label>
                        <select name="disposition" class="form-select rounded-3" required>
                            <option value="restocked_inventory" {{ $returnItem->disposition == 'restocked_inventory' ? 'selected' : '' }}>Restock into Active Inventory</option>
                            <option value="quarantined_vault" {{ $returnItem->disposition == 'quarantined_vault' ? 'selected' : '' }}>Hold in Quarantine Vault</option>
                            <option value="scheduled_destruction" {{ $returnItem->disposition == 'scheduled_destruction' ? 'selected' : '' }}>Scheduled Destruction / Scrapping</option>
                            <option value="returned_to_manufacturer" {{ $returnItem->disposition == 'returned_to_manufacturer' ? 'selected' : '' }}>Return to Manufacturer</option>
                        </select>
                        <div class="form-text small text-muted">
                            Restocking into inventory will automatically increment warehouse stock for the linked batch item.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Physical Condition <span class="text-danger">*</span></label>
                        <select name="condition" class="form-select rounded-3" required>
                            <option value="unopened_salable" {{ $returnItem->condition == 'unopened_salable' ? 'selected' : '' }}>Unopened & Salable</option>
                            <option value="damaged_outer" {{ $returnItem->condition == 'damaged_outer' ? 'selected' : '' }}>Damaged Outer Box</option>
                            <option value="broken_seal" {{ $returnItem->condition == 'broken_seal' ? 'selected' : '' }}>Broken / Opened Seal</option>
                            <option value="quarantined" {{ $returnItem->condition == 'quarantined' ? 'selected' : '' }}>Quarantined / Defective</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">QA Inspection Notes</label>
                        <textarea name="inspection_notes" class="form-control rounded-3" rows="3" placeholder="Enter findings, physical seal check, tamper-evident label check...">{{ $returnItem->inspection_notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="fas fa-check me-1"></i> Save Disposition
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
