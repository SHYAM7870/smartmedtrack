@extends('layouts.distributor')

@section('title', 'Inbound Shipments Receiving | SmartMedTrack')
@section('page-title', 'Inbound Shipments Receiving & Verification')
@section('page-subtitle', 'Track Incoming Shipments, Verify Received Quantities, Accept Batches & Report Discrepancies')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- KPI SUMMARY -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Total Incoming</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-truck"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($metrics['total_incoming']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-geo-alt me-1"></i> Inbound Fleet</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-header">
                    <span class="kpi-title">Pending Intake</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <div class="kpi-value text-warning">{{ number_format($metrics['pending_intake']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-pending"><i class="bi bi-clock-history me-1"></i> Awaiting Count</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Accepted & Stocked</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-check2-circle"></i></div>
                </div>
                <div class="kpi-value text-teal">{{ number_format($metrics['accepted']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-shield-check me-1"></i> In Warehouse</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-red">
                <div class="kpi-header">
                    <span class="kpi-title">Issues & Discrepancies</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ number_format($metrics['issues_reported']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-suspended"><i class="bi bi-flag me-1"></i> Open Incidents</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CARD TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-box-seam text-primary"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Incoming Consignments & Inbound Cargo</h5>
                    <small class="text-muted">Verify physical manifest counts against manufacturer dispatch telemetry</small>
                </div>
            </div>

            <!-- SEARCH AND FILTER -->
            <form method="GET" action="{{ route('distributor.receiving.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 260px;">
                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Search tracking #, drug..." value="{{ request('search') }}">
                </div>

                <select name="receiving_status" class="form-select form-select-sm rounded-pill px-3" style="width: 180px;" onchange="this.form.submit()">
                    <option value="">All Receiving Statuses</option>
                    <option value="pending" {{ request('receiving_status') === 'pending' ? 'selected' : '' }}>Inbound Pending</option>
                    <option value="verified_quantity" {{ request('receiving_status') === 'verified_quantity' ? 'selected' : '' }}>Count Verified</option>
                    <option value="accepted" {{ request('receiving_status') === 'accepted' ? 'selected' : '' }}>Accepted & Stocked</option>
                    <option value="issue_reported" {{ request('receiving_status') === 'issue_reported' ? 'selected' : '' }}>Discrepancy Reported</option>
                </select>

                @if(request()->hasAny(['search', 'receiving_status']))
                    <a href="{{ route('distributor.receiving.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Clear</a>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tracking Number</th>
                            <th>Manufacturer / Origin</th>
                            <th>Product & Batch</th>
                            <th>Manifest Qty</th>
                            <th>Received Qty</th>
                            <th>Status & Temperature</th>
                            <th class="text-end pe-4">Intake Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shipments as $shipment)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-teal font-monospace">{{ $shipment->tracking_number }}</div>
                                    <small class="text-muted" style="font-size: 11px;">Dispatched: {{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, Y') : 'In Transit' }}</small>
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark">{{ $shipment->sender->name ?? 'Authorized Manufacturer' }}</div>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 180px; font-size: 11px;">{{ $shipment->origin_address }}</small>
                                </td>

                                <td>
                                    <div class="fw-bold text-dark">{{ $shipment->product_name }}</div>
                                    <span class="badge bg-secondary-subtle text-muted font-monospace" style="font-size: 11px;">
                                        {{ $shipment->batch->batch_number ?? 'AMX-2026-B900' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($shipment->quantity) }}</span> <small class="text-muted">units</small>
                                </td>

                                <td>
                                    @if ($shipment->received_quantity !== null)
                                        <span class="fw-bold {{ $shipment->received_quantity == $shipment->quantity ? 'text-success' : 'text-warning' }}">
                                            {{ number_format($shipment->received_quantity) }}
                                        </span> <small class="text-muted">units</small>
                                    @else
                                        <span class="badge bg-light text-muted border px-2 py-1">Uncounted</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($shipment->receiving_status === 'accepted')
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Accepted
                                        </span>
                                    @elseif ($shipment->receiving_status === 'issue_reported')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-exclamation-octagon-fill me-1"></i> Issue Reported
                                        </span>
                                    @elseif ($shipment->receiving_status === 'verified_quantity')
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-clipboard-check me-1"></i> Count Verified
                                        </span>
                                    @else
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-hourglass me-1"></i> Inbound Pending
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
                                        <a href="{{ route('distributor.receiving.show', $shipment->id) }}" class="btn btn-sm btn-outline-teal rounded-pill px-2.5" title="Inspect Consignment">
                                            <i class="bi bi-eye me-1"></i>
                                        </a>

                                        @if ($shipment->receiving_status !== 'accepted')
                                            <!-- Check Quantity Modal Trigger -->
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#checkQtyModal{{ $shipment->id }}" title="Verify Physical Count">
                                                <i class="bi bi-calculator"></i>
                                            </button>

                                            <!-- Accept Shipment Modal Trigger -->
                                            <button type="button" class="btn btn-sm btn-teal text-white rounded-pill px-2.5 shadow-sm" data-bs-toggle="modal" data-bs-target="#acceptModal{{ $shipment->id }}" title="Accept into Inventory">
                                                <i class="bi bi-check2-circle me-1"></i>    
                                            </button>

                                            <!-- Report Issue Trigger -->
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#issueModal{{ $shipment->id }}" title="Report Damage or Discrepancy">
                                                <i class="bi bi-flag"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- MODAL: CHECK QUANTITY -->
                                    <div class="modal fade" id="checkQtyModal{{ $shipment->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <form method="POST" action="{{ route('distributor.receiving.check-quantity', $shipment->id) }}">
                                                    @csrf
                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-calculator text-primary me-2"></i>Physical Quantity Count Verification</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                                            <div class="d-flex justify-content-between small mb-1">
                                                                <span class="text-muted">Consignment:</span>
                                                                <span class="fw-bold font-monospace">{{ $shipment->tracking_number }}</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between small mb-1">
                                                                <span class="text-muted">Manifest Expected:</span>
                                                                <span class="fw-bold text-dark">{{ number_format($shipment->quantity) }} units</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between small">
                                                                <span class="text-muted">Drug Product:</span>
                                                                <span class="fw-bold text-teal">{{ $shipment->product_name }}</span>
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Actual Physical Box / Unit Count <span class="text-danger">*</span></label>
                                                            <input type="number" name="received_quantity" class="form-control rounded-3" value="{{ old('received_quantity', $shipment->received_quantity ?? $shipment->quantity) }}" required min="0">
                                                            <small class="text-muted">Count individual serialized cartons received at the receiving dock.</small>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Verification Notes (Optional)</label>
                                                            <textarea name="verification_notes" rows="2" class="form-control rounded-3" placeholder="e.g. Scanned via handheld terminal barcode scanner, outer carton pristine."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                                                            <i class="bi bi-check2-circle me-1"></i> Confirm Physical Count
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL: ACCEPT SHIPMENT -->
                                    <div class="modal fade" id="acceptModal{{ $shipment->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <form method="POST" action="{{ route('distributor.receiving.accept', $shipment->id) }}">
                                                    @csrf
                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-shield-check text-success me-2"></i>Accept Consignment into Warehouse</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <p class="small text-muted mb-3">
                                                            Accepting this shipment updates the national ledger to <strong>Delivered</strong>, assigns inventory to your distribution warehouse, and certifies custody transfer.
                                                        </p>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Warehouse Storage Bay / Cold Vault Section</label>
                                                            <input type="text" name="storage_section" class="form-control rounded-3" placeholder="e.g. Cold Chamber A-3 / Shelf 12" value="Vault Cold Chamber A">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Intake Notes</label>
                                                            <textarea name="acceptance_notes" rows="2" class="form-control rounded-3" placeholder="Inspected seals intact, temperature loggers within +2°C to +8°C."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                                                            <i class="bi bi-check-all me-1"></i> Accept &amp; Stock Inventory
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL: REPORT SHIPMENT ISSUE -->
                                    <div class="modal fade" id="issueModal{{ $shipment->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <form method="POST" action="{{ route('distributor.receiving.report-issue', $shipment->id) }}">
                                                    @csrf
                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>File Inbound Shipment Discrepancy</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Discrepancy Category <span class="text-danger">*</span></label>
                                                            <select name="issue_type" class="form-select rounded-3" required>
                                                                <option value="damaged_packaging">Damaged Packaging / Crushed Cartons</option>
                                                                <option value="quantity_mismatch">Quantity Discrepancy / Shortage</option>
                                                                <option value="seal_broken">Tampered or Broken Security Seals</option>
                                                                <option value="temperature_violation">Cold-Chain Temperature Excursion (&gt; 8°C)</option>
                                                                <option value="wrong_product">Wrong SKU / Incorrect Product Sent</option>
                                                                <option value="expired_stock">Short Expiry / Expired Drug Units</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Severity Level <span class="text-danger">*</span></label>
                                                            <select name="severity" class="form-select rounded-3" required>
                                                                <option value="high" selected>High (Requires Immediate Investigation)</option>
                                                                <option value="critical">Critical (Potential Patient Safety Risk)</option>
                                                                <option value="medium">Medium (Documentation or Count Correction)</option>
                                                                <option value="low">Low (Minor cosmetic packaging wear)</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Detailed Description &amp; Evidence <span class="text-danger">*</span></label>
                                                            <textarea name="issue_description" rows="3" class="form-control rounded-3" placeholder="Describe exact damage, broken seal numbers, or temperature readings on delivery..." required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
                                                            <i class="bi bi-flag-fill me-1"></i> File Incident &amp; Flag Shipment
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
                                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                    <div class="fw-semibold text-dark">No Incoming Shipments Found</div>
                                    <small class="text-muted">When manufacturers dispatch orders to your organization, they will appear here for intake verification.</small>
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
</div>
@endsection
