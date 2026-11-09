@extends('layouts.manufacturer')

@section('title', 'Create Outbound Shipment | SmartMedTrack')
@section('page-title', 'Create Outbound Consignment')
@section('page-subtitle', 'Allocate Finished Batches, Configure Cold-Chain Sensors & Dispatch Tracking Manifests')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('manufacturer.shipments.index') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back to Shipments
        </a>
    </div>

    @if(session('error_message'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 border-0 rounded-3 py-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <div>{{ session('error_message') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-4 py-2">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Please correct the following errors:</div>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manufacturer.shipments.store') }}" method="POST" id="createShipmentForm">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Consignment Details & Batch Selection -->
            <div class="col-lg-8">
                <!-- Tracking & Batch Card -->
                <div class="smt-card mb-4">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(13, 148, 136, 0.1); color: var(--smt-primary-teal);">
                                <i class="bi bi-upc-scan fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">1. Consignment & Batch Identification</h6>
                                <small style="color: var(--smt-text-muted);">Allocate released batches with verified free inventory</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Tracking Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent font-monospace text-muted"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="tracking_number" id="tracking_number" class="form-control font-monospace fw-semibold" value="{{ old('tracking_number', $defaultTracking) }}" required>
                                    <button type="button" class="btn btn-outline-secondary" onclick="generateTrackingCode()" title="Generate New Code">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                </div>
                                <small class="text-muted" style="font-size: 11px;">Unique GS1 compliant tracking identifier</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Select Released Batch <span class="text-danger">*</span></label>
                                <select name="batch_id" id="batch_select" class="form-select @error('batch_id') is-invalid @enderror" required onchange="handleBatchChange()">
                                    <option value="">-- Choose active batch with free stock --</option>
                                    @foreach($batches as $batch)
                                        @php
                                            $free = $batch->quantity - ($batch->quantity_reserved ?? 0);
                                        @endphp
                                        <option value="{{ $batch->id }}" 
                                            data-product="{{ $batch->product->product_name ?? 'Medicine' }}"
                                            data-free="{{ $free }}"
                                            data-total="{{ $batch->quantity }}"
                                            data-expiry="{{ $batch->expiry_date ? $batch->expiry_date->format('d M, Y') : 'N/A' }}"
                                            {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                            {{ $batch->batch_number }} - {{ $batch->product->product_name ?? 'Product' }} (Free: {{ number_format($free) }} units)
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted" style="font-size: 11px;">Only active, unexpired batches with free stock appear</small>
                            </div>

                            <div class="col-12" id="batch_info_box" style="display: none;">
                                <div class="p-3 rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                                    <div>
                                        <div class="small" style="color: var(--smt-text-muted);">Selected Product</div>
                                        <div class="fw-bold" style="color: var(--smt-text-dark);" id="info_product_name">-</div>
                                    </div>
                                    <div>
                                        <div class="small" style="color: var(--smt-text-muted);">Batch Expiry Date</div>
                                        <div class="fw-bold text-success" id="info_expiry">-</div>
                                    </div>
                                    <div>
                                        <div class="small" style="color: var(--smt-text-muted);">Available Free Stock</div>
                                        <div class="fw-bold fs-5" style="color: var(--smt-primary-teal);" id="info_free_stock">0</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Quantity to Dispatch (Units) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="quantity" id="dispatch_qty" class="form-control fw-bold @error('quantity') is-invalid @enderror" min="1" value="{{ old('quantity', 1) }}" required>
                                    <span class="input-group-text bg-transparent text-muted">Units</span>
                                </div>
                                <small class="text-muted" style="font-size: 11px;">Will be deducted directly from physical batch stock</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Cold-Chain Temperature Protocol</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="temp_monitored" name="temperature_monitored" value="1" checked>
                                    <label class="form-check-label small fw-semibold" style="color: var(--smt-text-dark);" for="temp_monitored">
                                        <i class="bi bi-thermometer-snow text-info me-1"></i> Active 2°C – 8°C Cold-Chain Telemetry Enabled
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Destination & Logistics Card -->
                <div class="smt-card">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.1); color: #38BDF8;">
                                <i class="bi bi-geo-alt fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">2. Destination & Routing Details</h6>
                                <small style="color: var(--smt-text-muted);">Origin facility, registered receiver, and destination warehouse address</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Recipient Type</label>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="receiver_type" id="rcv_reg" value="registered" checked onchange="toggleReceiverType()">
                                        <label class="form-check-label small fw-semibold" for="rcv_reg" style="color: var(--smt-text-dark);">
                                            Registered Platform Distributor / Pharmacy
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="receiver_type" id="rcv_cust" value="custom" onchange="toggleReceiverType()">
                                        <label class="form-check-label small fw-semibold" for="rcv_cust" style="color: var(--smt-text-dark);">
                                            External / Non-Platform Consignee
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6" id="registered_receiver_wrapper">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Select Registered Consignee <span class="text-danger">*</span></label>
                                <select name="receiver_id" id="receiver_id" class="form-select" onchange="fillRegisteredAddress()">
                                    <option value="">-- Choose Registered Distributor --</option>
                                    @foreach($distributors as $dist)
                                        <option value="{{ $dist->id }}" 
                                            data-name="{{ $dist->name }}"
                                            data-address="{{ $dist->address ?? ($dist->city ?? 'Distributor Warehouse Hub') }}"
                                            {{ old('receiver_id') == $dist->id ? 'selected' : '' }}>
                                            {{ $dist->name }} ({{ ucfirst(str_replace('_', ' ', $dist->role)) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Receiver / Consignee Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_name" id="receiver_name" class="form-control" placeholder="e.g. Apex Pharma Distributors Ltd." value="{{ old('receiver_name') }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Origin Facility Address <span class="text-danger">*</span></label>
                                <textarea name="origin_address" rows="2" class="form-control" required>{{ old('origin_address', $defaultOrigin) }}</textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Destination Delivery Address <span class="text-danger">*</span></label>
                                <textarea name="destination_address" id="destination_address" rows="2" class="form-control" placeholder="Enter complete warehouse / drop-off destination address..." required>{{ old('destination_address') }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Dispatch Timestamp <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="dispatched_at" class="form-control" value="{{ old('dispatched_at', now()->format('Y-m-d\TH:i')) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Estimated Delivery Date <span class="text-danger">*</span></label>
                                <input type="date" name="estimated_delivery" class="form-control" value="{{ old('estimated_delivery', now()->addDays(3)->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Verification & Submit -->
            <div class="col-lg-4">
                <div class="smt-card mb-4" style="background: linear-gradient(135deg, rgba(16, 33, 61, 0.95) 0%, rgba(13, 148, 136, 0.9) 100%); color: #ffffff;">
                    <div class="smt-card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(255, 255, 255, 0.15); width: 44px; height: 44px;">
                                <i class="bi bi-shield-check fs-4 text-white"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-white">GMP Logistics Manifest</h6>
                                <small class="text-white-50">Verified Supply Chain Dispatch</small>
                            </div>
                        </div>
                        <p class="small text-white-75 mb-3">
                            Once dispatched, this shipment will be registered on the national pharmaceutical ledger. Batch quantities will be deducted and cold-chain GPS telemetry will be initialized.
                        </p>
                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle text-success fs-6"></i> Batch stock automatically deducted
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle text-success fs-6"></i> Real-time status tracker generated
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle text-success fs-6"></i> GS1 compliant audit trail created
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="smt-card">
                    <div class="smt-card-body p-4">
                        <button type="submit" class="btn btn-teal btn-lg w-100 fw-bold text-white shadow-sm mb-2">
                            <i class="bi bi-send-check me-1"></i> Confirm & Dispatch Consignment
                        </button>
                        <a href="{{ route('manufacturer.shipments.index') }}" class="btn btn-outline-secondary w-100">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function generateTrackingCode() {
    const dateStr = new Date().toISOString().slice(0,10).replace(/-/g, '');
    const randStr = Math.random().toString(36).substring(2, 8).toUpperCase();
    document.getElementById('tracking_number').value = 'TRK-' + dateStr + '-' + randStr;
}

function handleBatchChange() {
    const select = document.getElementById('batch_select');
    const selectedOption = select.options[select.selectedIndex];
    const infoBox = document.getElementById('batch_info_box');
    const dispatchQty = document.getElementById('dispatch_qty');

    if (select.value) {
        const product = selectedOption.getAttribute('data-product');
        const free = parseInt(selectedOption.getAttribute('data-free')) || 0;
        const expiry = selectedOption.getAttribute('data-expiry');

        document.getElementById('info_product_name').innerText = product;
        document.getElementById('info_expiry').innerText = expiry;
        document.getElementById('info_free_stock').innerText = free.toLocaleString() + ' units';

        dispatchQty.max = free;
        if (parseInt(dispatchQty.value) > free) {
            dispatchQty.value = free;
        }

        infoBox.style.display = 'block';
    } else {
        infoBox.style.display = 'none';
    }
}

function toggleReceiverType() {
    const isReg = document.getElementById('rcv_reg').checked;
    const wrapper = document.getElementById('registered_receiver_wrapper');
    const nameInput = document.getElementById('receiver_name');

    if (isReg) {
        wrapper.style.display = 'block';
    } else {
        wrapper.style.display = 'none';
        document.getElementById('receiver_id').value = '';
    }
}

function fillRegisteredAddress() {
    const select = document.getElementById('receiver_id');
    const selectedOption = select.options[select.selectedIndex];
    if (select.value) {
        const name = selectedOption.getAttribute('data-name');
        const address = selectedOption.getAttribute('data-address');
        document.getElementById('receiver_name').value = name;
        if (address && address !== 'null') {
            document.getElementById('destination_address').value = address;
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('batch_select').value) {
        handleBatchChange();
    }
});
</script>
@endsection
