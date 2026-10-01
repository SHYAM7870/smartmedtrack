@extends('layouts.dashboard')

@section('title', 'Raw Material Details | SmartMedTrack')
@section('page-title', 'Raw Material Dossier')
@section('page-subtitle', 'Complete Lot Information, QA Records & Consumption Log')

@section('sidebar-menu')
    <a href="{{ route('manufacturer.dashboard') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('manufacturer.products.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.products.*') ? 'active' : '' }}">
        <i class="bi bi-capsule"></i>
        <span>Medicines & Products</span>
    </a>
    <a href="{{ route('manufacturer.rawmaterials.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.rawmaterials.*') ? 'active' : '' }}">
        <i class="bi bi-layers-half"></i>
        <span>Raw Materials</span>
    </a>
    <a href="{{ route('manufacturer.profile') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.profile') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        <span>Company Profile</span>
    </a>
@endsection

@section('content')
@php
    $daysLeft = now()->startOfDay()->diffInDays($material->expiry_date, false);
    $expired  = $daysLeft < 0;
    $nearExp  = !$expired && $daysLeft <= 90;
@endphp

<div class="row justify-content-center">
<div class="col-xl-11">

    @if (session('success_message'))
        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-check-circle-fill text-success"></i> {{ session('success_message') }}
        </div>
    @endif
    @if (session('info_message'))
        <div class="alert alert-info border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-info-circle-fill text-info"></i> {{ session('info_message') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
            <div class="d-flex align-items-center gap-3">
                <div style="width: 48px; height: 48px; background: rgba(99,102,241,0.1); color: #6366F1; border-radius: 12px;
                            display: flex; align-items: center; justify-content: center; font-size: 22px;">
                    <i class="bi bi-flask"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">{{ $material->material_name }}</h5>
                    <small class="text-muted font-monospace">Lot: {{ $material->lot_number }} · {{ $material->category }}</small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('manufacturer.rawmaterials.edit', $material->id) }}" class="btn btn-sm btn-primary px-3 rounded-2 fw-semibold" style="background: var(--smt-navy); border: none;">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                @if ($material->status === 'blocked')
                    <form method="POST" action="{{ route('manufacturer.rawmaterials.unblock', $material->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success px-3 rounded-2 fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Unblock
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('manufacturer.rawmaterials.block', $material->id) }}"
                          onsubmit="return confirm('Block this material lot?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2 fw-semibold">
                            <i class="bi bi-slash-circle me-1"></i> Block Material
                        </button>
                    </form>
                @endif
                <a href="{{ route('manufacturer.rawmaterials.index') }}" class="btn btn-sm btn-light border px-3 rounded-2 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <div class="card-body px-4 pt-3">
            <div class="row g-4">
                {{-- LEFT: EXPIRY METER + CONSUMPTION --}}
                <div class="col-md-4">
                    {{-- Expiry Status --}}
                    <div class="p-3 rounded-4 border mb-3 {{ $expired ? 'border-danger bg-danger-subtle' : ($nearExp ? 'border-warning bg-warning-subtle' : 'bg-light') }}">
                        <small class="text-muted d-block fw-semibold text-uppercase mb-1" style="font-size: 10px;">Expiry Status</small>
                        @if ($expired)
                            <h5 class="fw-bold text-danger mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i> EXPIRED</h5>
                            <small class="text-danger">{{ abs($daysLeft) }} days past expiry — {{ $material->expiry_date->format('d M Y') }}</small>
                        @elseif ($nearExp)
                            <h5 class="fw-bold text-warning-emphasis mb-0"><i class="bi bi-clock-history me-1"></i> Near Expiry</h5>
                            <small class="text-warning-emphasis">{{ $daysLeft }} days remaining — {{ $material->expiry_date->format('d M Y') }}</small>
                        @else
                            <h5 class="fw-bold text-success mb-0"><i class="bi bi-check-circle-fill me-1"></i> Valid</h5>
                            <small class="text-muted">{{ $daysLeft }} days remaining — {{ $material->expiry_date->format('d M Y') }}</small>
                        @endif
                    </div>

                    {{-- Consumption Progress Bar --}}
                    <div class="p-3 bg-light rounded-4 border mb-3">
                        <small class="text-muted d-block fw-semibold text-uppercase mb-2" style="font-size: 10px;">Consumption Tracker</small>
                        @php
                            $pct = $material->quantity_received > 0
                                 ? round(($material->quantity_consumed / $material->quantity_received) * 100, 1)
                                 : 0;
                        @endphp
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Used: <strong>{{ number_format($material->quantity_consumed, 3) }} {{ $material->unit }}</strong></span>
                            <span class="text-muted">{{ $pct }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-teal" role="progressbar" style="width: {{ $pct }}%; background: var(--smt-teal);" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="mt-2 small">
                            Available: <strong>{{ number_format($material->quantity_available, 3) }} {{ $material->unit }}</strong> /
                            Total: {{ number_format($material->quantity_received, 3) }} {{ $material->unit }}
                        </div>
                    </div>

                    {{-- Record Consumption Form --}}
                    @if ($material->status !== 'blocked' && $material->status !== 'depleted' && !$expired)
                    <div class="p-3 bg-light rounded-4 border">
                        <small class="text-muted d-block fw-semibold text-uppercase mb-2" style="font-size: 10px;">Record Consumption</small>
                        <form method="POST" action="{{ route('manufacturer.rawmaterials.consume', $material->id) }}">
                            @csrf
                            <div class="d-flex gap-2">
                                <input type="number" name="consume_qty" step="0.001" min="0.001"
                                       max="{{ $material->quantity_available }}"
                                       class="form-control form-control-sm @error('consume_qty') is-invalid @enderror"
                                       placeholder="Qty ({{ $material->unit }})">
                                <button type="submit" class="btn btn-sm btn-primary fw-bold px-3 rounded-2" style="background:var(--smt-navy); border:none; white-space:nowrap;">
                                    <i class="bi bi-dash-circle me-1"></i> Consume
                                </button>
                            </div>
                            @error('consume_qty')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </form>
                    </div>
                    @endif
                </div>

                {{-- RIGHT: DETAIL GRID --}}
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Supplier</small>
                                <span class="fw-bold text-dark">{{ $material->supplier_name }}</span>
                                @if ($material->country_of_origin)<small class="d-block text-muted">{{ $material->country_of_origin }}</small>@endif
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Supplier Contact</small>
                                <span class="fw-bold text-dark">{{ $material->supplier_contact ?? '—' }}</span>
                                @if ($material->supplier_email)<small class="d-block text-muted">{{ $material->supplier_email }}</small>@endif
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Lot Number</small>
                                <span class="fw-bold font-monospace text-dark">{{ $material->lot_number }}</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Invoice / PO</small>
                                <span class="fw-bold text-dark">{{ $material->invoice_number ?? '—' }}</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Received Date</small>
                                <span class="fw-bold text-dark">{{ $material->received_date->format('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Storage Location</small>
                                <span class="fw-bold text-dark">{{ $material->storage_location ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Storage Conditions</small>
                                <span class="fw-bold text-dark">{{ $material->storage_conditions ?? '—' }}</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">QA Status</small>
                                @php $qa = ['approved'=>'success','pending_qa'=>'warning','under_test'=>'info','rejected'=>'danger','quarantined'=>'secondary'];
                                     $qLabel = ['approved'=>'Approved','pending_qa'=>'Pending QA','under_test'=>'Under Test','rejected'=>'Rejected','quarantined'=>'Quarantined'];
                                @endphp
                                <span class="badge bg-{{ $qa[$material->quality_status] ?? 'secondary' }}-subtle text-{{ $qa[$material->quality_status] ?? 'secondary' }} px-2 py-1 rounded-pill">
                                    {{ $qLabel[$material->quality_status] ?? $material->quality_status }}
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Stock Status</small>
                                @php $st = ['available'=>'success','in_use'=>'primary','depleted'=>'secondary','blocked'=>'danger','expired'=>'dark'];
                                     $stLabel = ['available'=>'Available','in_use'=>'In Use','depleted'=>'Depleted','blocked'=>'BLOCKED','expired'=>'Expired'];
                                @endphp
                                <span class="badge bg-{{ $st[$material->status] ?? 'secondary' }}-subtle text-{{ $st[$material->status] ?? 'secondary' }} px-2 py-1 rounded-pill fw-bold">
                                    {{ $stLabel[$material->status] ?? $material->status }}
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            @if ($material->coa_document)
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">CoA Document</small>
                                <a href="{{ asset('storage/' . $material->coa_document) }}" target="_blank"
                                   class="badge bg-primary-subtle text-primary text-decoration-none px-2 py-1">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> View Certificate of Analysis
                                </a>
                            </div>
                            @endif
                        </div>
                        @if ($material->defect_remarks)
                        <div class="col-12">
                            <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">⚠ Defect Remarks</small>
                                <span class="text-danger fw-medium">{{ $material->defect_remarks }}</span>
                            </div>
                        </div>
                        @endif
                        @if ($material->notes)
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:10px;">Notes</small>
                                <span class="text-dark small">{{ $material->notes }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
