@extends('layouts.distributor')

@section('title', 'Outbound Shipments & Delivery Tracking | SmartMedTrack')
@section('page-title', 'Outbound Shipments & Pharmacy Deliveries')
@section('page-subtitle', 'Generate Pharmacy Consignments, Track Fleet Logistics & Monitor Live Telemetry')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- KPI SUMMARY ROW -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Dispatched Consignments</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-truck-front"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($metrics['total_dispatched']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-geo-alt me-1"></i> Fleet Dispatches</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-header">
                    <span class="kpi-title">In Transit</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-broadcast"></i></div>
                </div>
                <div class="kpi-value text-warning">{{ number_format($metrics['in_transit']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-pending"><i class="bi bi-clock-history me-1"></i> On the Road</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Delivered &amp; Received</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-check2-circle"></i></div>
                </div>
                <div class="kpi-value text-teal">{{ number_format($metrics['delivered']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-patch-check me-1"></i> Confirmed Delivery</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-red">
                <div class="kpi-header">
                    <span class="kpi-title">Temperature Breaches</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-thermometer-high"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ number_format($metrics['temperature_alerts']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-suspended"><i class="bi bi-exclamation-triangle me-1"></i> Cold-Chain Alerts</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CARD TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-truck text-primary"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Outbound Pharmacy Delivery Tracking Ledger</h5>
                    <small class="text-muted">Monitor live tracking IDs, transit custody, destinations, and delivery statuses</small>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- SEARCH -->
                <form method="GET" action="{{ route('distributor.shipments.index') }}" class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Search tracking #, pharmacy..." value="{{ request('search') }}">
                    </div>

                    <select name="status" class="form-select form-select-sm rounded-pill px-3" style="width: 140px;" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="delayed" {{ request('status') === 'delayed' ? 'selected' : '' }}>Delayed</option>
                    </select>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('distributor.shipments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Clear</a>
                    @endif
                </form>

                <!-- DISPATCH NEW SHIPMENT BUTTON -->
                <button type="button" class="btn btn-sm btn-teal text-white rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#newShipmentModal">
                    <i class="bi bi-plus-circle-fill me-1"></i> Create Pharmacy Shipment
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tracking Code &amp; Dispatch Date</th>
                            <th>Destination Pharmacy</th>
                            <th>Product Cargo</th>
                            <th>Quantity</th>
                            <th>Estimated Delivery</th>
                            <th>Transit Status &amp; Temp</th>
                            <th class="text-end pe-4">Logistics Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shipments as $shipment)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-teal font-monospace">{{ $shipment->tracking_number }}</div>
                                    <small class="text-muted" style="font-size: 11px;">
                                        Dispatched: {{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, Y H:i') : 'Just now' }}
                                    </small>
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark">{{ $shipment->receiver_name }}</div>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 170px; font-size: 11px;">
                                        {{ $shipment->destination_address }}
                                    </small>
                                </td>

                                <td>
                                    <div class="fw-bold text-dark">{{ $shipment->product_name }}</div>
                                    <span class="badge bg-secondary-subtle text-muted font-monospace" style="font-size: 10px;">
                                        {{ $shipment->batch->batch_number ?? 'BATCH-REF' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($shipment->quantity) }}</span> <small class="text-muted">units</small>
                                </td>

                                <td>
                                    <span class="small text-muted fw-semibold">
                                        {{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('M d, Y') : 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    @if ($shipment->status === 'delivered')
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Delivered
                                        </span>
                                    @elseif ($shipment->status === 'delayed')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-exclamation-octagon-fill me-1"></i> Delayed
                                        </span>
                                    @else
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-truck me-1"></i> In Transit
                                        </span>
                                    @endif

                                    @if ($shipment->temperature_alert)
                                        <span class="badge bg-danger text-white rounded-pill ms-1" style="font-size: 10px;" title="Cold Chain Temperature Breach">
                                            <i class="bi bi-thermometer-high"></i> Temp Alert
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <!-- View Details -->
                                        <a href="{{ route('distributor.shipments.show', $shipment->id) }}" class="btn btn-sm btn-outline-teal rounded-pill px-3" title="Track Live Telemetry">
                                            <i class="bi bi-geo-alt me-1"></i>
                                        </a>

                                        @if ($shipment->status !== 'delivered')
                                            <!-- Update Status Modal Trigger -->
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#updateStatusModal{{ $shipment->id }}" title="Update Status & Sensor">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- MODAL: UPDATE SHIPMENT STATUS -->
                                    <div class="modal fade" id="updateStatusModal{{ $shipment->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <form method="POST" action="{{ route('distributor.shipments.update-status', $shipment->id) }}">
                                                    @csrf
                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-truck text-teal me-2"></i>Update Shipment Status: {{ $shipment->tracking_number }}</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Transit Status <span class="text-danger">*</span></label>
                                                            <select name="status" class="form-select rounded-3" required>
                                                                <option value="in_transit" {{ $shipment->status === 'in_transit' ? 'selected' : '' }}>In Transit (Fleet En Route)</option>
                                                                <option value="delivered" {{ $shipment->status === 'delivered' ? 'selected' : '' }}>Delivered (Custody Transferred to Pharmacy)</option>
                                                                <option value="delayed" {{ $shipment->status === 'delayed' ? 'selected' : '' }}>Delayed (Traffic / Weather / Routing)</option>
                                                                <option value="cancelled" {{ $shipment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-check form-switch mb-3">
                                                            <input class="form-check-input" type="checkbox" name="temperature_alert" value="1" id="tempAlertCheck{{ $shipment->id }}" {{ $shipment->temperature_alert ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold small text-danger" for="tempAlertCheck{{ $shipment->id }}">
                                                                Cold-Chain Excursion Alert (> 8°C Breach Detected)
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                                                            <i class="bi bi-check2-circle me-1"></i> Update Telemetry Status
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-truck fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                    <div class="fw-semibold text-dark">No Outbound Pharmacy Shipments Found</div>
                                    <small class="text-muted">Click "Create Pharmacy Shipment" above to dispatch approved orders.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($shipments->hasPages())
                <div class="p-3 border-top d-flex justify-content-end bg-light">
                    {{ $shipments->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL: CREATE PHARMACY SHIPMENT -->
    <div class="modal fade" id="newShipmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                <form method="POST" action="{{ route('distributor.shipments.store') }}">
                    @csrf
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold text-dark"><i class="bi bi-box-seam text-teal me-2"></i>Create New Outbound Pharmacy Shipment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <!-- LINK TO APPROVED PHARMACY ORDER IF APPLICABLE -->
                        @if ($approvedOrders->isNotEmpty())
                            <div class="mb-3 p-3 bg-light rounded-3 border">
                                <label class="form-label fw-semibold small text-dark mb-1">Optional: Link to Approved Pharmacy Order</label>
                                <select name="order_id" class="form-select form-select-sm rounded-3" onchange="autoFillOrder(this)">
                                    <option value="">-- Manual Outbound Shipment (Not linked to PO) --</option>
                                    @foreach ($approvedOrders as $ord)
                                        <option value="{{ $ord->id }}" data-pharmacy="{{ $ord->pharmacy_name }}" data-address="{{ $ord->delivery_address }}">
                                            {{ $ord->order_number }} - {{ $ord->pharmacy_name }} (${{ number_format($ord->total_amount, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Destination Pharmacy Name <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_name" id="shipmentReceiverName" class="form-control rounded-3" placeholder="e.g. Apex Health Center Pharmacy" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Estimated Delivery Date <span class="text-danger">*</span></label>
                                <input type="date" name="estimated_delivery" class="form-control rounded-3" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold small text-dark">Destination Pharmacy Address <span class="text-danger">*</span></label>
                                <input type="text" name="destination_address" id="shipmentDestinationAddress" class="form-control rounded-3" placeholder="e.g. 100 Hospital Way, Medical Quarter" required>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-semibold small text-dark">Stock Item from Warehouse <span class="text-danger">*</span></label>
                                <select name="inventory_id" class="form-select rounded-3" required>
                                    @foreach ($availableInventories as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->item_name }} (Batch: {{ $item->batch_number }}) - Available: {{ number_format($item->current_stock) }} {{ $item->unit_of_measurement }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Quantity to Ship <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control rounded-3" value="50" min="1" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold small text-dark">Origin Warehouse Hub</label>
                                <input type="text" name="origin_address" class="form-control rounded-3" value="{{ Auth::user()->distributorProfile->address ?? 'Central Logistics Facility' }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm" {{ $availableInventories->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-truck me-1"></i> Dispatch Shipment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function autoFillOrder(select) {
        const option = select.options[select.selectedIndex];
        if (option && option.value) {
            document.getElementById('shipmentReceiverName').value = option.getAttribute('data-pharmacy') || '';
            document.getElementById('shipmentDestinationAddress').value = option.getAttribute('data-address') || '';
        }
    }
</script>
@endpush
