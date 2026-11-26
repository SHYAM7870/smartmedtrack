@extends('layouts.pharmacy')

@section('title', 'Order ' . $order->order_number . ' — SmartMedTrack')
@section('page-title', 'Order Details')
@section('page-subtitle', 'Requisition #' . $order->order_number)

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-11">

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 class="fw-bold mb-0">{{ $order->order_number }}</h5>
                            @if ($order->status === 'approved')
                                <span class="badge badge-soft-success">Approved</span>
                            @elseif ($order->status === 'pending')
                                <span class="badge badge-soft-warning">Pending Review</span>
                            @elseif ($order->status === 'shipped')
                                <span class="badge badge-soft-blue">Shipped / In Transit</span>
                            @elseif ($order->status === 'fulfilled')
                                <span class="badge badge-soft-teal">Fulfilled</span>
                            @elseif ($order->status === 'rejected')
                                <span class="badge badge-soft-danger">Rejected</span>
                            @endif
                        </div>
                        <small class="text-muted">Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pharmacy.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Orders List
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-teal btn-sm">
                            <i class="bi bi-printer me-1"></i> Print PO
                        </button>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <h6 class="fw-bold mb-2 text-muted text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Distributor Details</h6>
                                <h6 class="fw-bold text-dark mb-1">{{ $order->distributor->name ?? 'Distributor Center' }}</h6>
                                <div class="text-muted" style="font-size: 0.85rem;">{{ $order->distributor->email ?? 'N/A' }}</div>
                                <div class="text-muted" style="font-size: 0.85rem;">{{ $order->distributor->distributorProfile->company_name ?? '' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <h6 class="fw-bold mb-2 text-muted text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Ordering Pharmacy</h6>
                                <h6 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h6>
                                <div class="text-muted" style="font-size: 0.85rem;">{{ Auth::user()->email }}</div>
                                <div class="text-muted" style="font-size: 0.85rem;">{{ Auth::user()->distributorProfile->company_name ?? 'Community Dispensary' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- ORDER SPECIFICATIONS -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-custom">
                            <thead class="bg-light">
                                <tr>
                                    <th>Medicine / Product</th>
                                    <th>Dosage Form</th>
                                    <th>Priority</th>
                                    <th class="text-end">Quantity Requested</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $order->medicine_name }}</div>
                                        <small class="text-muted">Requisition Reference: {{ $order->order_number }}</small>
                                    </td>
                                    <td>{{ $order->dosage_form ?? 'Standard' }}</td>
                                    <td>
                                        <span class="badge badge-soft-slate text-uppercase">{{ $order->urgency ?? 'Standard' }}</span>
                                    </td>
                                    <td class="text-end fw-800 fs-6">{{ number_format($order->quantity_requested) }} units</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if ($order->notes)
                        <div class="alert alert-light border">
                            <div class="fw-bold text-muted mb-1" style="font-size: 0.75rem;">DELIVERY INSTRUCTIONS / NOTES:</div>
                            <p class="mb-0 text-dark">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
