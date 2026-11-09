@extends('layouts.manufacturer')

@section('title', 'Shipment Consignment Dossier #' . $shipment->tracking_number . ' | SmartMedTrack')
@section('page-title', 'Shipment & Telemetry Dossier')
@section('page-subtitle', 'Consignment Tracking #' . $shipment->tracking_number . ' — Live Cold-Chain & Milestone Surveillance')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <span class="smt-badge smt-badge-teal font-monospace fw-bold">{{ $shipment->tracking_number }}</span>
                <span class="text-muted small">•</span>
                <span class="small" style="color: var(--smt-text-muted);"><i class="bi bi-calendar3 me-1"></i> Dispatched: {{ $shipment->dispatched_at ? $shipment->dispatched_at->format('d M, Y') : 'N/A' }}</span>
                <span class="text-muted small">•</span>
                <span class="small" style="color: var(--smt-text-muted);"><i class="bi bi-building me-1"></i> Receiver: <strong style="color: var(--smt-text-dark);">{{ $shipment->receiver_name }}</strong></span>
            </div>
            <h4 class="fw-bold mb-0" style="color: var(--smt-text-dark);">{{ $shipment->product_name }}</h4>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-warning fw-semibold" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
                <i class="bi bi-pencil-square me-1"></i> Update Milestone
            </button>
            <form action="{{ route('manufacturer.shipments.temperature-alert', $shipment->id) }}" method="POST" class="d-inline">
                @csrf
                @if($shipment->temperature_alert)
                    <button type="submit" class="btn btn-sm btn-outline-success" title="Clear excursion alert">
                        <i class="bi bi-check2-circle me-1"></i> Clear Temp Alert
                    </button>
                @else
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Simulate cold-chain excursion">
                        <i class="bi bi-thermometer-high me-1"></i> Trigger Temp Excursion
                    </button>
                @endif
            </form>
            <a href="{{ route('manufacturer.shipments.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Shipments
            </a>
        </div>
    </div>

    <!-- Main Visual Status Banner -->
    <div class="smt-card mb-4 overflow-hidden">
        <div class="p-4 {{ $shipment->status === 'delivered' ? 'bg-success text-white' : ($shipment->status === 'delayed' ? 'bg-warning text-dark' : ($shipment->status === 'held_customs' ? 'bg-secondary text-white' : 'bg-primary text-white')) }}">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge bg-white text-dark fw-bold text-uppercase px-3 py-1">
                            Live Tracking Surveillance
                        </span>
                        @if($shipment->temperature_alert)
                            <span class="badge bg-danger text-white fw-bold px-3 py-1">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> TEMPERATURE EXCURSION ALERT
                            </span>
                        @else
                            <span class="badge bg-success text-white fw-bold px-3 py-1">
                                <i class="bi bi-shield-check me-1"></i> Cold-Chain Verified (2°C - 8°C)
                            </span>
                        @endif
                    </div>
                    <h3 class="fw-bold mb-1">
                        @if($shipment->status === 'delivered')
                            Consignment Successfully Delivered!
                        @elseif($shipment->status === 'in_transit')
                            Consignment is In Transit & On Schedule
                        @elseif($shipment->status === 'delayed')
                            Consignment Experiencing Transit Delay
                        @elseif($shipment->status === 'held_customs')
                            Consignment Held at Regional Logistics Hub
                        @else
                            Status: {{ ucfirst($shipment->status) }}
                        @endif
                    </h3>
                    <p class="mb-0 opacity-75">
                        Destination: <strong>{{ $shipment->destination_address }}</strong>
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="small opacity-75 text-uppercase fw-semibold">Estimated Delivery Date</div>
                    <div class="fs-4 fw-bold">{{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('d M, Y') : 'N/A' }}</div>
                    @if($shipment->delivered_at)
                        <div class="badge bg-white text-success fw-bold mt-1">
                            Delivered on {{ $shipment->delivered_at->format('d M, Y h:i A') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tracking Progress Stepper -->
        <div class="p-4 border-top" style="background: var(--smt-card-bg); border-color: var(--smt-card-border) !important;">
            <div class="row text-center g-3">
                <!-- Step 1: Dispatched -->
                <div class="col">
                    <div class="d-flex flex-column align-items-center position-relative">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold mb-2 {{ $shipment->dispatched_at ? 'bg-primary text-white' : 'bg-secondary text-white' }}" style="width: 48px; height: 48px;">
                            <i class="bi bi-box-seam fs-5"></i>
                        </div>
                        <div class="fw-bold small" style="color: var(--smt-text-dark);">Dispatched</div>
                        <div style="font-size: 11px; color: var(--smt-text-muted);">
                            {{ $shipment->dispatched_at ? $shipment->dispatched_at->format('d M, h:i A') : '-' }}
                        </div>
                    </div>
                </div>

                <!-- Step 2: In Transit -->
                <div class="col">
                    <div class="d-flex flex-column align-items-center position-relative">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold mb-2 {{ in_array($shipment->status, ['in_transit', 'delayed', 'held_customs', 'delivered']) ? 'bg-primary text-white' : 'bg-secondary text-white' }}" style="width: 48px; height: 48px;">
                            <i class="bi bi-truck fs-5"></i>
                        </div>
                        <div class="fw-bold small" style="color: var(--smt-text-dark);">In Transit</div>
                        <div style="font-size: 11px; color: var(--smt-text-muted);">
                            {{ in_array($shipment->status, ['in_transit', 'delayed', 'held_customs', 'delivered']) ? 'Active Route' : 'Pending' }}
                        </div>
                    </div>
                </div>

                <!-- Step 3: Hub Checkpoint -->
                <div class="col">
                    <div class="d-flex flex-column align-items-center position-relative">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold mb-2 {{ $shipment->status === 'held_customs' ? 'bg-warning text-dark' : (in_array($shipment->status, ['delivered']) ? 'bg-primary text-white' : 'bg-secondary text-white') }}" style="width: 48px; height: 48px;">
                            <i class="bi bi-building-check fs-5"></i>
                        </div>
                        <div class="fw-bold small" style="color: var(--smt-text-dark);">Logistics Hub</div>
                        <div style="font-size: 11px; color: var(--smt-text-muted);">
                            {{ $shipment->status === 'held_customs' ? 'Held at Hub' : ($shipment->status === 'delivered' ? 'Cleared' : 'In Transit') }}
                        </div>
                    </div>
                </div>

                <!-- Step 4: Delivered -->
                <div class="col">
                    <div class="d-flex flex-column align-items-center position-relative">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold mb-2 {{ $shipment->status === 'delivered' ? 'bg-success text-white' : 'bg-secondary text-white' }}" style="width: 48px; height: 48px;">
                            <i class="bi bi-check-lg fs-4"></i>
                        </div>
                        <div class="fw-bold small" style="color: var(--smt-text-dark);">Delivered</div>
                        <div style="font-size: 11px; color: var(--smt-text-muted);">
                            {{ $shipment->delivered_at ? $shipment->delivered_at->format('d M, h:i A') : 'Estimated: ' . ($shipment->estimated_delivery ? $shipment->estimated_delivery->format('d M') : 'N/A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Consignment Details Grid -->
    <div class="row g-4">
        <!-- Left: Consignment Cargo & Batch Metadata -->
        <div class="col-lg-7">
            <div class="smt-card mb-4">
                <div class="smt-card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-capsule fs-5" style="color: var(--smt-primary-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Cargo & Batch Manifest</h6>
                    </div>
                    @if($shipment->batch)
                        <a href="{{ route('manufacturer.batches.show', $shipment->batch->id) }}" class="btn btn-sm btn-outline-teal">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Inspect Batch
                        </a>
                    @endif
                </div>
                <div class="smt-card-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="small" style="color: var(--smt-text-muted);">Pharmaceutical Product</div>
                            <div class="fw-bold fs-5" style="color: var(--smt-text-dark);">{{ $shipment->product_name }}</div>
                            @if($shipment->batch && $shipment->batch->product)
                                <small style="color: var(--smt-text-muted);">{{ $shipment->batch->product->category ?? 'Generic' }} | {{ $shipment->batch->product->dosage_form ?? 'Dosage' }}</small>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <div class="small" style="color: var(--smt-text-muted);">Consignment Quantity</div>
                            <div class="fw-bold fs-5" style="color: var(--smt-primary-teal);">{{ number_format($shipment->quantity) }} <small class="fs-6" style="color: var(--smt-text-muted);">units</small></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small" style="color: var(--smt-text-muted);">Allocated Batch Number</div>
                            <div class="fw-bold font-monospace" style="color: var(--smt-text-dark);">{{ $shipment->batch ? $shipment->batch->batch_number : 'N/A' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small" style="color: var(--smt-text-muted);">Batch Expiry Date</div>
                            <div class="fw-bold text-success">{{ $shipment->batch && $shipment->batch->expiry_date ? $shipment->batch->expiry_date->format('d M, Y') : 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cold Chain Telemetry Monitor -->
            <div class="smt-card">
                <div class="smt-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-thermometer-half fs-5" style="color: var(--smt-primary-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Cold-Chain Temperature Sensor Telemetry</h6>
                    </div>
                </div>
                <div class="smt-card-body p-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <div class="p-3 rounded-3 text-center {{ $shipment->temperature_alert ? 'bg-danger-subtle text-danger border border-danger' : 'bg-success-subtle text-success border border-success' }}">
                                <i class="bi {{ $shipment->temperature_alert ? 'bi-thermometer-high' : 'bi-thermometer-snow' }} fs-1"></i>
                                <div class="fs-4 fw-bold mt-1">{{ $shipment->temperature_alert ? '14.2°C (Excursion!)' : '4.5°C (Optimal)' }}</div>
                                <small class="fw-semibold">{{ $shipment->temperature_alert ? 'CRITICAL HIGH ALERT' : 'Normal Range (2°C – 8°C)' }}</small>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="fw-bold mb-1" style="color: var(--smt-text-dark);">Active IoT Data-Logger</div>
                            <p class="small mb-2" style="color: var(--smt-text-muted);">
                                Continuous real-time thermal sensors record temperature and humidity every 15 minutes to guarantee pharmaceutical potency and regulatory compliance.
                            </p>
                            <div class="d-flex align-items-center gap-2">
                                <span class="smt-badge smt-badge-success"><i class="bi bi-wifi me-1"></i> IoT Connected</span>
                                <span class="smt-badge smt-badge-info"><i class="bi bi-battery-charging me-1"></i> Battery 94%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Routing & Logistics Information -->
        <div class="col-lg-5">
            <div class="smt-card mb-4">
                <div class="smt-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-signpost-split fs-5" style="color: var(--smt-primary-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Origin & Destination Route</h6>
                    </div>
                </div>
                <div class="smt-card-body p-4">
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="rounded-circle bg-primary text-white p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <div class="small" style="color: var(--smt-text-muted);">Origin Facility (Sender)</div>
                            <div class="fw-bold" style="color: var(--smt-text-dark);">{{ Auth::user()->name }}</div>
                            <div class="small" style="color: var(--smt-text-muted);">{{ $shipment->origin_address }}</div>
                        </div>
                    </div>

                    <div class="border-start border-2 ms-3 ps-4 mb-4" style="border-color: var(--smt-primary-teal) !important; min-height: 20px;">
                        <span class="smt-badge smt-badge-neutral font-monospace" style="font-size: 11px;">
                            <i class="bi bi-truck me-1"></i> Highway Corridor Transit Route
                        </span>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-flag-fill"></i>
                        </div>
                        <div>
                            <div class="small" style="color: var(--smt-text-muted);">Destination (Receiver)</div>
                            <div class="fw-bold" style="color: var(--smt-text-dark);">{{ $shipment->receiver_name }}</div>
                            <div class="small" style="color: var(--smt-text-muted);">{{ $shipment->destination_address }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GS1 Digital Manifest Token -->
            <div class="smt-card">
                <div class="smt-card-body p-4 text-center">
                    <div class="small text-uppercase fw-semibold mb-2" style="color: var(--smt-text-muted);">GS1 Serial Shipping Container Code (SSCC)</div>
                    <div class="p-3 rounded-3 d-inline-block mb-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                        <i class="bi bi-qr-code" style="font-size: 80px; color: var(--smt-primary-teal);"></i>
                        <div class="font-monospace fw-bold mt-1" style="font-size: 12px; color: var(--smt-text-dark);">{{ $shipment->tracking_number }}</div>
                    </div>
                    <div class="small" style="color: var(--smt-text-muted);">
                        Scan with handheld barcode scanner at logistics hubs to record transit milestones.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Update Checkpoint Status -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-truck text-warning"></i> Update Shipment Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('manufacturer.shipments.update-status', $shipment->id) }}" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Consignment Checkpoint Status <span class="text-danger">*</span></label>
                            <select name="status" id="modal_status" class="form-select fw-semibold" required onchange="toggleDeliveredField()">
                                <option value="in_transit" {{ $shipment->status === 'in_transit' ? 'selected' : '' }}>In Transit (On Schedule)</option>
                                <option value="delivered" {{ $shipment->status === 'delivered' ? 'selected' : '' }}>Delivered & Accepted</option>
                                <option value="delayed" {{ $shipment->status === 'delayed' ? 'selected' : '' }}>Delayed (Traffic/Weather)</option>
                                <option value="held_customs" {{ $shipment->status === 'held_customs' ? 'selected' : '' }}>Held at Hub / Inspection</option>
                                <option value="cancelled" {{ $shipment->status === 'cancelled' ? 'selected' : '' }}>Cancelled Consignment</option>
                            </select>
                        </div>

                        <div class="mb-3" id="delivered_date_field" style="{{ $shipment->status === 'delivered' ? 'display: block;' : 'display: none;' }}">
                            <label class="form-label small fw-semibold">Delivered Timestamp</label>
                            <input type="datetime-local" name="delivered_date" class="form-control" value="{{ $shipment->delivered_at ? $shipment->delivered_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Milestone / Status Log Note</label>
                            <textarea name="status_note" rows="3" class="form-control" placeholder="e.g. Cleared regional logistics checkpoint in Kolkata, moving to final destination hub..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-teal text-white">
                            <i class="bi bi-check2-circle me-1"></i> Save Status Checkpoint
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function toggleDeliveredField() {
        const status = document.getElementById('modal_status').value;
        const delField = document.getElementById('delivered_date_field');
        if (status === 'delivered') {
            delField.style.display = 'block';
        } else {
            delField.style.display = 'none';
        }
    }
    </script>
@endsection
