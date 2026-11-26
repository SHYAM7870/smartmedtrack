@extends('layouts.pharmacy')

@section('title', 'Expiry Alerts — SmartMedTrack')
@section('page-title', 'Expiry & Shelf-Life Surveillance')
@section('page-subtitle', 'Monitor expiring pharmaceuticals, quarantine degraded stock, and process reverse returns')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS STRIP -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <a href="{{ route('pharmacy.alerts.expiry', ['timeframe' => 'expired']) }}" class="text-decoration-none">
                <div class="kpi-card {{ $timeframe === 'expired' ? 'border-danger' : '' }}">
                    <div class="kpi-header">
                        <span class="kpi-title text-danger">Expired Stock</span>
                        <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>
                    </div>
                    <h3 class="kpi-value text-danger">{{ number_format($expiredCount) }}</h3>
                    <small class="text-danger fw-bold">Quarantine Immediately</small>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('pharmacy.alerts.expiry', ['timeframe' => '30']) }}" class="text-decoration-none">
                <div class="kpi-card {{ $timeframe === '30' ? 'border-warning' : '' }}">
                    <div class="kpi-header">
                        <span class="kpi-title text-warning">&le; 30 Days</span>
                        <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                            <i class="bi bi-hourglass-bottom"></i>
                        </div>
                    </div>
                    <h3 class="kpi-value text-warning">{{ number_format($within30Count) }}</h3>
                    <small class="text-muted">Urgent Disposition</small>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('pharmacy.alerts.expiry', ['timeframe' => '60']) }}" class="text-decoration-none">
                <div class="kpi-card {{ $timeframe === '60' ? 'border-info' : '' }}">
                    <div class="kpi-header">
                        <span class="kpi-title text-info">&le; 60 Days</span>
                        <div class="kpi-icon-box" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                    <h3 class="kpi-value text-info">{{ number_format($within60Count) }}</h3>
                    <small class="text-muted">Early Action Window</small>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('pharmacy.alerts.expiry', ['timeframe' => '90']) }}" class="text-decoration-none">
                <div class="kpi-card {{ $timeframe === '90' ? 'border-teal' : '' }}">
                    <div class="kpi-header">
                        <span class="kpi-title">&le; 90 Days</span>
                        <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                    <h3 class="kpi-value">{{ number_format($within90Count) }}</h3>
                    <small class="text-muted">Quarterly Surveillance</small>
                </div>
            </a>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Shelf-Life Risk Watchlist</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Showing medicines sorted by earliest expiration date.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pharmacy.alerts.expiry', ['timeframe' => 'all']) }}" class="btn btn-sm {{ $timeframe === 'all' ? 'btn-teal' : 'btn-outline-secondary' }}">
                        All Watchlist
                    </a>
                    <a href="{{ route('pharmacy.alerts.expiry', ['timeframe' => 'expired']) }}" class="btn btn-sm {{ $timeframe === 'expired' ? 'btn-danger' : 'btn-outline-danger' }}">
                        Expired Only
                    </a>
                </div>
            </div>

            <!-- SEARCH -->
            <form action="{{ route('pharmacy.alerts.expiry') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <input type="hidden" name="timeframe" value="{{ $timeframe }}">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search medicine or batch..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-teal px-3 w-100">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                </div>
                @if (request('search'))
                    <div class="col-md-3">
                        <a href="{{ route('pharmacy.alerts.expiry', ['timeframe' => $timeframe]) }}" class="btn btn-outline-secondary px-3 w-100">
                            Reset
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Medicine / Formulation</th>
                            <th>Batch Reference</th>
                            <th>Units on Shelf</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                            <th>Clinical Risk Level</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expiringItems as $item)
                            @php
                                $days = $item->days_to_expiry;
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                    <small class="text-muted">{{ $item->storage_location ?? 'Main Dispensary' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate fw-mono">{{ $item->batch_number }}</span>
                                </td>
                                <td>
                                    <span class="fw-800 fs-6">{{ number_format($item->current_stock) }}</span> <small class="text-muted">units</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($item->expiry_date)->format('M d, Y') }}</span>
                                </td>
                                <td>
                                    @if ($days !== null && $days < 0)
                                        <span class="badge badge-soft-danger fw-bold">EXPIRED ({{ abs($days) }}d ago)</span>
                                    @elseif ($days !== null && $days <= 30)
                                        <span class="badge badge-soft-danger fw-bold">{{ $days }} Days Remaining</span>
                                    @elseif ($days !== null && $days <= 60)
                                        <span class="badge badge-soft-warning fw-bold">{{ $days }} Days Remaining</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ $days }} Days Remaining</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($days !== null && $days < 0)
                                        <span class="badge badge-soft-danger"><i class="bi bi-slash-circle-fill me-1"></i> Unsafe to Dispense</span>
                                    @elseif ($days !== null && $days <= 30)
                                        <span class="badge badge-soft-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Imminent Expiry</span>
                                    @elseif ($days !== null && $days <= 60)
                                        <span class="badge badge-soft-warning">Moderate Risk</span>
                                    @else
                                        <span class="badge badge-soft-blue">Surveillance</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('pharmacy.returns.index') }}" class="btn btn-outline-warning btn-sm py-1 px-2.5" title="Initiate Return to Distributor">
                                            <i class="bi bi-arrow-return-left me-1"></i> Return
                                        </a>
                                        @if ($item->status !== 'quarantined' && $item->status !== 'recalled')
                                            <form action="{{ route('pharmacy.recalls.block', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="action" value="quarantined">
                                                <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2" title="Quarantine Batch">
                                                    Quarantine
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-check fs-1 d-block mb-2 text-success opacity-75"></i>
                                    <h6 class="fw-bold">No Expiring Pharmaceuticals</h6>
                                    <p class="mb-0" style="font-size: 0.85rem;">All active dispensary stock is comfortably within certified shelf-life limits.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($expiringItems->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $expiringItems->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
