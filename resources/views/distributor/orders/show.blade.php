@extends('layouts.distributor')

@section('title', 'Order ' . $order->order_number . ' | SmartMedTrack')
@section('page-title', 'Pharmacy Purchase Order: ' . $order->order_number)
@section('page-subtitle', 'Client Requisition Details, Line Item Inventory Allocations & Approval History')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                <a href="{{ route('distributor.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Back to Pharmacy Orders
                </a>

                <div class="d-flex flex-wrap gap-2">
                    @if ($order->status === 'approved')
                        <span class="badge badge-soft-teal px-3 py-2 rounded-pill fs-6 fw-semibold">
                            <i class="bi bi-check-circle-fill me-1"></i> Order Approved &amp; Stock Allocated
                        </span>
                    @elseif ($order->status === 'rejected')
                        <span class="badge badge-soft-danger px-3 py-2 rounded-pill fs-6 fw-semibold">
                            <i class="bi bi-x-circle-fill me-1"></i> Order Rejected
                        </span>
                    @else
                        <button type="button" class="btn btn-outline-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#detailRejectModal">
                            <i class="bi bi-x-circle me-1"></i> Reject
                        </button>
                        <button type="button" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#detailApproveModal">
                            <i class="bi bi-check2-circle me-1"></i> Approve &amp; Allocate Stock
                        </button>
                    @endif
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <!-- ORDER SPECS -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div>
                                <span class="badge bg-secondary-subtle text-muted text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.8px;">Purchase Order Number</span>
                                <h4 class="fw-bold text-teal font-monospace mb-0">{{ $order->order_number }}</h4>
                            </div>
                            <div class="text-end">
                                <span class="badge badge-soft-teal px-3 py-1.5 rounded-pill fw-bold text-uppercase">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Client Pharmacy</label>
                                <span class="fw-bold text-dark fs-5">{{ $order->pharmacy_name }}</span>
                                @if ($order->pharmacy_license)
                                    <div class="small text-muted font-monospace">License: {{ $order->pharmacy_license }}</div>
                                @endif
                            </div>

                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Total Value</label>
                                <span class="fw-bold text-teal fs-4">${{ number_format($order->total_amount, 2) }}</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Order Date</label>
                                <span class="fw-semibold text-dark">{{ $order->order_date ? $order->order_date->format('M d, Y') : '' }}</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Priority</label>
                                <span class="badge bg-secondary-subtle text-dark text-uppercase rounded-pill px-2.5 py-1">{{ $order->priority }}</span>
                            </div>

                            <div class="col-sm-4">
                                <label class="small text-muted d-block">Payment Terms</label>
                                <span class="fw-semibold text-dark text-capitalize">{{ str_replace('_', ' ', $order->payment_status) }}</span>
                            </div>

                            <div class="col-md-12">
                                <label class="small text-muted d-block">Delivery Destination Address</label>
                                <p class="small text-dark mb-0 bg-light p-3 rounded-3 border">{{ $order->delivery_address }}</p>
                            </div>
                        </div>

                        @if ($order->approval_notes)
                            <div class="alert bg-success-subtle text-success border border-success-subtle rounded-3 mt-4 mb-0 p-3">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                <strong>Approval Note:</strong> {{ $order->approval_notes }}
                            </div>
                        @endif

                        @if ($order->rejection_reason)
                            <div class="alert bg-danger-subtle text-danger border border-danger-subtle rounded-3 mt-4 mb-0 p-3">
                                <i class="bi bi-x-circle-fill me-1"></i>
                                <strong>Rejection Reason:</strong> {{ $order->rejection_reason }}
                            </div>
                        @endif
                    </div>

                    <!-- LINE ITEMS TABLE -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-list-check text-primary"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">Ordered Requisition Line Items</h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Medicine Item</th>
                                        <th>Batch</th>
                                        <th>Qty Ordered</th>
                                        <th>Unit Price</th>
                                        <th class="text-end">Line Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                                <small class="text-muted">{{ $item->dosage_form }} • {{ $item->strength }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary-subtle text-muted font-monospace">{{ $item->batch_number }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-dark">{{ number_format($item->quantity_ordered) }}</span> <small class="text-muted">{{ $item->unit_of_measurement }}</small>
                                            </td>
                                            <td>
                                                ${{ number_format($item->unit_price, 2) }}
                                            </td>
                                            <td class="text-end fw-bold text-dark">
                                                ${{ number_format($item->total_price, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- CONTACT DETAILS -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="icon-tile-teal rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-person-lines-fill text-teal"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">Client Contact Info</h6>
                        </div>

                        <ul class="list-unstyled mb-0 small">
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Contact Officer:</span>
                                <span class="fw-semibold text-dark">{{ $order->contact_person ?? 'Store Manager' }}</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Telephone:</span>
                                <span class="fw-semibold text-dark">{{ $order->contact_phone ?? 'N/A' }}</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Email:</span>
                                <span class="fw-semibold text-dark">{{ $order->contact_email ?? 'N/A' }}</span>
                            </li>
                            <li class="d-flex justify-content-between py-2">
                                <span class="text-muted">Approved By:</span>
                                <span class="fw-semibold text-dark">{{ $order->approvedByUser->name ?? 'Pending' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- MODALS -->
            <div class="modal fade" id="detailApproveModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                        <form method="POST" action="{{ route('distributor.orders.approve', $order->id) }}">
                            @csrf
                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                <h6 class="modal-title fw-bold text-dark"><i class="bi bi-check2-circle text-teal me-2"></i>Authorize Order &amp; Allocate Stock</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <p class="small text-muted mb-3">
                                    Authorizing PO <strong>{{ $order->order_number }}</strong> deducts stock from your warehouse inventory and certifies order fulfillment.
                                </p>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Dispatch / Packing Notes</label>
                                    <textarea name="approval_notes" rows="2" class="form-control rounded-3" placeholder="Packing notes"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">Authorize Order</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="detailRejectModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                        <form method="POST" action="{{ route('distributor.orders.reject', $order->id) }}">
                            @csrf
                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                <h6 class="modal-title fw-bold text-danger"><i class="bi bi-x-circle text-danger me-2"></i>Reject Pharmacy Requisition</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Reason for Rejection <span class="text-danger">*</span></label>
                                    <textarea name="rejection_reason" rows="3" class="form-control rounded-3" required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">Reject Order</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
