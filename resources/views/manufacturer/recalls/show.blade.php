@extends('layouts.manufacturer')

@section('title', 'Recall Returns Dossier #' . $recall->recall_number . ' | SmartMedTrack')
@section('page-title', 'Recall Tracking & Stock Recovery Dossier')
@section('page-subtitle', 'Batch Recall Reference #' . $recall->recall_number . ' — Downstream Recovery Reconciliation')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <span class="smt-badge smt-badge-danger font-monospace fw-bold">{{ $recall->recall_number }}</span>
                <span class="text-muted small">•</span>
                <span class="small" style="color: var(--smt-text-muted);"><i class="bi bi-calendar3 me-1"></i> Initiated: {{ $recall->initiated_at ? $recall->initiated_at->format('d M, Y') : 'N/A' }}</span>
            </div>
            <h4 class="fw-bold mb-0" style="color: var(--smt-text-dark);">{{ $recall->product->product_name ?? 'Medicine' }}</h4>
            <small style="color: var(--smt-text-muted);">Batch Identifier: <strong class="font-monospace" style="color: var(--smt-primary-teal);">{{ $recall->batch->batch_number ?? 'N/A' }}</strong></small>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-danger fw-semibold" data-bs-toggle="modal" data-bs-target="#recordReturnModal">
                <i class="bi bi-box-arrow-in-down-left me-1"></i> Receive Returned Stock
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold" data-bs-toggle="modal" data-bs-target="#updateRecallStatusModal">
                <i class="bi bi-pencil-square me-1"></i> Update Status
            </button>
            <a href="{{ route('manufacturer.recalls.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Recalls
            </a>
        </div>
    </div>

    <!-- Main Reconciliation Card -->
    @php
        $recRate = $recall->recovery_percentage;
        $unreturned = max(0, $recall->affected_quantity - $recall->returned_quantity);
    @endphp
    <div class="smt-card mb-4 overflow-hidden">
        <div class="p-4 {{ $recall->status === 'completed' || $recall->status === 'closed' ? 'bg-success text-white' : ($recall->recall_class === 'class_1' ? 'bg-danger text-white' : 'bg-dark text-white') }}">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge bg-white text-dark fw-bold text-uppercase px-3 py-1">
                            {{ str_replace('_', ' ', strtoupper($recall->recall_class)) }}
                        </span>
                        <span class="badge bg-light text-dark fw-semibold px-3 py-1">
                            {{ ucwords(str_replace('_', ' ', $recall->recall_reason_category)) }}
                        </span>
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 text-uppercase">
                            Status: {{ str_replace('_', ' ', $recall->status) }}
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $recall->title }}</h3>
                    <p class="mb-0 opacity-75 small">
                        {{ $recall->reason_description }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="small opacity-75 text-uppercase fw-semibold">Stock Recovery Progress</div>
                    <div class="fs-2 fw-bold">{{ $recRate }}%</div>
                    <div class="small opacity-75">
                        {{ number_format($recall->returned_quantity) }} of {{ number_format($recall->affected_quantity) }} units recovered
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Bar Barometer -->
        <div class="p-3 border-top border-bottom" style="background: var(--smt-card-bg); border-color: var(--smt-card-border) !important;">
            <div class="d-flex justify-content-between small fw-semibold mb-1" style="color: var(--smt-text-muted);">
                <span>Recovered ({{ number_format($recall->returned_quantity) }} units)</span>
                <span>Remaining in Market ({{ number_format($unreturned) }} units)</span>
            </div>
            <div class="progress" style="height: 12px; background: rgba(148, 163, 184, 0.2);">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ min(100, $recRate) }}%" title="Recovered Stock"></div>
                <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ max(0, 100 - $recRate) }}%" title="In Circulation"></div>
            </div>
        </div>

        <!-- Metric Counter Badges -->
        <div class="row g-0 text-center" style="background: var(--smt-card-bg);">
            <div class="col-md-3 p-3 border-end" style="border-color: var(--smt-card-border) !important;">
                <div class="small text-uppercase fw-semibold" style="color: var(--smt-text-muted);">Total Affected Units</div>
                <div class="fs-4 fw-bold" style="color: var(--smt-text-dark);">{{ number_format($recall->affected_quantity) }}</div>
            </div>
            <div class="col-md-3 p-3 border-end" style="border-color: var(--smt-card-border) !important;">
                <div class="small text-uppercase fw-semibold" style="color: var(--smt-text-muted);">Total Received / Returned</div>
                <div class="fs-4 fw-bold text-success">{{ number_format($recall->returned_quantity) }}</div>
            </div>
            <div class="col-md-3 p-3 border-end" style="border-color: var(--smt-card-border) !important;">
                <div class="small text-uppercase fw-semibold" style="color: var(--smt-text-muted);">In Secure Quarantine</div>
                <div class="fs-4 fw-bold text-warning">{{ number_format($recall->quarantined_quantity) }}</div>
            </div>
            <div class="col-md-3 p-3">
                <div class="small text-uppercase fw-semibold" style="color: var(--smt-text-muted);">Incinerated / Destroyed</div>
                <div class="fs-4 fw-bold text-danger">{{ number_format($recall->destroyed_quantity) }}</div>
            </div>
        </div>
    </div>

    <!-- Returned Stock Intake Ledger -->
    <div class="smt-card mb-4">
        <div class="smt-card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-in-down-left fs-5 text-danger"></i>
                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Returned Stock Consignments & Disposition Log</h6>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#recordReturnModal">
                <i class="bi bi-plus-circle"></i> Log Inbound Return
            </button>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Return Ref #</th>
                            <th class="py-3">Source / Consignor</th>
                            <th class="py-3">Source Type</th>
                            <th class="py-3">Quantity</th>
                            <th class="py-3">Lot Condition</th>
                            <th class="py-3">Received Timestamp</th>
                            <th class="py-3">Officer</th>
                            <th class="py-3">Disposition</th>
                            <th class="text-end pe-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recall->returns as $returnItem)
                            <tr>
                                <td class="ps-4 py-3 font-monospace fw-bold" style="color: var(--smt-primary-teal);">
                                    {{ $returnItem->return_reference }}
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold" style="color: var(--smt-text-dark);">{{ $returnItem->source_name }}</div>
                                    @if($returnItem->source_location)
                                        <small style="color: var(--smt-text-muted);"><i class="bi bi-geo-alt"></i> {{ $returnItem->source_location }}</small>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge smt-badge-neutral text-uppercase" style="font-size: 10px;">
                                        {{ $returnItem->return_source_type }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-text-dark);">{{ number_format($returnItem->quantity_returned) }}</span> <small style="color: var(--smt-text-muted);">units</small>
                                </td>
                                <td class="py-3">
                                    @if($returnItem->lot_condition === 'sealed')
                                        <span class="smt-badge smt-badge-success">Sealed Original</span>
                                    @elseif($returnItem->lot_condition === 'opened')
                                        <span class="smt-badge smt-badge-warning">Opened / Partial</span>
                                    @elseif($returnItem->lot_condition === 'damaged')
                                        <span class="smt-badge smt-badge-danger">Damaged Packaging</span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">{{ ucfirst($returnItem->lot_condition) }}</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div style="color: var(--smt-text-dark);">{{ $returnItem->received_at ? $returnItem->received_at->format('d M, Y') : 'N/A' }}</div>
                                    <small style="color: var(--smt-text-muted);">{{ $returnItem->received_at ? $returnItem->received_at->format('h:i A') : '' }}</small>
                                </td>
                                <td class="py-3">
                                    <span style="color: var(--smt-text-dark);">{{ $returnItem->received_by_officer ?? 'QA Officer' }}</span>
                                </td>
                                <td class="py-3">
                                    @if($returnItem->disposition_status === 'received')
                                        <span class="smt-badge smt-badge-info">
                                            <i class="bi bi-inbox me-1"></i> Received
                                        </span>
                                    @elseif($returnItem->disposition_status === 'in_quarantine')
                                        <span class="smt-badge smt-badge-warning">
                                            <i class="bi bi-shield-lock me-1"></i> In Quarantine
                                        </span>
                                    @elseif($returnItem->disposition_status === 'destroyed')
                                        <span class="smt-badge smt-badge-danger">
                                            <i class="bi bi-fire me-1"></i> Destroyed / Incinerated
                                        </span>
                                    @elseif($returnItem->disposition_status === 'salvaged')
                                        <span class="smt-badge smt-badge-success">
                                            <i class="bi bi-check-circle me-1"></i> Salvaged
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="openDispositionModal({{ $returnItem->id }}, '{{ $returnItem->return_reference }}', '{{ $returnItem->disposition_status }}', '{{ addslashes($returnItem->inspection_notes ?? '') }}')">
                                        <i class="bi bi-sliders"></i> Disposition
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5" style="color: var(--smt-text-muted);">
                                    <i class="bi bi-box-seam fs-1 opacity-50 d-block mb-2"></i>
                                    <h6 style="color: var(--smt-text-dark);">No return shipments logged yet.</h6>
                                    <p class="small mb-3">Record returned medicine batches arriving from distributors, pharmacies, or hospitals.</p>
                                    <button type="button" class="btn btn-sm btn-danger text-white" data-bs-toggle="modal" data-bs-target="#recordReturnModal">
                                        <i class="bi bi-plus-circle me-1"></i> Record First Inbound Return
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal: Record Inbound Return -->
    <div class="modal fade" id="recordReturnModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger d-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-in-down-left"></i> Receive & Log Returned Batch Stock
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('manufacturer.recalls.returns.store', $recall->id) }}" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Return Manifest Reference <span class="text-danger">*</span></label>
                                <input type="text" name="return_reference" class="form-control font-monospace fw-bold" value="{{ old('return_reference', $suggestedReturnRef) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Consignor Source Type <span class="text-danger">*</span></label>
                                <select name="return_source_type" class="form-select" required>
                                    <option value="distributor">Regional Distributor</option>
                                    <option value="pharmacy">Retail / Hospital Pharmacy</option>
                                    <option value="hospital">Government / Private Hospital</option>
                                    <option value="customer">Patient / Consumer Return</option>
                                    <option value="direct">Direct Warehouse Quarantine</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Returning Entity / Sender Name <span class="text-danger">*</span></label>
                                <input type="text" name="source_name" class="form-control" placeholder="e.g. Apex Health Distribution Hub" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Facility / Location City</label>
                                <input type="text" name="source_location" class="form-control" placeholder="e.g. Mumbai Central Depot">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Quantity Returned (Units) <span class="text-danger">*</span></label>
                                <input type="number" name="quantity_returned" class="form-control fw-bold" min="1" max="{{ $unreturned > 0 ? $unreturned : 1000000 }}" placeholder="e.g. 250" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Lot Physical Condition <span class="text-danger">*</span></label>
                                <select name="lot_condition" class="form-select" required>
                                    <option value="sealed">Intact Sealed Packs</option>
                                    <option value="opened">Opened / Partial Blisters</option>
                                    <option value="damaged">Damaged Boxes</option>
                                    <option value="expired">Expired in Field</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Initial Disposition <span class="text-danger">*</span></label>
                                <select name="disposition_status" class="form-select fw-semibold" required>
                                    <option value="in_quarantine" selected>In Secure Quarantine</option>
                                    <option value="received">Dock Received (Pending QA)</option>
                                    <option value="destroyed">Designated for Destruction</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Receiving Officer Name <span class="text-danger">*</span></label>
                                <input type="text" name="received_by_officer" class="form-control fw-semibold" value="{{ Auth::user()->name }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Intake Timestamp <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="received_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Inspection & Tamper Notes</label>
                                <textarea name="inspection_notes" rows="2" class="form-control" placeholder="Verify physical integrity, batch seals, and barcode readability..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-danger text-white">
                            <i class="bi bi-check2-circle me-1"></i> Save Returned Stock Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Update Recall Overall Status -->
    <div class="modal fade" id="updateRecallStatusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-warning d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square"></i> Update Recall Lifecycle Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('manufacturer.recalls.update-status', $recall->id) }}" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Recall Incident Lifecycle Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select fw-semibold" required>
                                <option value="initiated" {{ $recall->status === 'initiated' ? 'selected' : '' }}>Initiated (Broadcast Out)</option>
                                <option value="in_progress" {{ $recall->status === 'in_progress' ? 'selected' : '' }}>In Progress (Reverse Recovery Active)</option>
                                <option value="quarantine_review" {{ $recall->status === 'quarantine_review' ? 'selected' : '' }}>Quarantine Inspection & Assay</option>
                                <option value="completed" {{ $recall->status === 'completed' ? 'selected' : '' }}>Completed & Reconciled (100% Target Met)</option>
                                <option value="closed" {{ $recall->status === 'closed' ? 'selected' : '' }}>Closed (Archived to National Authority)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status Update / Resolution Note</label>
                            <textarea name="status_note" rows="3" class="form-control" placeholder="Summarize recovery reconciliation milestones or final closure remarks..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-teal text-white">
                            <i class="bi bi-check2-circle me-1"></i> Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Update Return Lot Disposition -->
    <div class="modal fade" id="dispositionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" style="color: var(--smt-primary-teal);">
                        <i class="bi bi-sliders"></i> Update Return Disposition
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="dispositionForm" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small" style="color: var(--smt-text-muted);">Return Reference</label>
                            <div class="fw-bold font-monospace fs-6" id="disp_ref" style="color: var(--smt-text-dark);">-</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Select Disposition Action <span class="text-danger">*</span></label>
                            <select name="disposition_status" id="disp_status" class="form-select fw-semibold" required>
                                <option value="in_quarantine">Hold in Secure Quarantine Room</option>
                                <option value="destroyed">Witnessed Destruction / High-Temp Incineration</option>
                                <option value="received">Dock Received (Pending QA Clearance)</option>
                                <option value="salvaged">Salvaged (Reprocessing)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Inspection & Certificate of Destruction Notes</label>
                            <textarea name="inspection_notes" id="disp_notes" rows="3" class="form-control" placeholder="Enter disposal certificate ID or quarantine cage number..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-teal text-white">
                            <i class="bi bi-check2-circle me-1"></i> Save Disposition
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function openDispositionModal(returnId, ref, status, notes) {
        document.getElementById('disp_ref').innerText = ref;
        document.getElementById('disp_status').value = status;
        document.getElementById('disp_notes').value = notes;
        document.getElementById('dispositionForm').action = "/manufacturer/recalls/returns/" + returnId + "/disposition";
        
        var modal = new bootstrap.Modal(document.getElementById('dispositionModal'));
        modal.show();
    }
    </script>
@endsection
