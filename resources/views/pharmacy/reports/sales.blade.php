@extends('layouts.pharmacy')

@section('title', 'Sales & Revenue Analytics — SmartMedTrack')
@section('page-title', 'Dispensing Sales & Revenue Analytics')
@section('page-subtitle', 'Financial turnover, payment breakdowns, best-selling medicines, and transaction audits')

@section('content')
<div class="container-fluid px-0">

    <!-- RANGE SELECTOR BUTTONS -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('pharmacy.reports.sales', ['range' => 'today']) }}" class="btn btn-sm {{ $range === 'today' ? 'btn-teal' : 'btn-outline-secondary' }}">
                    Today
                </a>
                <a href="{{ route('pharmacy.reports.sales', ['range' => '7days']) }}" class="btn btn-sm {{ $range === '7days' ? 'btn-teal' : 'btn-outline-secondary' }}">
                    Last 7 Days
                </a>
                <a href="{{ route('pharmacy.reports.sales', ['range' => '30days']) }}" class="btn btn-sm {{ $range === '30days' ? 'btn-teal' : 'btn-outline-secondary' }}">
                    Last 30 Days
                </a>
                <a href="{{ route('pharmacy.reports.sales', ['range' => 'this_month']) }}" class="btn btn-sm {{ $range === 'this_month' ? 'btn-teal' : 'btn-outline-secondary' }}">
                    This Month
                </a>
            </div>
            <div>
                <a href="{{ route('pharmacy.reports.sales.export') }}" class="btn btn-teal btn-sm">
                    <i class="bi bi-download me-1"></i> Export Sales CSV
                </a>
            </div>
        </div>
    </div>

    <!-- KPI STRIP -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Revenue</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-success">${{ number_format($totalRevenue, 2) }}</h3>
                <small class="text-muted">Turnover for Selected Range</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Transactions</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalSalesCount) }}</h3>
                <small class="text-muted">Completed Sales Tickets</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Average Ticket Value</span>
                    <div class="kpi-icon-box" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
                <h3 class="kpi-value">${{ number_format($avgTicket, 2) }}</h3>
                <small class="text-muted">Per Customer Basket</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Discounts Given</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-tag-fill"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-warning">${{ number_format($totalDiscount, 2) }}</h3>
                <small class="text-muted">Promotional & Insurance Reductions</small>
            </div>
        </div>
    </div>

    <!-- MIDDLE ROW: TOP MEDICINES & PAYMENT BREAKDOWN -->
    <div class="row g-4 mb-4">
        <!-- TOP SELLING ITEMS -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-3 p-md-4">
                    <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-trophy-fill text-warning"></i> Top 5 Fast-Moving Medicines
                    </h6>
                    <small class="text-muted">Highest volume dispensed over this period</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Medicine Name</th>
                                    <th class="text-center">Units Dispensed</th>
                                    <th class="text-end">Revenue Generated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topSellingItems as $top)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $top->item_name }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-soft-teal fw-bold fs-6">{{ number_format($top->total_units) }} units</span>
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-800 text-success fs-6">${{ number_format($top->total_sales, 2) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">
                                            No dispensing data recorded for this timeframe.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAYMENT METHOD BREAKDOWN -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-3 p-md-4">
                    <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-pie-chart-fill text-teal"></i> Payment Method Settlement
                    </h6>
                    <small class="text-muted">Revenue share by channel</small>
                </div>
                <div class="card-body p-4">
                    @forelse ($paymentBreakdown as $method => $data)
                        @php
                            $pct = $totalRevenue > 0 ? round(($data['total'] / $totalRevenue) * 100, 1) : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem;">
                                <span class="fw-600 text-capitalize">{{ $method }} ({{ $data['count'] }} txn)</span>
                                <span class="fw-bold text-dark">${{ number_format($data['total'], 2) }} ({{ $pct }}%)</span>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar" style="width: {{ $pct }}%; background: #0F766E;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            No payment settlements recorded.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- SALES TRANSACTIONS AUDIT TABLE -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Sales Transactions Audit Trail</h5>
            <small class="text-muted">Individual transactions executed at the dispensary counter</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Receipt #</th>
                            <th>Timestamp</th>
                            <th>Patient / Customer</th>
                            <th>Prescription Ref</th>
                            <th>Items</th>
                            <th>Payment</th>
                            <th>Total Amount</th>
                            <th class="text-end">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $sale)
                            <tr>
                                <td>
                                    <a href="{{ route('pharmacy.sales.show', $sale->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                        {{ $sale->receipt_number }}
                                    </a>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $sale->sale_date ? $sale->sale_date->format('M d, Y &bull; H:i') : $sale->created_at->format('M d, Y &bull; H:i') }}</small>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $sale->customer_name ?? 'Walk-in Patient' }}</div>
                                </td>
                                <td>
                                    @if ($sale->prescription_number)
                                        <span class="text-primary fw-600">{{ $sale->prescription_number }}</span>
                                    @else
                                        <span class="badge badge-soft-slate">OTC</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-soft-teal">{{ $sale->items->count() }} items</span>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate text-uppercase">{{ $sale->payment_method }}</span>
                                </td>
                                <td>
                                    <span class="fw-800 text-success fs-6">${{ number_format($sale->total_amount, 2) }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pharmacy.sales.show', $sale->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-receipt-cutoff fs-1 d-block mb-2 opacity-50"></i>
                                    No sales transactions recorded for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($sales->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $sales->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
