@extends('layouts.pharmacy')

@section('title', 'Medicine Orders — SmartMedTrack')
@section('page-title', 'Medicine Orders & Procurement')
@section('page-subtitle', 'Manage purchase orders placed with authorized distributors')

@section('content')
<div class="container-fluid px-0">

    <!-- TOP KPI STRIP -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Orders</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-cart3"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($totalOrdersCount) }}</h3>
                <small class="text-muted">Procurement Requisitions</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Pending Review</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-warning">{{ number_format($pendingOrdersCount) }}</h3>
                <small class="text-muted">Awaiting Distributor Acceptance</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Approved / Transit</span>
                    <div class="kpi-icon-box" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                        <i class="bi bi-truck"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-info">{{ number_format($approvedOrdersCount) }}</h3>
                <small class="text-muted">Dispatched / En-Route</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Fulfilled</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-check2-all"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-success">{{ number_format($fulfilledOrdersCount) }}</h3>
                <small class="text-muted">Stocked in Dispensary</small>
            </div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Procurement Order Registry</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Filter and track all purchase orders placed across authorized distribution channels.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('pharmacy.orders.create') }}" class="btn btn-teal">
                        <i class="bi bi-plus-lg me-1"></i> Create Medicine Order
                    </a>
                </div>
            </div>

            <!-- SEARCH & FILTERS -->
            <form action="{{ route('pharmacy.orders.index') }}" method="GET" class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search order #, medicine name, or distributor..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped / In-Transit</option>
                        <option value="fulfilled" {{ request('status') === 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-teal px-3">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('pharmacy.orders.index') }}" class="btn btn-outline-secondary px-3">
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
                            <th>Order Details</th>
                            <th>Target Distributor</th>
                            <th>Medicine & Dosage</th>
                            <th>Quantity</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('pharmacy.orders.show', $order->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                        {{ $order->order_number }}
                                    </a>
                                    <div class="text-muted" style="font-size: 11px;">
                                        Placed {{ $order->created_at->format('M d, Y &bull; H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $order->distributor->name ?? 'Distributor Center' }}</div>
                                    <small class="text-muted">{{ $order->distributor->email ?? '' }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $order->medicine_name }}</div>
                                    <small class="text-muted">{{ $order->dosage_form ?? 'Standard' }}</small>
                                </td>
                                <td>
                                    <span class="fw-800" style="font-size: 0.95rem;">{{ number_format($order->quantity_requested) }}</span>
                                    <small class="text-muted">units</small>
                                </td>
                                <td>
                                    @if ($order->urgency === 'urgent')
                                        <span class="badge badge-soft-danger"><i class="bi bi-exclamation-diamond me-1"></i> Urgent</span>
                                    @elseif ($order->urgency === 'high')
                                        <span class="badge badge-soft-warning">High</span>
                                    @else
                                        <span class="badge badge-soft-slate">Standard</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($order->status === 'approved')
                                        <span class="badge badge-soft-success"><i class="bi bi-check-circle me-1"></i> Approved</span>
                                    @elseif ($order->status === 'pending')
                                        <span class="badge badge-soft-warning"><i class="bi bi-hourglass me-1"></i> Pending</span>
                                    @elseif ($order->status === 'shipped')
                                        <span class="badge badge-soft-blue"><i class="bi bi-truck me-1"></i> Shipped</span>
                                    @elseif ($order->status === 'fulfilled')
                                        <span class="badge badge-soft-teal"><i class="bi bi-box-seam me-1"></i> Fulfilled</span>
                                    @elseif ($order->status === 'rejected')
                                        <span class="badge badge-soft-danger"><i class="bi bi-x-circle me-1"></i> Rejected</span>
                                    @else
                                        <span class="badge badge-soft-slate">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pharmacy.orders.show', $order->id) }}" class="btn btn-sm btn-outline-teal py-1 px-2.5">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-cart-x fs-1 d-block mb-2 opacity-50"></i>
                                        <h6 class="fw-bold">No purchase orders found</h6>
                                        <p class="mb-3" style="font-size: 0.85rem;">You have not placed any medicine orders matching your current criteria.</p>
                                        <a href="{{ route('pharmacy.orders.create') }}" class="btn btn-teal btn-sm">
                                            <i class="bi bi-plus-lg me-1"></i> Place New Order
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            @if ($orders->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
