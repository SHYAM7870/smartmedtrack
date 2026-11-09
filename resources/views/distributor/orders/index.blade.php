@extends('layouts.distributor')

@section('title', 'Pharmacy Orders & Fulfillment | SmartMedTrack')
@section('page-title', 'Pharmacy Purchase Orders & Fulfillment')
@section('page-subtitle', 'Receive Client Pharmacy Requisitions, Allocate Warehouse Stock & Authorize Dispatch')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- KPI SUMMARY ROW -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Total Orders</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-bag-check"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($metrics['total_orders']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-shop me-1"></i> Retail &amp; Hospital</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-header">
                    <span class="kpi-title">Pending Approval</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <div class="kpi-value text-warning">{{ number_format($metrics['pending_approval']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-pending"><i class="bi bi-clock-history me-1"></i> Action Required</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Approved &amp; Packed</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-check2-circle"></i></div>
                </div>
                <div class="kpi-value text-teal">{{ number_format($metrics['approved_processing']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-box-seam me-1"></i> Allocated Stock</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-purple">
                <div class="kpi-header">
                    <span class="kpi-title">Dispatched / Delivered</span>
                    <div class="kpi-icon-wrap icon-tile-purple"><i class="bi bi-truck"></i></div>
                </div>
                <div class="kpi-value" style="color: #8b5cf6;">{{ number_format($metrics['completed_dispatched']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-review"><i class="bi bi-geo-alt me-1"></i> In Transit</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN ORDERS CARD -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-cart-check text-primary"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Pharmacy Purchase Orders Master</h5>
                    <small class="text-muted">Review incoming pharmacy orders, inspect line items, and approve inventory release</small>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- SEARCH -->
                <form method="GET" action="{{ route('distributor.orders.index') }}" class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Search PO #, pharmacy..." value="{{ request('search') }}">
                    </div>

                    <select name="status" class="form-select form-select-sm rounded-pill px-3" style="width: 140px;" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="dispatched" {{ request('status') === 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('distributor.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Clear</a>
                    @endif
                </form>

                <!-- RECEIVE NEW ORDER BUTTON -->
                <button type="button" class="btn btn-sm btn-teal text-white rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#newOrderModal">
                    <i class="bi bi-plus-circle-fill me-1"></i> Receive Client Order
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">PO Number &amp; Date</th>
                            <th>Client Pharmacy</th>
                            <th>Ordered Drug Items</th>
                            <th>Priority &amp; Payment</th>
                            <th>Order Value</th>
                            <th>Fulfillment Status</th>
                            <th class="text-end pe-4">Order Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-teal font-monospace">{{ $order->order_number }}</div>
                                    <small class="text-muted" style="font-size: 11px;">{{ $order->order_date ? $order->order_date->format('M d, Y') : '' }}</small>
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark">{{ $order->pharmacy_name }}</div>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 160px; font-size: 11px;">{{ $order->delivery_address }}</small>
                                </td>

                                <td>
                                    @foreach ($order->items->take(2) as $item)
                                        <div class="small fw-semibold text-dark">
                                            • {{ $item->item_name }} <span class="text-muted">({{ number_format($item->quantity_ordered) }} {{ $item->unit_of_measurement }})</span>
                                        </div>
                                    @endforeach
                                    @if ($order->items->count() > 2)
                                        <small class="text-muted font-italic">+{{ $order->items->count() - 2 }} more items</small>
                                    @endif
                                </td>

                                <td>
                                    @if ($order->priority === 'urgent')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5 rounded-pill" style="font-size: 10px;">URGENT</span>
                                    @elseif ($order->priority === 'high')
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5 rounded-pill" style="font-size: 10px;">HIGH</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-muted px-2 py-0.5 rounded-pill" style="font-size: 10px;">NORMAL</span>
                                    @endif
                                    <div class="small text-muted mt-1 text-capitalize">{{ str_replace('_', ' ', $order->payment_status) }}</div>
                                </td>

                                <td>
                                    <span class="fw-bold text-dark fs-6">${{ number_format($order->total_amount, 2) }}</span>
                                </td>

                                <td>
                                    @if ($order->status === 'approved')
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Approved
                                        </span>
                                    @elseif ($order->status === 'rejected')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-x-circle-fill me-1"></i> Rejected
                                        </span>
                                    @elseif ($order->status === 'dispatched')
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-truck me-1"></i> Dispatched
                                        </span>
                                    @else
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">
                                            <i class="bi bi-hourglass me-1"></i> Pending Review
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <!-- View Details -->
                                        <a href="{{ route('distributor.orders.show', $order->id) }}" class="btn btn-sm btn-outline-teal rounded-pill px-3" title="Inspect Order Details">
                                            <i class="bi bi-eye me-1"></i>  
                                        </a>

                                        @if ($order->status === 'pending')
                                            <!-- Approve Button Modal Trigger -->
                                            <button type="button" class="btn btn-sm btn-teal text-white rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#approveModal{{ $order->id }}" title="Approve & Allocate Stock">
                                                <i class="bi bi-check-lg me-1"></i>
                                            </button>

                                            <!-- Reject Button Modal Trigger -->
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $order->id }}" title="Reject Order">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- MODAL: APPROVE ORDER -->
                                    <div class="modal fade" id="approveModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <form method="POST" action="{{ route('distributor.orders.approve', $order->id) }}">
                                                    @csrf
                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-shield-check text-success me-2"></i>Approve Pharmacy Order &amp; Allocate Stock</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                                            <div class="d-flex justify-content-between small mb-1">
                                                                <span class="text-muted">PO Number:</span>
                                                                <span class="fw-bold font-monospace">{{ $order->order_number }}</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between small mb-1">
                                                                <span class="text-muted">Pharmacy Client:</span>
                                                                <span class="fw-bold text-dark">{{ $order->pharmacy_name }}</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between small">
                                                                <span class="text-muted">Order Total:</span>
                                                                <span class="fw-bold text-teal">${{ number_format($order->total_amount, 2) }}</span>
                                                            </div>
                                                        </div>

                                                        <p class="small text-muted mb-3">
                                                            Approving this order automatically allocates inventory from your warehouse and updates current stock reserves.
                                                        </p>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Approval &amp; Packing Instructions</label>
                                                            <textarea name="approval_notes" rows="2" class="form-control rounded-3" placeholder="e.g. Approved. Pack in Insulated Cold Carton Bay 2."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                                                            <i class="bi bi-check2-circle me-1"></i> Authorize &amp; Allocate Stock
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL: REJECT ORDER -->
                                    <div class="modal fade" id="rejectModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                                                <form method="POST" action="{{ route('distributor.orders.reject', $order->id) }}">
                                                    @csrf
                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-danger"><i class="bi bi-x-circle text-danger me-2"></i>Reject Pharmacy Requisition</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold small text-dark">Reason for Rejection <span class="text-danger">*</span></label>
                                                            <textarea name="rejection_reason" rows="3" class="form-control rounded-3" placeholder="e.g. Drug line item out of stock, unverified license number..." required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
                                                            <i class="bi bi-x-circle me-1"></i> Reject Order
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-bag-check fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                    <div class="fw-semibold text-dark">No Pharmacy Orders Found</div>
                                    <small class="text-muted">Click "Receive Client Order" above to record a new pharmacy purchase order.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-3 border-top d-flex justify-content-end bg-light">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL: RECEIVE NEW PHARMACY ORDER -->
    <div class="modal fade" id="newOrderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg text-start">
                <form method="POST" action="{{ route('distributor.orders.store') }}">
                    @csrf
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold text-dark"><i class="bi bi-plus-circle text-teal me-2"></i>Receive New Pharmacy Purchase Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Client Pharmacy Name <span class="text-danger">*</span></label>
                                <input type="text" name="pharmacy_name" class="form-control rounded-3" placeholder="e.g. St. Jude Memorial Pharmacy" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Pharmacy License Number</label>
                                <input type="text" name="pharmacy_license" class="form-control rounded-3" placeholder="e.g. PHARM-LIC-8821">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Contact Person</label>
                                <input type="text" name="contact_person" class="form-control rounded-3" placeholder="Dr. Sarah Jenkins">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Contact Phone</label>
                                <input type="text" name="contact_phone" class="form-control rounded-3" placeholder="+1 (555) 345-6789">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Contact Email</label>
                                <input type="email" name="contact_email" class="form-control rounded-3" placeholder="orders@stjudepharmacy.test">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold small text-dark">Delivery Address <span class="text-danger">*</span></label>
                                <input type="text" name="delivery_address" class="form-control rounded-3" placeholder="e.g. 742 Evergreen Terrace, Medical District" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Priority</label>
                                <select name="priority" class="form-select rounded-3">
                                    <option value="normal" selected>Normal</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent (Express Delivery)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Payment Terms</label>
                                <select name="payment_status" class="form-select rounded-3">
                                    <option value="pending_invoice" selected>Invoice on Delivery</option>
                                    <option value="paid">Prepaid</option>
                                    <option value="credit_30_days">Net 30 Credit</option>
                                    <option value="cod">Cash on Delivery (COD)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Requested Delivery Date</label>
                                <input type="date" name="requested_delivery_date" class="form-control rounded-3" value="{{ date('Y-m-d', strtotime('+3 days')) }}">
                            </div>
                        </div>

                        <!-- LINE ITEM SELECTION -->
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <h6 class="fw-bold text-dark mb-2 small"><i class="bi bi-box-seam me-1 text-teal"></i>Select Ordered Drug from Warehouse Stock</h6>
                            
                            @if ($availableInventories->isNotEmpty())
                                <div class="row g-2">
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold small">Stock Item &amp; Batch</label>
                                        <select name="items[0][inventory_id]" class="form-select rounded-3" required>
                                            @foreach ($availableInventories as $stock)
                                                <option value="{{ $stock->id }}">
                                                    {{ $stock->item_name }} (Batch: {{ $stock->batch_number }}) - Available: {{ number_format($stock->current_stock) }} {{ $stock->unit_of_measurement }} - ${{ number_format($stock->unit_price, 2) }}/unit
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">Quantity Ordered</label>
                                        <input type="number" name="items[0][quantity_ordered]" class="form-control rounded-3" value="50" min="1" required>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning mb-0 small rounded-3">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> No warehouse inventory items available yet. Add items in <strong>Warehouse Inventory</strong> first.
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm" {{ $availableInventories->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-check2-circle me-1"></i> Record Pharmacy Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
