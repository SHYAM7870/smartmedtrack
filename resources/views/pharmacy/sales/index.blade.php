@extends('layouts.pharmacy')

@section('title', 'Sales & Patient Dispensing — SmartMedTrack')
@section('page-title', 'Sales & Patient Dispensing Ledger')
@section('page-subtitle', 'Counter sales transactions, prescription dispensing records, and receipt histories')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Today's Revenue</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-success">${{ number_format($todaySalesRevenue, 2) }}</h3>
                <small class="text-muted">{{ number_format($todayTransactionsCount) }} Transactions Today</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Gross Revenue</span>
                    <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <h3 class="kpi-value">${{ number_format($totalSalesRevenue, 2) }}</h3>
                <small class="text-muted">Lifetime Dispensing Value</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Transactions</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalTransactionsCount) }}</h3>
                <small class="text-muted">Issued Receipts</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Average Order Value</span>
                    <div class="kpi-icon-box" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                        <i class="bi bi-graph-up"></i>
                    </div>
                </div>
                @php
                    $aov = $totalTransactionsCount > 0 ? ($totalSalesRevenue / $totalTransactionsCount) : 0;
                @endphp
                <h3 class="kpi-value">${{ number_format($aov, 2) }}</h3>
                <small class="text-muted">Per Patient Ticket</small>
            </div>
        </div>
    </div>

    <!-- MAIN SALES LEDGER TABLE -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Patient Dispensing Ledger</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Review all sales receipts, prescription records, and payment settlements.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('pharmacy.sales.create') }}" class="btn btn-teal">
                        <i class="bi bi-receipt-cutoff me-1"></i> New Sale / POS Counter
                    </a>
                    <a href="{{ route('pharmacy.reports.sales.export') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-download me-1"></i> Export CSV
                    </a>
                </div>
            </div>

            <!-- SEARCH & FILTERS -->
            <form action="{{ route('pharmacy.sales.index') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search receipt #, customer name, phone, or Rx #..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="payment_method" class="form-select">
                        <option value="">All Payment Methods</option>
                        <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>Credit / Debit Card</option>
                        <option value="insurance" {{ request('payment_method') === 'insurance' ? 'selected' : '' }}>Health Insurance</option>
                        <option value="online" {{ request('payment_method') === 'online' ? 'selected' : '' }}>Online / UPI</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-teal px-3">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'payment_method']))
                        <a href="{{ route('pharmacy.sales.index') }}" class="btn btn-outline-secondary px-3">
                            <i class="bi bi-x-circle me-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Receipt / Transaction</th>
                            <th>Customer / Patient</th>
                            <th>Prescription & Doctor</th>
                            <th>Items Count</th>
                            <th>Payment Method</th>
                            <th>Total Amount</th>
                            <th class="text-end">Invoice</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $sale)
                            <tr>
                                <td>
                                    <a href="{{ route('pharmacy.sales.show', $sale->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                        {{ $sale->receipt_number }}
                                    </a>
                                    <div class="text-muted" style="font-size: 11px;">
                                        {{ $sale->sale_date ? $sale->sale_date->format('M d, Y &bull; H:i') : $sale->created_at->format('M d, Y &bull; H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $sale->customer_name ?? 'Walk-in Patient' }}</div>
                                    <small class="text-muted">{{ $sale->customer_phone ?? 'No phone' }}</small>
                                </td>
                                <td>
                                    @if ($sale->prescription_number)
                                        <div class="fw-600 text-primary" style="font-size: 0.825rem;">
                                            <i class="bi bi-file-earmark-medical me-1"></i> {{ $sale->prescription_number }}
                                        </div>
                                        <small class="text-muted">{{ $sale->doctor_name ?? 'Attending Physician' }}</small>
                                    @else
                                        <span class="badge badge-soft-slate">OTC Dispensing</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-soft-teal fw-bold">{{ $sale->items->count() }} items</span>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate text-uppercase fw-600">{{ $sale->payment_method }}</span>
                                </td>
                                <td>
                                    <span class="fw-800 text-success fs-6">${{ number_format($sale->total_amount, 2) }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pharmacy.sales.show', $sale->id) }}" class="btn btn-sm btn-outline-teal py-1 px-2.5">
                                        <i class="bi bi-printer me-1"></i> Receipt
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-receipt-cutoff fs-1 d-block mb-2 opacity-50"></i>
                                    <h6 class="fw-bold">No Sales Records Found</h6>
                                    <p class="mb-3" style="font-size: 0.85rem;">Record your first patient dispensing sale via the POS Counter.</p>
                                    <a href="{{ route('pharmacy.sales.create') }}" class="btn btn-teal btn-sm">
                                        <i class="bi bi-receipt me-1"></i> Open POS Terminal
                                    </a>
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
