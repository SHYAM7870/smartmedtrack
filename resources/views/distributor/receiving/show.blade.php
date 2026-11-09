@extends('layouts.distributor')

@section('title', 'Shipment Consignment ' . $shipment->tracking_number . ' | SmartMedTrack')
@section('page-title', 'Shipment Intake Details: ' . $shipment->tracking_number)
@section('page-subtitle', 'Full Chain-of-Custody, Physical Verifications, Sensor Readings & Batch Lineage')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <!-- TOP ACTION BAR -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                <a href="{{ route('distributor.receiving.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Back to Incoming Shipments
                </a>

                <div class="d-flex flex-wrap gap-2">
                    @if ($shipment->receiving_status === 'accepted')
                        <span class="badge badge-soft-teal px-3 py-2 rounded-pill fs-6 fw-semibold">
                            <i class="bi bi-check-circle-fill me-1"></i> Stock Accepted &amp; Available
                        </span>
                    @elseif ($shipment->receiving_status === 'issue_reported')
                        <span class="badge badge-soft-danger px-3 py-2 rounded-pill fs-6 fw-semibold">
                            <i class="bi bi-exclamation-octagon-fill me-1"></i> Discrepancy Active (Under Regulatory Review)
                        </span>
                    @else
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#detailCheckQtyModal">
                            <i class="bi bi-calculator me-1"></i> Verify Count
                        </button>
                        <button type="button" class="btn btn-outline-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#detailIssueModal">
                            <i class="bi bi-flag me-1"></i> Report Issue
                        </button>
                        <button type="button" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#detailAcceptModal">
                            <i class="bi bi-check2-circle me-1"></i> Accept Shipment
                        </button>
                    @endif
                </div>
            </div>

            <!-- CONSIGNMENT SPECS & STATUS -->
            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div>
                                <span class="badge bg-secondary-subtle text-muted text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.8px;">Consignment Track ID</span>
                                <h4 class="fw-bold text-teal font-monospace mb-0">{{ $shipment->tracking_number }}</h4>
                            </div>
                            <div class="text-end">
                                <span class="badge badge-soft-teal px-3 py-1.5 rounded-pill fw-bold text-uppercase">
                                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                                </span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Pharmaceutical Product</label>
                                <span class="fw-bold text-dark fs-5">{{ $shipment->product_name }}</span>
                            </div>

                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Manufacturer Batch Number</label>
                                <span class="fw-bold font-monospace text-primary fs-6">{{ $shipment->batch->batch_number ?? 'UNASSIGNED' }}</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Manifest Expected Quantity</label>
                                <span class="fw-bold text-dark">{{ number_format($shipment->quantity) }} units</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Physical Count Received</label>
                                <span class="fw-bold {{ $shipment->received_quantity !== null ? ($shipment->received_quantity == $shipment->quantity ? 'text-success' : 'text-warning') : 'text-muted' }}">
                                    {{ $shipment->received_quantity !== null ? number_format($shipment->received_quantity) . ' units' : 'Pending Physical Count' }}
                                </span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Receiving Custody Status</label>
                                <span class="fw-bold text-dark text-capitalize">
                                    {{ $shipment->receiving_status === 'pending' ? 'Inbound Pending' : str_replace('_', ' ', $shipment->receiving_status) }}
                                </span>
                            </div>
                        </div>

                        @if ($shipment->issue_description)
                            <div class="alert bg-danger-subtle text-danger border border-danger-subtle rounded-3 mt-4 mb-0 p-3">
                                <div class="fw-bold d-flex align-items-center gap-2 mb-1">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    Flagged Issue: {{ ucwords(str_replace('_', ' ', $shipment->issue_type)) }}
                                </div>
                                <p class="small mb-0">{{ $shipment->issue_description }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- ROUTING & ADDRESSES -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="icon-tile-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">Logistics Transit Chain</h6>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-uppercase text-muted fw-bold" style="font-size: 10px;">Origin (Manufacturer Factory)</small>
                                    <div class="fw-bold text-dark mt-1">{{ $shipment->sender->name ?? 'Manufacturer Origin' }}</div>
                                    <p class="small text-muted mb-0 mt-1">{{ $shipment->origin_address }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-uppercase text-muted fw-bold" style="font-size: 10px;">Destination (Distributor Warehouse)</small>
                                    <div class="fw-bold text-dark mt-1">{{ $shipment->receiver->name ?? $shipment->receiver_name }}</div>
                                    <p class="small text-muted mb-0 mt-1">{{ $shipment->destination_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- SENSOR & TIMESTAMPS -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="icon-tile-teal rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-broadcast-pin text-teal"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">Telemetry &amp; Timestamps</h6>
                        </div>

                        <ul class="list-unstyled mb-0">
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted small">Dispatched At:</span>
                                <span class="fw-semibold small text-dark">{{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, Y H:i') : 'N/A' }}</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted small">Estimated Delivery:</span>
                                <span class="fw-semibold small text-dark">{{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('M d, Y') : 'N/A' }}</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted small">Intake Accepted:</span>
                                <span class="fw-semibold small text-dark">{{ $shipment->received_at ? $shipment->received_at->format('M d, Y H:i') : 'Pending' }}</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted small">Intake Officer:</span>
                                <span class="fw-semibold small text-dark">{{ $shipment->receivedByUser->name ?? 'Pending' }}</span>
                            </li>
                            <li class="d-flex justify-content-between py-2">
                                <span class="text-muted small">Cold-Chain Logger:</span>
                                @if ($shipment->temperature_alert)
                                    <span class="badge bg-danger rounded-pill px-2.5 py-1">Breach Detected (&gt; 8°C)</span>
                                @else
                                    <span class="badge bg-success rounded-pill px-2.5 py-1">Nominal (+4.2°C)</span>
                                @endif
                            </li>
                        </ul>
                    </div>

                    <!-- BATCH COMPLIANCE SPECS -->
                    @if ($shipment->batch)
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-patch-check-fill text-primary"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-0">Batch Verification</h6>
                            </div>
                            <div class="small">
                                <div class="mb-2"><strong>GTIN:</strong> <span class="font-monospace text-muted">{{ $shipment->batch->gtin ?? '08901234567890' }}</span></div>
                                <div class="mb-2"><strong>Mfg Date:</strong> <span class="text-muted">{{ $shipment->batch->manufacturing_date ? $shipment->batch->manufacturing_date->format('M d, Y') : 'N/A' }}</span></div>
                                <div class="mb-2"><strong>Expiry Date:</strong> <span class="text-muted">{{ $shipment->batch->expiry_date ? $shipment->batch->expiry_date->format('M d, Y') : 'N/A' }}</span></div>
                                <div><strong>Batch Status:</strong> <span class="badge bg-teal-subtle text-teal rounded-pill px-2.5 py-1">{{ ucfirst($shipment->batch->status) }}</span></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- MODALS FOR SHOW PAGE -->
            <div class="modal fade" id="detailCheckQtyModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        <form method="POST" action="{{ route('distributor.receiving.check-quantity', $shipment->id) }}">
                            @csrf
                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                <h6 class="modal-title fw-bold text-dark"><i class="bi bi-calculator text-primary me-2"></i>Count Verification</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Physical Units Counted</label>
                                    <input type="number" name="received_quantity" class="form-control rounded-3" value="{{ $shipment->received_quantity ?? $shipment->quantity }}" required min="0">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Verification Notes</label>
                                    <textarea name="verification_notes" rows="2" class="form-control rounded-3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">Confirm Count</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="detailAcceptModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        <form method="POST" action="{{ route('distributor.receiving.accept', $shipment->id) }}">
                            @csrf
                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                <h6 class="modal-title fw-bold text-dark"><i class="bi bi-shield-check text-success me-2"></i>Accept Consignment</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Storage Bay / Vault</label>
                                    <input type="text" name="storage_section" class="form-control rounded-3" value="Main Logistics Cold Bay 1">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Notes</label>
                                    <textarea name="acceptance_notes" rows="2" class="form-control rounded-3" placeholder="Intake condition notes"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">Accept &amp; Stock</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="detailIssueModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        <form method="POST" action="{{ route('distributor.receiving.report-issue', $shipment->id) }}">
                            @csrf
                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                <h6 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Report Shipment Discrepancy</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Discrepancy Category</label>
                                    <select name="issue_type" class="form-select rounded-3" required>
                                        <option value="damaged_packaging">Damaged Packaging / Crushed Cartons</option>
                                        <option value="quantity_mismatch">Quantity Discrepancy / Shortage</option>
                                        <option value="seal_broken">Tampered or Broken Security Seals</option>
                                        <option value="temperature_violation">Cold-Chain Temperature Excursion</option>
                                        <option value="wrong_product">Wrong SKU / Incorrect Product</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Severity</label>
                                    <select name="severity" class="form-select rounded-3" required>
                                        <option value="high">High</option>
                                        <option value="critical">Critical</option>
                                        <option value="medium">Medium</option>
                                        <option value="low">Low</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Issue Description</label>
                                    <textarea name="issue_description" rows="3" class="form-control rounded-3" required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">File Report</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
