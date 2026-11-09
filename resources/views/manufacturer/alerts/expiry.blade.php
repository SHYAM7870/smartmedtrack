@extends('layouts.manufacturer')

@section('title', 'Expiry Alerts & Surveillance | SmartMedTrack')
@section('page-title', 'Expiry Surveillance & Alert Hub')
@section('page-subtitle', 'Proactive Multi-Tier Shelf-Life Surveillance, Critical Expiry Windows & Automated Quarantine Protocols')

@section('content')
    <!-- Expiry Alert Severity Cards -->
    <div class="row g-3 mb-4">
        <!-- Expired Items -->
        <div class="col-6 col-md-4">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title text-danger">
                        <i class="bi bi-x-octagon-fill me-1"></i> Expired (Past Expiry)
                    </span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(197, 55, 55, 0.1); color: #C53737;">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                </div>
                <div class="smt-kpi-value text-danger">
                    {{ number_format($stats['expired_batches'] + $stats['expired_raw']) }}
                </div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-danger">Do Not Dispense</span>
                    <span class="text-muted small">
                        {{ $stats['expired_batches'] }} Batches • {{ $stats['expired_raw'] }} Raw Lots
                    </span>
                </div>
            </div>
        </div>

        <!-- Critical Expiry (0 - 30 Days) -->
        <div class="col-6 col-md-4">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title" style="color: #986400;">
                        <i class="bi bi-hourglass-bottom me-1"></i> Critical (≤ 30 Days)
                    </span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(152, 100, 0, 0.1); color: #986400;">
                        <i class="bi bi-hourglass-bottom"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #986400;">
                    {{ number_format($stats['critical_30_batches'] + $stats['critical_30_raw']) }}
                </div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-warning">Priority Disposition</span>
                    <span class="text-muted small">
                        {{ $stats['critical_30_batches'] }} Batches • {{ $stats['critical_30_raw'] }} Raw Lots
                    </span>
                </div>
            </div>
        </div>

        <!-- Warning (31 - 90 Days) -->
        <div class="col-6 col-md-4">
            <div class="smt-kpi-card">
                <div class="smt-kpi-header">
                    <span class="smt-kpi-title" style="color: #315FC4;">
                        <i class="bi bi-calendar-range me-1"></i> Warning (≤ 90 Days)
                    </span>
                    <div class="smt-kpi-icon-wrap" style="background: rgba(49, 95, 196, 0.1); color: #315FC4;">
                        <i class="bi bi-calendar-range"></i>
                    </div>
                </div>
                <div class="smt-kpi-value" style="color: #315FC4;">
                    {{ number_format($stats['warning_90_batches'] + $stats['warning_90_raw']) }}
                </div>
                <div class="smt-kpi-footer">
                    <span class="smt-badge smt-badge-info">Under Watch</span>
                    <span class="text-muted small">
                        {{ $stats['warning_90_batches'] }} Batches • {{ $stats['warning_90_raw'] }} Raw Lots
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.alerts.expiry') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search batch, raw material, or lot code..." value="{{ request('search') }}" style="background-color: var(--smt-card-bg); color: var(--smt-text-dark); border-color: var(--smt-card-border);">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="timeframe" class="form-select form-select-sm" onchange="this.form.submit()" style="background-color: var(--smt-card-bg); color: var(--smt-text-dark); border-color: var(--smt-card-border);">
                        <option value="all" {{ request('timeframe', 'all') === 'all' ? 'selected' : '' }}>All Active Expiry Alerts (180 Days)</option>
                        <option value="expired" {{ request('timeframe') === 'expired' ? 'selected' : '' }}>Expired (Past Shelf Life)</option>
                        <option value="30_days" {{ request('timeframe') === '30_days' ? 'selected' : '' }}>Expiring in 30 Days (Critical)</option>
                        <option value="60_days" {{ request('timeframe') === '60_days' ? 'selected' : '' }}>Expiring in 60 Days</option>
                        <option value="90_days" {{ request('timeframe') === '90_days' ? 'selected' : '' }}>Expiring in 90 Days</option>
                        <option value="180_days" {{ request('timeframe') === '180_days' ? 'selected' : '' }}>Expiring in 180 Days</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()" style="background-color: var(--smt-card-bg); color: var(--smt-text-dark); border-color: var(--smt-card-border);">
                        <option value="all" {{ request('type', 'all') === 'all' ? 'selected' : '' }}>All Inventory (Batches & Raw)</option>
                        <option value="batches" {{ request('type') === 'batches' ? 'selected' : '' }}>Finished Product Batches Only</option>
                        <option value="raw_materials" {{ request('type') === 'raw_materials' ? 'selected' : '' }}>Active Raw Materials Only</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2 justify-content-end">
                    @if(request()->hasAny(['search', 'timeframe', 'type']))
                        <a href="{{ route('manufacturer.alerts.expiry') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="Clear Filters">
                            <i class="bi bi-x-circle me-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Section 1: Finished Product Batches Surveillance -->
    @if($type !== 'raw_materials')
        <div class="smt-card mb-4">
            <div class="smt-card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background: rgba(13, 148, 136, 0.1); color: #0D9488;">
                        <i class="bi bi-boxes"></i>
                    </span>
                    <span class="smt-card-title">Expiring Finished Product Batches</span>
                </div>
                <span class="smt-badge smt-badge-warning">{{ $expiringBatches->count() }} Batches Flagged</span>
            </div>
            <div class="table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Batch Number</th>
                            <th>Medicine / Product</th>
                            <th>On-Hand Stock</th>
                            <th>Manufactured</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                            <th>Risk Tier</th>
                            <th>Batch Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expiringBatches as $batch)
                            @php
                                $days = $batch->days_to_expiry;
                            @endphp
                            <tr>
                                <td class="ps-4 font-monospace fw-bold">
                                    <a href="{{ route('manufacturer.batches.show', $batch->id) }}" class="text-decoration-none" style="color: #0D9488;">
                                        {{ $batch->batch_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $batch->product->product_name ?? 'Medicine' }}</div>
                                    <small class="text-muted">{{ $batch->product->dosage_form ?? '' }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($batch->quantity) }}</span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    {{ $batch->manufacturing_date ? $batch->manufacturing_date->format('d M, Y') : 'N/A' }}
                                </td>
                                <td>
                                    <div class="fw-bold {{ $days < 0 ? 'text-danger' : ($days <= 30 ? 'text-warning' : 'text-dark') }}">
                                        {{ $batch->expiry_date ? $batch->expiry_date->format('d M, Y') : 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    @if($days < 0)
                                        <span class="smt-badge smt-badge-danger">Expired ({{ abs($days) }}d ago)</span>
                                    @elseif($days === 0)
                                        <span class="smt-badge smt-badge-danger">Expires Today!</span>
                                    @elseif($days <= 30)
                                        <span class="smt-badge smt-badge-warning">{{ $days }} days left</span>
                                    @elseif($days <= 90)
                                        <span class="smt-badge smt-badge-info">{{ $days }} days left</span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">{{ $days }} days</span>
                                    @endif
                                </td>
                                <td>
                                    @if($days < 0)
                                        <span class="smt-badge smt-badge-danger">
                                            <i class="bi bi-x-circle-fill me-1"></i> Critical Expired
                                        </span>
                                    @elseif($days <= 30)
                                        <span class="smt-badge smt-badge-warning">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> High Priority
                                        </span>
                                    @elseif($days <= 90)
                                        <span class="smt-badge smt-badge-info">
                                            Moderate Alert
                                        </span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">
                                            Early Notice
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($batch->status === 'active')
                                        <span class="smt-badge smt-badge-success">Active</span>
                                    @elseif($batch->status === 'quarantined')
                                        <span class="smt-badge smt-badge-warning">Quarantined</span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">{{ ucfirst($batch->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-1">
                                        @if($batch->status !== 'quarantined')
                                            <form action="{{ route('manufacturer.alerts.batches.quarantine', $batch->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning px-2 py-1 rounded-pill" title="Move to Quarantine" onclick="return confirm('Quarantine Batch #{{ $batch->batch_number }} to halt distribution?');">
                                                    <i class="bi bi-shield-lock"></i> Quarantine
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('manufacturer.batches.show', $batch->id) }}" class="btn btn-sm btn-outline-primary px-2 py-1 rounded-pill" title="Extend / Inspect Batch">
                                            <i class="bi bi-calendar-event"></i> Inspect
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-check-circle fs-2 text-teal opacity-75 d-block mb-2"></i>
                                    <div>No finished product batches matching the selected expiration criteria.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Section 2: Active Raw Materials Surveillance -->
    @if($type !== 'batches')
        <div class="smt-card">
            <div class="smt-card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background: rgba(13, 148, 136, 0.1); color: #0D9488;">
                        <i class="bi bi-layers-half"></i>
                    </span>
                    <span class="smt-card-title">Expiring Active Raw Materials & APIs</span>
                </div>
                <span class="smt-badge smt-badge-warning">{{ $expiringRawMaterials->count() }} Raw Lots Flagged</span>
            </div>
            <div class="table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Material Code</th>
                            <th>Material Name</th>
                            <th>Lot Number</th>
                            <th>Available Stock</th>
                            <th>Received Date</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                            <th>Risk Tier</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expiringRawMaterials as $raw)
                            @php
                                $days = $raw->days_to_expiry;
                            @endphp
                            <tr>
                                <td class="ps-4 font-monospace fw-bold">
                                    <a href="{{ route('manufacturer.rawmaterials.show', $raw->id) }}" class="text-decoration-none" style="color: #0D9488;">
                                        {{ $raw->material_code }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $raw->material_name }}</div>
                                    <small class="text-muted">{{ $raw->category }}</small>
                                </td>
                                <td>
                                    <span class="smt-badge smt-badge-neutral font-monospace">{{ $raw->lot_number }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($raw->quantity_available, 2) }}</span> <small class="text-muted">{{ $raw->unit }}</small>
                                </td>
                                <td>
                                    {{ $raw->received_date ? $raw->received_date->format('d M, Y') : 'N/A' }}
                                </td>
                                <td>
                                    <div class="fw-bold {{ $days < 0 ? 'text-danger' : ($days <= 30 ? 'text-warning' : 'text-dark') }}">
                                        {{ $raw->expiry_date ? $raw->expiry_date->format('d M, Y') : 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    @if($days < 0)
                                        <span class="smt-badge smt-badge-danger">Expired ({{ abs($days) }}d ago)</span>
                                    @elseif($days === 0)
                                        <span class="smt-badge smt-badge-danger">Expires Today!</span>
                                    @elseif($days <= 30)
                                        <span class="smt-badge smt-badge-warning">{{ $days }} days left</span>
                                    @elseif($days <= 90)
                                        <span class="smt-badge smt-badge-info">{{ $days }} days left</span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">{{ $days }} days</span>
                                    @endif
                                </td>
                                <td>
                                    @if($days < 0)
                                        <span class="smt-badge smt-badge-danger">
                                            <i class="bi bi-x-circle-fill me-1"></i> Expired Lot
                                        </span>
                                    @elseif($days <= 30)
                                        <span class="smt-badge smt-badge-warning">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> High Priority
                                        </span>
                                    @else
                                        <span class="smt-badge smt-badge-info">
                                            Moderate Alert
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('manufacturer.rawmaterials.show', $raw->id) }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Inspect Lot
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-check-circle fs-2 text-teal opacity-75 d-block mb-2"></i>
                                    <div>No raw materials matching the selected expiration criteria.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
