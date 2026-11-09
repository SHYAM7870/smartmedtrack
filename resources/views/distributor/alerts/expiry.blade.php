@extends('layouts.distributor')

@section('title', 'Batch Expiry & Pharmacovigilance Alerts | SmartMedTrack')
@section('page-title', 'Batch Expiry & Quality Alerts')
@section('page-subtitle', 'Warehouse Expiry Surveillance, FEFO/FIFO Inventory Rotation & Automated Quarantine Protocol')

@section('content')
    <!-- HEADER ACTION BAR -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-hourglass-bottom text-danger me-2"></i>Batch Expiry & Quality Alerts
            </h4>
            <p class="text-muted small mb-0">Track near-expiry and expired warehouse batches, enforce FIFO rotation, and quarantine at-risk medicine.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('distributor.alerts.low-stock') }}" class="btn btn-outline-warning rounded-3 fw-semibold shadow-sm text-dark" style="font-size: 0.85rem;">
                <i class="bi bi-layer-backward me-1.5"></i> Low Stock Alerts
            </a>
            <a href="{{ route('distributor.inventory.index') }}" class="btn btn-teal text-white rounded-3 fw-semibold shadow-sm" style="font-size: 0.85rem;">
                <i class="bi bi-boxes me-1.5"></i> Manage Full Inventory
            </a>
        </div>
    </div>

    <!-- KPI SUMMARY ROW -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title text-danger">Expired Batches</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-calendar-x-fill"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ $stats['expired'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Batches</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">Immediate Quarantine</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title text-warning">Critical (&le; 30 Days)</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-exclamation-octagon-fill"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-warning);">{{ $stats['critical_30'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Batches</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">Expiring in 30 Days</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title" style="color: var(--smt-info);">Warning (&le; 60 Days)</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-clock-history"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-info);">{{ $stats['warning_60'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Batches</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold">Priority Dispense Window</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">At-Risk Stock Volume</span>
                    <div class="kpi-icon-wrap icon-tile-navy"><i class="bi bi-box-seam-fill"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($stats['total_risk_stock'] ?? 0) }} <span class="fs-6 fw-bold text-muted">Units</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-slate px-2.5 py-1 rounded-pill fw-bold">Holding Value at Risk</span>
                </div>
            </div>
        </div>
    </div>

    <!-- EXPIRY SURVEILLANCE TABLE CARD -->
    <div class="card border-0 mb-4">
        <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-calendar-x text-danger me-1.5"></i> Warehouse Batch Expiry Surveillance
                </h6>
                <small class="text-muted" style="font-size: 11px;">Enforce pharmacovigilance safety regulations and lock expired lots into secure holding</small>
            </div>
            <form method="GET" action="{{ route('distributor.alerts.expiry') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 240px;">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search Item, Batch..." value="{{ request('search') }}">
                </div>
                <select name="timeframe" class="form-select form-select-sm" style="width: 190px;" onchange="this.form.submit()">
                    <option value="all" {{ request('timeframe') == 'all' ? 'selected' : '' }}>All Monitored (&le; 180 Days)</option>
                    <option value="expired" {{ request('timeframe') == 'expired' ? 'selected' : '' }}>Expired Only</option>
                    <option value="30_days" {{ request('timeframe') == '30_days' ? 'selected' : '' }}>Critical (&le; 30 Days)</option>
                    <option value="60_days" {{ request('timeframe') == '60_days' ? 'selected' : '' }}>Warning (&le; 60 Days)</option>
                    <option value="90_days" {{ request('timeframe') == '90_days' ? 'selected' : '' }}>Notice (&le; 90 Days)</option>
                    <option value="180_days" {{ request('timeframe') == '180_days' ? 'selected' : '' }}>Monitored (&le; 180 Days)</option>
                </select>
                @if(request('search') || (request('timeframe') && request('timeframe') != 'all'))
                    <a href="{{ route('distributor.alerts.expiry') }}" class="btn btn-sm btn-outline-secondary rounded-3">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Medicine &amp; Dosage</th>
                            <th>Batch #</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                            <th>Stock Count</th>
                            <th>Status &amp; Risk</th>
                            <th class="text-end pe-4">Quarantine Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expiringItems as $item)
                            @php
                                $daysRemaining = $item->expiry_date ? now()->startOfDay()->diffInDays($item->expiry_date, false) : null;
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                    <small class="text-muted" style="font-size: 11px;">
                                        {{ $item->generic_name }} &bull; {{ $item->dosage_form }} {{ $item->strength }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-muted font-monospace fs-6">{{ $item->batch_number }}</span>
                                    <small class="text-muted d-block" style="font-size: 10px;">{{ $item->storage_location }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ optional($item->expiry_date)->format('M d, Y') }}</span>
                                </td>
                                <td>
                                    @if($daysRemaining !== null)
                                        @if($daysRemaining < 0)
                                            <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">EXPIRED ({{ abs($daysRemaining) }}d ago)</span>
                                        @elseif($daysRemaining <= 30)
                                            <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">{{ $daysRemaining }} days remaining</span>
                                        @elseif($daysRemaining <= 60)
                                            <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">{{ $daysRemaining }} days remaining</span>
                                        @elseif($daysRemaining <= 90)
                                            <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold">{{ $daysRemaining }} days remaining</span>
                                        @else
                                            <span class="badge badge-soft-slate px-2.5 py-1 rounded-pill fw-semibold">{{ $daysRemaining }} days remaining</span>
                                        @endif
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($item->current_stock) }}</span> <small class="text-muted">{{ $item->unit_of_measurement ?? 'units' }}</small>
                                </td>
                                <td>
                                    @if($item->status === 'recalled_quarantine')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-lock-fill me-1"></i> Quarantined Vault</span>
                                    @elseif($daysRemaining !== null && $daysRemaining < 0)
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-ban me-1"></i> Expired (Lock Req.)</span>
                                    @elseif($daysRemaining !== null && $daysRemaining <= 30)
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i> Critical Near-Expiry</span>
                                    @else
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-clock me-1"></i> Approaching Expiry</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($item->status !== 'recalled_quarantine' && $item->current_stock > 0)
                                        <button class="btn btn-sm btn-outline-danger rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#quarantineExpiryModal-{{ $item->id }}">
                                            <i class="bi bi-lock-fill me-1"></i> Quarantine Stock
                                        </button>
                                    @else
                                        <span class="badge badge-soft-success px-2.5 py-1 rounded-pill fw-bold"><i class="bi bi-shield-check me-1"></i> Secured</span>
                                    @endif

                                    <!-- Modal: Quarantine Expiry -->
                                    <div class="modal fade" id="quarantineExpiryModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered text-start">
                                            <form method="POST" action="{{ route('distributor.alerts.quarantine-expiry', $item->id) }}">
                                                @csrf
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h6 class="modal-title fw-bold text-danger">
                                                            <i class="bi bi-lock-fill me-2"></i>Quarantine Near-Expiry Batch Stock
                                                        </h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                                            <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                                            <div class="small text-muted font-monospace">Batch: {{ $item->batch_number }}</div>
                                                            <div class="small text-danger mt-1">Expiry Date: <strong>{{ optional($item->expiry_date)->format('M d, Y') }}</strong></div>
                                                            <div class="small mt-1">Stock to Lock: <strong>{{ number_format($item->current_stock) }} units</strong></div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Quarantine Storage Bay <span class="text-danger">*</span></label>
                                                            <input type="text" name="quarantine_location" class="form-control" value="Quarantine Vault Bay E-1" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Quarantine Reason / Compliance Log</label>
                                                            <textarea name="quarantine_reason" class="form-control" rows="2" placeholder="Quarantined to prevent dispensing expired stock..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger rounded-3 fw-semibold">Confirm Quarantine</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-check fs-2 text-success mb-2 opacity-50 d-block"></i>
                                    <p class="mb-0 fw-semibold">No expired or approaching expiry batches found matching criteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($expiringItems->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $expiringItems->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
