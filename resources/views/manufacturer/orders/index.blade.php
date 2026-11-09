@extends('layouts.manufacturer')

@section('title', 'Distributor Orders | SmartMedTrack')
@section('page-title', 'Distributor Purchase Orders & Fulfillment')
@section('page-subtitle', 'Receive Inbound Distributor Orders, Review Batch Stock Availability & Approve Consignments')

@section('content')

    {{-- FLASH MESSAGES --}}
    @if (session('success_message'))
        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-4 py-2">
            <i class="bi bi-check-circle-fill text-success"></i> {{ session('success_message') }}
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2 mb-4 py-2">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ session('error_message') }}
        </div>
    @endif

    {{-- KPI STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Total Orders</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-bag-check"></i></span>
                </div>
                <div class="smt-kpi-value">{{ $stats['total_orders'] }}</div>
                <div class="smt-kpi-foot">All Purchase Orders</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Pending</span>
                    <span class="smt-kpi-icon warning"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="smt-kpi-value text-warning">{{ $stats['pending_review'] }}</div>
                <div class="smt-kpi-foot">Awaiting Review</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Approved</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ $stats['approved_orders'] }}</div>
                <div class="smt-kpi-foot">Stock Allocated</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Shipped</span>
                    <span class="smt-kpi-icon info"><i class="bi bi-truck"></i></span>
                </div>
                <div class="smt-kpi-value text-info">{{ $stats['shipped'] }}</div>
                <div class="smt-kpi-foot">In Transit Consignments</div>
            </div>
        </div>
        <div class="col-12 col-md-4 col-xl-4">
            <div class="smt-kpi-card h-100">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Active Order Pipeline Value</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-currency-dollar"></i></span>
                </div>
                <div class="smt-kpi-value" style="color: var(--smt-primary-teal);">${{ number_format($stats['total_revenue'], 2) }}</div>
                <div class="smt-kpi-foot text-success"><i class="bi bi-graph-up-arrow me-1"></i> Commercial demand pipeline</div>
            </div>
        </div>
    </div>

    {{-- FILTER BAR & ACTION --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.orders.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search Order #, Distributor, Medicine..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Review (New)</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved (Allocated)</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing / Packing</option>
                        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped / Dispatched</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="priority" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Priorities</option>
                        <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High Priority</option>
                        <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2 justify-content-end">
                    @if(request()->anyFilled(['search', 'status', 'priority']))
                        <a href="{{ route('manufacturer.orders.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                    @endif
                    <a href="{{ route('manufacturer.orders.create') }}" class="btn btn-sm btn-teal d-flex align-items-center gap-1 text-white">
                        <i class="bi bi-plus-lg"></i> <span>Receive / Log Order</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ORDERS TABLE --}}
    <div class="smt-card">
        <div class="smt-card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-bag-check fs-5" style="color: var(--smt-primary-teal);"></i>
                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Distributor Orders Ledger</h6>
            </div>
            <span class="smt-badge smt-badge-teal">{{ $orders->total() }} Records</span>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Order / PO #</th>
                            <th class="py-3">Distributor / Buyer</th>
                            <th class="py-3">Items & Volume</th>
                            <th class="py-3">Order Value</th>
                            <th class="py-3">Delivery Date</th>
                            <th class="py-3">Priority</th>
                            <th class="py-3">Status</th>
                            <th class="text-end pe-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.orders.show', $order->id) }}" class="fw-bold font-monospace text-decoration-none" style="color: var(--smt-primary-teal);">
                                        {{ $order->order_number }}
                                    </a>
                                    <div style="color: var(--smt-text-muted); font-size: 11px;">
                                        <i class="bi bi-calendar-event me-1"></i>{{ $order->order_date->format('d M, Y') }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold" style="color: var(--smt-text-dark);">{{ $order->distributor_name }}</div>
                                    @if($order->distributor_email)
                                        <small style="color: var(--smt-text-muted);">{{ $order->distributor_email }}</small>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge smt-badge-info">
                                        <i class="bi bi-box-seam me-1"></i>{{ $order->items->count() }} Line Item(s)
                                    </span>
                                    <div class="mt-1" style="color: var(--smt-text-muted); font-size: 11px;">
                                        Total {{ number_format($order->items->sum('quantity_ordered')) }} units
                                    </div>
                                </td>
                                <td class="py-3">
                                    <strong class="font-monospace" style="color: var(--smt-primary-teal);">${{ number_format($order->total_amount, 2) }}</strong>
                                    <small class="d-block" style="color: var(--smt-text-muted); font-size: 10px;">{{ $order->payment_terms ?? 'Net 30' }}</small>
                                </td>
                                <td class="py-3">
                                    @if($order->requested_delivery_date)
                                        <div style="color: var(--smt-text-dark);">{{ $order->requested_delivery_date->format('d M, Y') }}</div>
                                        <small style="color: var(--smt-text-muted);">{{ $order->requested_delivery_date->diffForHumans() }}</small>
                                    @else
                                        <span class="small" style="color: var(--smt-text-muted);">Standard Delivery</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @php
                                        $pBadgeClass = match($order->priority) {
                                            'urgent' => 'danger',
                                            'high'   => 'warning',
                                            default  => 'neutral'
                                        };
                                    @endphp
                                    <span class="smt-badge smt-badge-{{ $pBadgeClass }} text-uppercase">{{ $order->priority }}</span>
                                </td>
                                <td class="py-3">
                                    @php
                                        $sBadgeClass = match($order->status) {
                                            'approved'   => 'success',
                                            'shipped'    => 'info',
                                            'delivered'  => 'teal',
                                            'processing' => 'info',
                                            'pending'    => 'warning',
                                            'rejected'   => 'danger',
                                            default      => 'neutral'
                                        };
                                    @endphp
                                    <span class="smt-badge smt-badge-{{ $sBadgeClass }} text-capitalize">
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <a href="{{ route('manufacturer.orders.show', $order->id) }}" class="btn btn-sm btn-outline-teal">
                                        <i class="bi bi-eye me-1"></i> Review
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5" style="color: var(--smt-text-muted);">
                                    <i class="bi bi-bag-x fs-1 d-block mb-2"></i>
                                    <h6 style="color: var(--smt-text-dark);">No Distributor Orders Found</h6>
                                    <p class="small mb-3">Incoming purchase orders from registered distributors and healthcare buyers will appear here.</p>
                                    <a href="{{ route('manufacturer.orders.create') }}" class="btn btn-sm btn-teal text-white">
                                        <i class="bi bi-plus-lg me-1"></i> Log Incoming Order
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="p-3 border-top" style="border-color: var(--smt-card-border) !important;">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>

@endsection
