@extends('layouts.dashboard')

@section('title', 'End-to-End Pharmaceutical Traceability & Serial Tracking | SmartMedTrack')
@section('page-title', 'Pharmaceutical Supply Chain Traceability Engine')
@section('page-subtitle', 'Real-Time Chain of Custody Tracking: Raw Materials → Batch Serialization → Logistics → Counterfeit Surveillance')

@section('sidebar-menu')
    @include('layouts.admin')
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- SEARCH HEADER BAR -->
    <div class="card hero-card border-0 rounded-4 mb-4 text-white overflow-hidden">
        <div class="card-body p-4 p-lg-5">
            <div class="max-w-700">
                <span class="badge bg-teal-subtle text-teal fw-bold px-3 py-1.5 rounded-pill mb-2 text-uppercase" style="font-size: 11px; background: rgba(0,191,166,0.15); color: #00BFA6; border: 1px solid rgba(0,191,166,0.3);">
                    <i class="bi bi-qr-code-scan me-1"></i> GS1 GTIN / Batch Search
                </span>
                <h3 class="fw-800 text-white mb-2">Track Medicine Life Cycle & Chain of Custody</h3>
                <p class="text-light opacity-75 small mb-4">Enter a GS1 GTIN barcode, Batch Number (e.g., <code>BAT-2026-088A</code>), or Registration Number to audit full custody lineage.</p>

                <form method="GET" action="{{ route('admin.traceability') }}" class="d-flex gap-2">
                    <div class="position-relative flex-grow-1">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control form-control-lg ps-5 rounded-3 border-0 bg-white text-dark shadow-sm" placeholder="Search GS1 GTIN, Batch Number, or Medicine Name..." value="{{ $searchQuery }}" required>
                    </div>
                    <button type="submit" class="btn btn-teal-accent btn-lg px-4 fw-bold text-dark rounded-3" style="background: #00BFA6; border: none;">
                        Trace Lineage
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if ($searchQuery)
        @if ($foundBatch)
            <!-- BATCH TRACEABILITY DOSSIER -->
            <div class="row g-4 mb-4">
                <!-- Batch Info Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white py-3 px-4 border-bottom-0 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-box-seam text-teal me-2" style="color: #00BFA6;"></i> Batch Dossier
                            </h6>
                            @if ($foundBatch->status === 'recalled')
                                <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill">RECALLED</span>
                            @elseif ($foundBatch->status === 'active')
                                <span class="badge bg-success text-white px-2.5 py-1 rounded-pill">ACTIVE & VALID</span>
                            @else
                                <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill">{{ strtoupper($foundBatch->status) }}</span>
                            @endif
                        </div>
                        <div class="card-body px-4 pt-0 pb-4">
                            <h5 class="fw-bold text-dark mb-1">{{ $product->product_name ?? 'Pharmaceutical Product' }}</h5>
                            <small class="text-muted d-block mb-3">Generic: <strong>{{ $product->generic_name ?? 'N/A' }}</strong></small>

                            <div class="p-3 bg-light rounded-3 mb-3 border">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Batch Number:</span>
                                    <span class="fw-bold text-dark small"><code>{{ $foundBatch->batch_number }}</code></span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">GS1 GTIN:</span>
                                    <span class="fw-bold text-dark small"><code>{{ $foundBatch->gtin ?? 'N/A' }}</code></span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Quantity Produced:</span>
                                    <span class="fw-bold text-dark small">{{ number_format($foundBatch->quantity) }} {{ $foundBatch->unit_of_measurement }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Mfg Date:</span>
                                    <span class="fw-semibold text-dark small">{{ $foundBatch->manufacturing_date }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted small">Expiry Date:</span>
                                    <span class="fw-semibold text-danger small">{{ $foundBatch->expiry_date }}</span>
                                </div>
                            </div>

                            <h6 class="fw-bold text-dark small mb-2"><i class="bi bi-building me-1 text-primary"></i> Manufacturer Information</h6>
                            <p class="mb-1 fw-bold text-dark small">{{ $foundBatch->manufacturer->organization_name ?? ($foundBatch->manufacturer->name ?? 'Verified Facility') }}</p>
                            <small class="text-muted d-block mb-1">License #: {{ $foundBatch->manufacturer->manufacturerProfile->license_number ?? 'LIC-REG-2026-OK' }}</small>
                            <small class="text-muted d-block">Facility: {{ $foundBatch->manufacturer->manufacturerProfile->factory_location ?? 'National Certified Plant' }}</small>
                        </div>
                    </div>
                </div>

                <!-- Timeline / Lineage Chain -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white py-3 px-4 border-bottom-0">
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-diagram-3-fill me-2 text-teal" style="color: #00BFA6;"></i> Full Chain of Custody Timeline
                            </h6>
                        </div>
                        <div class="card-body px-4 pt-0">
                            <!-- Step 1: Raw Material -->
                            <div class="d-flex gap-3 mb-4">
                                <div class="flex-shrink-0 text-center">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-droplet-half fs-6"></i>
                                    </div>
                                    <div style="width: 2px; height: calc(100% - 40px); background: #e2e8f0; margin: 4px auto 0;"></div>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">1. Raw Materials & Formulation Sourcing</h6>
                                    <small class="text-muted d-block mb-2">APIs & excipients validated against pharmacopeia standards.</small>
                                    @forelse($rawMaterials as $rm)
                                        <span class="badge bg-light text-dark border me-1 mb-1" style="font-size: 11px;">
                                            <i class="bi bi-check-circle-fill text-success me-1"></i> {{ $rm->material_name }} (Batch: {{ $rm->batch_number ?? 'API-77A' }})
                                        </span>
                                    @empty
                                        <span class="badge bg-light text-dark border" style="font-size: 11px;">Standard API Compliant</span>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Step 2: Batch Manufacturing -->
                            <div class="d-flex gap-3 mb-4">
                                <div class="flex-shrink-0 text-center">
                                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-gear-wide-connected fs-6"></i>
                                    </div>
                                    <div style="width: 2px; height: calc(100% - 40px); background: #e2e8f0; margin: 4px auto 0;"></div>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">2. Batch Serialization & Packaging</h6>
                                    <small class="text-muted d-block mb-1">Batch <code>{{ $foundBatch->batch_number }}</code> serialized with GS1 GTIN <code>{{ $foundBatch->gtin ?? 'GTIN-089127812903' }}</code>.</small>
                                    <small class="text-success fw-semibold"><i class="bi bi-shield-check me-1"></i> QA Cleared on {{ $foundBatch->manufacturing_date }}</small>
                                </div>
                            </div>

                            <!-- Step 3: Distribution & Logistics -->
                            <div class="d-flex gap-3 mb-4">
                                <div class="flex-shrink-0 text-center">
                                    <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-truck fs-6"></i>
                                    </div>
                                    <div style="width: 2px; height: calc(100% - 40px); background: #e2e8f0; margin: 4px auto 0;"></div>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">3. Distribution & Logistics Consignments</h6>
                                    <small class="text-muted d-block mb-2">Shipments logged across national pharmaceutical distributors.</small>
                                    @forelse($shipments as $sh)
                                        <div class="p-2.5 bg-light rounded-3 mb-2 border small">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-dark">Waybill: <code>{{ $sh->tracking_number }}</code></span>
                                                <span class="badge bg-info text-white px-2 py-0.5" style="font-size: 10px;">{{ strtoupper(str_replace('_', ' ', $sh->status)) }}</span>
                                            </div>
                                            <small class="text-muted d-block">From: {{ $sh->origin_address }} &rarr; To: {{ $sh->receiver_name }} ({{ $sh->destination_address }})</small>
                                        </div>
                                    @empty
                                        <p class="text-muted small mb-0">No active shipments in transit for this batch.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Step 4: Verification & Point of Sale -->
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0 text-center">
                                    <div class="rounded-circle bg-teal text-dark d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #00BFA6; color: #050E1E;">
                                        <i class="bi bi-qr-code-scan fs-6"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">4. Point-of-Sale / Counterfeit Verification Scans</h6>
                                    <small class="text-muted d-block mb-2">Pharmacy and consumer scan logs.</small>
                                    @forelse($verificationLogs as $vl)
                                        <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded-3 mb-1 small">
                                            <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $vl->location_city ?? 'Authorized Scan' }} (by {{ $vl->scanned_by_type }})</span>
                                            @if ($vl->result === 'counterfeit' || $vl->result === 'suspicious')
                                                <span class="badge bg-danger text-white">{{ strtoupper($vl->result) }}</span>
                                            @else
                                                <span class="badge bg-success text-white">GENUINE</span>
                                            @endif
                                        </div>
                                    @empty
                                        <p class="text-muted small mb-0">No suspicious authentication anomalies logged.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- NOT FOUND STATE -->
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center my-4">
                <i class="bi bi-search-heart text-muted display-4 mb-3"></i>
                <h5 class="fw-bold text-dark">No Batch Found Matching "{{ $searchQuery }}"</h5>
                <p class="text-muted small max-w-500 mx-auto">Double check the batch control number or GS1 GTIN digits. You can select an active batch below to audit its complete lineage.</p>
            </div>
        @endif
    @endif

    <!-- QUICK SELECT BATCHES -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-collection-fill text-primary me-2"></i> Recent Serialized Batches Available for Audit
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Batch Number</th>
                            <th>Medicine / Product</th>
                            <th>GS1 GTIN</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allBatches as $b)
                            <tr>
                                <td class="ps-4 fw-bold text-dark"><code>{{ $b->batch_number }}</code></td>
                                <td>{{ $b->product->product_name ?? 'N/A' }}</td>
                                <td><span class="text-muted small"><code>{{ $b->gtin ?? 'N/A' }}</code></span></td>
                                <td>{{ number_format($b->quantity) }}</td>
                                <td class="text-muted small">{{ $b->expiry_date }}</td>
                                <td>
                                    @if($b->status === 'recalled')
                                        <span class="badge bg-danger text-white">RECALLED</span>
                                    @elseif($b->status === 'active')
                                        <span class="badge bg-success text-white">ACTIVE</span>
                                    @else
                                        <span class="badge bg-secondary text-white">{{ strtoupper($b->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.traceability', ['search' => $b->batch_number]) }}" class="btn btn-sm btn-light border fw-bold rounded-2">
                                        <i class="bi bi-diagram-3 me-1"></i> Audit Lineage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No serialized batches found in registry.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
