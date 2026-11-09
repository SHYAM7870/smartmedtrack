@extends('layouts.distributor')

@section('title', 'Shipment ' . $shipment->tracking_number . ' Telemetry | SmartMedTrack')
@section('page-title', 'Delivery Tracking: ' . $shipment->tracking_number)
@section('page-subtitle', 'Real-Time Chain-of-Custody, Transit Waypoints & Sensor Telemetry')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                <a href="{{ route('distributor.shipments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Back to Shipments
                </a>

                <div class="d-flex flex-wrap gap-2">
                    @if ($shipment->status === 'delivered')
                        <span class="badge badge-soft-teal px-3 py-2 rounded-pill fs-6 fw-semibold">
                            <i class="bi bi-patch-check-fill me-1"></i> Delivered &amp; Signed
                        </span>
                    @else
                        <button type="button" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#detailUpdateStatusModal">
                            <i class="bi bi-arrow-repeat me-1"></i> Update Status / Sensors
                        </button>
                    @endif
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <!-- MAIN TRACKING CARD -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div>
                                <span class="badge bg-secondary-subtle text-muted text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.8px;">Logistics Waybill ID</span>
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
                                <label class="small text-muted d-block">Shipped Medicine</label>
                                <span class="fw-bold text-dark fs-5">{{ $shipment->product_name }}</span>
                            </div>

                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Batch Number</label>
                                <span class="fw-bold font-monospace text-primary fs-6">{{ $shipment->batch->batch_number ?? 'BATCH-REF' }}</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Quantity Dispatched</label>
                                <span class="fw-bold text-dark">{{ number_format($shipment->quantity) }} units</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Dispatched Date</label>
                                <span class="fw-semibold text-dark">{{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, Y H:i') : 'Just now' }}</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Estimated Arrival</label>
                                <span class="fw-semibold text-dark">{{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('M d, Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- TRANSIT ROUTE -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="icon-tile-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">Transit Waypoints &amp; Destination</h6>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-uppercase text-muted fw-bold" style="font-size: 10px;">Origin (Your Warehouse)</small>
                                    <div class="fw-bold text-dark mt-1">{{ Auth::user()->name }}</div>
                                    <p class="small text-muted mb-0 mt-1">{{ $shipment->origin_address }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-uppercase text-muted fw-bold" style="font-size: 10px;">Destination (Pharmacy)</small>
                                    <div class="fw-bold text-dark mt-1">{{ $shipment->receiver_name }}</div>
                                    <p class="small text-muted mb-0 mt-1">{{ $shipment->destination_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- SENSORS & TELEMETRY -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="icon-tile-teal rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-broadcast-pin text-teal"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">IoT Sensor Telemetry</h6>
                        </div>

                        <ul class="list-unstyled mb-0 small">
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Cold-Chain Monitor:</span>
                                @if ($shipment->temperature_alert)
                                    <span class="badge bg-danger rounded-pill px-2.5 py-1">Breach (&gt;8°C)</span>
                                @else
                                    <span class="badge bg-success rounded-pill px-2.5 py-1">Nominal (+3.8°C)</span>
                                @endif
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">GPS Telemetry:</span>
                                <span class="fw-semibold text-success"><i class="bi bi-dot"></i> Live Signal</span>
                            </li>
                            <li class="d-flex justify-content-between py-2">
                                <span class="text-muted">Delivery Confirmation:</span>
                                <span class="fw-semibold text-dark">{{ $shipment->delivered_at ? $shipment->delivered_at->format('M d, Y H:i') : 'In Transit' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- MODAL: UPDATE STATUS -->
            <div class="modal fade" id="detailUpdateStatusModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                        <form method="POST" action="{{ route('distributor.shipments.update-status', $shipment->id) }}">
                            @csrf
                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                <h6 class="modal-title fw-bold text-dark"><i class="bi bi-truck text-teal me-2"></i>Update Telemetry &amp; Delivery Status</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4 text-start">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Transit Status</label>
                                    <select name="status" class="form-select rounded-3" required>
                                        <option value="in_transit" {{ $shipment->status === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                        <option value="delivered" {{ $shipment->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="delayed" {{ $shipment->status === 'delayed' ? 'selected' : '' }}>Delayed</option>
                                    </select>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="temperature_alert" value="1" id="detailTempCheck" {{ $shipment->temperature_alert ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold small text-danger" for="detailTempCheck">
                                        Trigger Temperature Excursion Alert (> 8°C)
                                    </label>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">Save Status</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
