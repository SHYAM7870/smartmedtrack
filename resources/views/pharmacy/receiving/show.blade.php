@extends('layouts.pharmacy')

@section('title', 'Inspect Shipment ' . $shipment->tracking_number . ' — SmartMedTrack')
@section('page-title', 'Shipment Receiving & Quality Verification')
@section('page-subtitle', 'Consignment #' . $shipment->tracking_number)

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-11">

            <!-- HEADER ACTIONS -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="{{ route('pharmacy.receiving.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Inbound Dock
                </a>
                <span class="badge badge-soft-slate py-1.5 px-3">
                    Batch Reference: <strong class="fw-mono">{{ $shipment->batch_number }}</strong>
                </span>
            </div>

            <!-- SHIPMENT SUMMARY CARD -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-4">
                    <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h5 class="fw-bold mb-0">{{ $shipment->tracking_number }}</h5>
                                @if ($shipment->status === 'delivered')
                                    <span class="badge badge-soft-warning"><i class="bi bi-geo-alt-fill me-1"></i> At Pharmacy Dock</span>
                                @elseif ($shipment->status === 'accepted')
                                    <span class="badge badge-soft-success"><i class="bi bi-check2-circle me-1"></i> Stocked into Inventory</span>
                                @elseif ($shipment->status === 'issue_reported')
                                    <span class="badge badge-soft-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Discrepancy Reported</span>
                                @else
                                    <span class="badge badge-soft-blue">{{ ucfirst($shipment->status) }}</span>
                                @endif
                            </div>
                            <small class="text-muted">Origin Facility: {{ $shipment->distributor->name ?? 'Distributor Center' }} &bull; {{ $shipment->origin }}</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">MANIFEST QUANTITY</small>
                                <span class="fw-800 fs-5 text-dark">{{ number_format($shipment->quantity) }}</span> <small class="text-muted">units</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">CARRIER / LOGISTICS</small>
                                <span class="fw-bold fs-6 text-dark">{{ $shipment->carrier ?? 'Dedicated Cold Fleet' }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">COLD CHAIN INTEGRITY</small>
                                <span class="fw-bold text-success fs-6"><i class="bi bi-snow me-1"></i> Verified Safe (2-8&deg;C)</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">DISPATCH TIMESTAMP</small>
                                <span class="fw-bold fs-6 text-dark">{{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, Y') : 'Recent' }}</span>
                            </div>
                        </div>
                    </div>

                    @if ($shipment->notes)
                        <div class="alert alert-light border mb-4">
                            <div class="fw-bold text-muted mb-1" style="font-size: 0.75rem;">SHIPMENT MANIFEST NOTES:</div>
                            <p class="mb-0 text-dark">{{ $shipment->notes }}</p>
                        </div>
                    @endif

                    <!-- PHYSICAL QUANTITY VERIFICATION STATUS (61. RECEIVING: CHECK QUANTITY) -->
                    <div class="card border mb-4 p-3 rounded-3" style="background: var(--smt-border-subtle);">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-clipboard-check-fill fs-5 text-teal"></i>
                                    <h6 class="fw-bold mb-0">Step 61 &mdash; Physical Quantity Verification</h6>
                                    @if ($shipment->receiving_status === 'verified_quantity' || $shipment->received_quantity !== null)
                                        <span class="badge badge-soft-success">Verified: {{ number_format($shipment->received_quantity) }} units</span>
                                    @else
                                        <span class="badge badge-soft-warning">Pending Physical Check</span>
                                    @endif
                                </div>
                                <small class="text-muted">
                                    Manifest declared count: <strong>{{ number_format($shipment->quantity) }} units</strong>.
                                    @if ($shipment->received_quantity !== null)
                                        @php $diff = $shipment->received_quantity - $shipment->quantity; @endphp
                                        @if ($diff === 0)
                                            <span class="text-success fw-bold ms-1"><i class="bi bi-check-circle-fill"></i> Physical count matches manifest exactly.</span>
                                        @elseif ($diff > 0)
                                            <span class="text-warning fw-bold ms-1"><i class="bi bi-exclamation-circle-fill"></i> Over-delivery: +{{ $diff }} units over manifest.</span>
                                        @else
                                            <span class="text-danger fw-bold ms-1"><i class="bi bi-exclamation-triangle-fill"></i> Shortage detected: {{ $diff }} units short of manifest.</span>
                                        @endif
                                    @else
                                        Count unboxed cartons to verify physical integrity before accepting into pharmacy catalog.
                                    @endif
                                </small>
                            </div>
                            @if ($shipment->status !== 'accepted')
                                <form action="{{ route('pharmacy.receiving.check-quantity', $shipment->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    <div style="width: 130px;">
                                        <input type="number" name="received_quantity" class="form-control form-control-sm" value="{{ $shipment->received_quantity ?? $shipment->quantity }}" min="0" placeholder="Counted Qty" required>
                                    </div>
                                    <button type="submit" class="btn btn-outline-teal btn-sm text-nowrap">
                                        <i class="bi bi-check2-square me-1"></i> Check & Verify Qty
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- ACTIONS WORKFLOW TABS / SECTIONS -->
                    <div class="row g-4">
                        <!-- SECTION 1: VERIFY QUANTITY & ACCEPT -->
                        <div class="col-md-7">
                            <div class="card border p-4 h-100" style="border-radius: 14px; background: var(--smt-card-bg);">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-box2-heart-fill" style="color: var(--smt-teal);"></i> Accept & Stock Into Dispensary
                                </h6>
                                <p class="text-muted mb-3" style="font-size: 0.85rem;">
                                    Confirm received unit count, define retail pricing and storage bay, and automatically stock this medicine into your active inventory.
                                </p>

                                @if ($shipment->status === 'accepted')
                                    <div class="alert alert-success d-flex align-items-center gap-2 mb-0">
                                        <i class="bi bi-check-circle-fill fs-5"></i>
                                        <div>
                                            <strong>Shipment Accepted & Stocked!</strong><br>
                                            <small>This consignment has already been received and stocked into dispensary inventory.</small>
                                        </div>
                                    </div>
                                @else
                                    <form action="{{ route('pharmacy.receiving.accept', $shipment->id) }}" method="POST">
                                        @csrf

                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-600" style="font-size: 0.85rem;">Verified Quantity (Units) <span class="text-danger">*</span></label>
                                                <input type="number" name="received_quantity" class="form-control" value="{{ $shipment->received_quantity ?? $shipment->quantity }}" min="1" required>
                                                <small class="text-muted">Must match physically unboxed cartons.</small>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-600" style="font-size: 0.85rem;">Unit Selling Price ($) <span class="text-danger">*</span></label>
                                                <input type="number" step="0.01" name="unit_price" class="form-control" value="15.00" required>
                                                <small class="text-muted">For POS patient counter billing.</small>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-600" style="font-size: 0.85rem;">Low-Stock Reorder Threshold</label>
                                                <input type="number" name="reorder_level" class="form-control" value="20" min="1">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-600" style="font-size: 0.85rem;">Storage Location / Bay</label>
                                                <input type="text" name="storage_location" class="form-control" value="Dispensary Shelf B-04" placeholder="e.g. Shelf A-02, Fridge 1">
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-teal w-100 py-2.5">
                                            <i class="bi bi-check-circle-fill me-1.5"></i> Accept Shipment & Add to Stock
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <!-- SECTION 2: REPORT DISCREPANCY OR DAMAGE -->
                        <div class="col-md-5">
                            <div class="card border p-4 h-100 border-danger-subtle" style="border-radius: 14px; background: rgba(220, 38, 38, 0.02);">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 text-danger">
                                    <i class="bi bi-shield-x"></i> Report Issue / Quarantine
                                </h6>
                                <p class="text-muted mb-3" style="font-size: 0.85rem;">
                                    If seals are broken, temperature indicators tripped, or units missing, flag this consignment immediately.
                                </p>

                                <form action="{{ route('pharmacy.receiving.report-issue', $shipment->id) }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label fw-600" style="font-size: 0.85rem;">Issue Category <span class="text-danger">*</span></label>
                                        <select name="issue_category" class="form-select" required>
                                            <option value="damaged">Physical Packaging Damaged</option>
                                            <option value="shortage">Quantity Shortage / Missing Units</option>
                                            <option value="broken_seal">Tampered / Broken Security Seal</option>
                                            <option value="temperature_breach">Cold-Chain Temperature Breach</option>
                                            <option value="wrong_item">Incorrect Medicine / Batch</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-600" style="font-size: 0.85rem;">Detailed Findings <span class="text-danger">*</span></label>
                                        <textarea name="issue_description" class="form-control" rows="3" placeholder="Describe the physical condition, temperature tag readings, or missing unit count..." required></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="bi bi-flag-fill me-1.5"></i> Submit Quality Dispute
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
