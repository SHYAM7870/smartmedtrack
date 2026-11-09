@extends('layouts.distributor')

@section('title', 'Low Stock & Reorder Alerts | SmartMedTrack')
@section('page-title', 'Low Stock & Reorder Alerts')
@section('page-subtitle', 'Real-time Warehouse Safety Thresholds, Depletion Warnings & Automated Reorder Configuration')

@section('content')
    <!-- HEADER ACTION BAR -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-layer-backward text-warning me-2"></i>Low Stock & Reorder Alerts
            </h4>
            <p class="text-muted small mb-0">Monitor warehouse SKUs falling below minimum safety threshold levels and configure reorder triggers.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('distributor.alerts.expiry') }}" class="btn btn-outline-danger rounded-3 fw-semibold shadow-sm" style="font-size: 0.85rem;">
                <i class="bi bi-hourglass-bottom me-1.5"></i> View Expiry Alerts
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
                    <span class="kpi-title text-danger">Out of Stock</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-slash-circle-fill"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ $stats['out_of_stock'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Items</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">Immediate Stockout</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title text-warning">Critical Low (&le; 50% Threshold)</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-warning);">{{ $stats['critical_low'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Items</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">Critical Buffer Breach</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title" style="color: var(--smt-teal);">Total Reorder Needed</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-cart-plus-fill"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-teal);">{{ $stats['total_low_stock'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Items</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold">Replenishment Action</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Active SKUs</span>
                    <div class="kpi-icon-wrap icon-tile-navy"><i class="bi bi-building-fill-check"></i></div>
                </div>
                <div class="kpi-value">{{ $stats['total_items'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Catalog</span></div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-slate px-2.5 py-1 rounded-pill fw-bold">Monitored Holdings</span>
                </div>
            </div>
        </div>
    </div>

    <!-- LOW STOCK INVENTORY TABLE CARD -->
    <div class="card border-0 mb-4">
        <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-bell-fill text-warning me-1.5"></i> Warehouse SKUs Requiring Replenishment
                </h6>
                <small class="text-muted" style="font-size: 11px;">Configure reorder points to prevent distribution stockouts to retail pharmacies</small>
            </div>
            <form method="GET" action="{{ route('distributor.alerts.low-stock') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 240px;">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search Item, Batch..." value="{{ request('search') }}">
                </div>
                <select name="severity" class="form-select form-select-sm" style="width: 190px;" onchange="this.form.submit()">
                    <option value="all">All Low Stock Alert Levels</option>
                    <option value="out_of_stock" {{ request('severity') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock (0)</option>
                    <option value="critical" {{ request('severity') == 'critical' ? 'selected' : '' }}>Critical (&le; 50% Threshold)</option>
                    <option value="reorder_needed" {{ request('severity') == 'reorder_needed' ? 'selected' : '' }}>Below Reorder Level</option>
                </select>
                @if(request('search') || (request('severity') && request('severity') != 'all'))
                    <a href="{{ route('distributor.alerts.low-stock') }}" class="btn btn-sm btn-outline-secondary rounded-3">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Medicine / Item</th>
                            <th>Batch &amp; Expiry</th>
                            <th>Storage Location</th>
                            <th>Current Stock</th>
                            <th>Reorder Threshold</th>
                            <th>Alert Level</th>
                            <th class="text-end pe-4">Threshold Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockItems as $item)
                            @php
                                $stock = $item->current_stock;
                                $threshold = $item->reorder_level;
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                    <small class="text-muted" style="font-size: 11px;">
                                        {{ $item->generic_name }} &bull; <span class="badge bg-secondary-subtle text-muted">{{ $item->category }}</span>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-muted font-monospace">{{ $item->batch_number }}</span>
                                    <small class="text-muted d-block" style="font-size: 10px;">Exp: {{ optional($item->expiry_date)->format('M d, Y') ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark small"><i class="bi bi-geo-alt text-teal me-1"></i> {{ $item->storage_location ?? 'Bay Not Set' }}</span>
                                </td>
                                <td>
                                    @if($stock <= 0)
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">0 {{ $item->unit_of_measurement ?? 'units' }}</span>
                                    @elseif($stock <= ($threshold * 0.5))
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">{{ number_format($stock) }} {{ $item->unit_of_measurement ?? 'units' }}</span>
                                    @else
                                        <span class="badge badge-soft-slate px-2.5 py-1 rounded-pill fw-semibold">{{ number_format($stock) }} {{ $item->unit_of_measurement ?? 'units' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($threshold) }}</span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    @if($stock <= 0)
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-x-circle-fill me-1"></i> Out of Stock
                                        </span>
                                    @elseif($stock <= ($threshold * 0.5))
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-exclamation-octagon-fill me-1"></i> Critical Low
                                        </span>
                                    @else
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-bell-fill me-1"></i> Reorder Required
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-teal rounded-3" data-bs-toggle="modal" data-bs-target="#editThresholdModal-{{ $item->id }}">
                                        <i class="bi bi-sliders me-1"></i>
                                    </button>

                                    <!-- Modal: Edit Reorder Level -->
                                    <div class="modal fade" id="editThresholdModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered text-start">
                                            <form method="POST" action="{{ route('distributor.alerts.reorder-level', $item->id) }}">
                                                @csrf
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h6 class="modal-title fw-bold text-dark">
                                                            <i class="bi bi-sliders text-teal me-2"></i>Configure Safety Reorder Threshold
                                                        </h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                                            <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                                            <div class="small text-muted font-monospace">Batch: {{ $item->batch_number }}</div>
                                                            <div class="small mt-1">Current Stock: <strong class="text-teal">{{ number_format($item->current_stock) }} units</strong></div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Reorder Alert Level (Units) <span class="text-danger">*</span></label>
                                                            <input type="number" name="reorder_level" class="form-control" value="{{ $item->reorder_level }}" min="0" required>
                                                            <div class="text-muted mt-1" style="font-size: 11px;">An automated alert is triggered whenever stock falls to or below this threshold.</div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-teal text-white rounded-3 fw-semibold">Save Threshold</button>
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
                                    <i class="bi bi-check2-circle fs-2 text-success mb-2 opacity-50 d-block"></i>
                                    <p class="mb-0 fw-semibold">All warehouse stock levels are healthy and above their reorder thresholds.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($lowStockItems->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $lowStockItems->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
