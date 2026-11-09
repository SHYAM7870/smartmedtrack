@extends('layouts.manufacturer')

@section('title', 'Order ' . $order->order_number . ' | SmartMedTrack')
@section('page-title', 'Distributor Order: ' . $order->order_number)
@section('page-subtitle', 'Commercial Purchase Order Review, Inventory Stock Verification & Consignment Dispatch')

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

    {{-- TOP ACTION & STATUS BANNER --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="font-monospace fw-bold fs-4" style="color: var(--smt-text-dark);">{{ $order->order_number }}</span>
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
                            $pBadgeClass = match($order->priority) {
                                'urgent' => 'danger',
                                'high'   => 'warning',
                                default  => 'neutral'
                            };
                        @endphp
                        <span class="smt-badge smt-badge-{{ $sBadgeClass }} text-capitalize px-3 py-1">{{ str_replace('_', ' ', $order->status) }}</span>
                        <span class="smt-badge smt-badge-{{ $pBadgeClass }} text-uppercase px-2 py-1">{{ $order->priority }} Priority</span>
                    </div>
                    <p class="mb-0 small" style="color: var(--smt-text-muted);">
                        Buyer: <strong style="color: var(--smt-primary-teal);">{{ $order->distributor_name }}</strong> 
                        <span class="mx-1">•</span> Ordered on {{ $order->order_date->format('d M, Y') }} 
                        @if($order->requested_delivery_date)
                            <span class="mx-1">•</span> Target Delivery: <strong style="color: var(--smt-text-dark);">{{ $order->requested_delivery_date->format('d M, Y') }}</strong>
                        @endif
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manufacturer.orders.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> All Orders
                    </a>

                    @if($order->status === 'pending')
                        <button type="button" class="btn btn-sm btn-success text-white" data-bs-toggle="modal" data-bs-target="#approveModal">
                            <i class="bi bi-check2-circle me-1"></i> Approve Order
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="bi bi-x-circle me-1"></i> Reject
                        </button>
                    @elseif($order->status === 'approved' || $order->status === 'processing')
                        <form action="{{ route('manufacturer.orders.dispatch', $order->id) }}" method="POST" onsubmit="return confirm('Dispatch shipment and generate National Tracking Number for this consignment?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-teal text-white">
                                <i class="bi bi-truck me-1"></i> Dispatch Shipment
                            </button>
                        </form>
                    @endif

                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Print Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 1: ORDER METRICS & BUYER PROFILE --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <div class="smt-card h-100">
                <div class="smt-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge fs-5" style="color: var(--smt-primary-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Distributor & Delivery Information</h6>
                    </div>
                </div>
                <div class="smt-card-body">
                    <div class="row g-3 small">
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Distributor Entity</span>
                            <strong style="color: var(--smt-text-dark);">{{ $order->distributor_name }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Email & Phone</span>
                            <strong style="color: var(--smt-text-dark);">{{ $order->distributor_email ?? 'N/A' }}</strong>
                            <small class="d-block" style="color: var(--smt-text-muted);">{{ $order->distributor_phone ?? '' }}</small>
                        </div>
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Payment Terms</span>
                            <span class="smt-badge smt-badge-neutral">{{ $order->payment_terms ?? 'Net 30 Days' }}</span>
                        </div>
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Expected Dispatch Date</span>
                            @if($order->expected_dispatch_date)
                                <strong style="color: var(--smt-primary-teal);">{{ $order->expected_dispatch_date->format('d M, Y') }}</strong>
                            @else
                                <span style="color: var(--smt-text-muted);">Pending schedule</span>
                            @endif
                        </div>
                        <div class="col-12">
                            <span class="d-block" style="color: var(--smt-text-muted);">Delivery / Consignment Destination:</span>
                            <div class="p-2.5 rounded-2 mt-1" style="background: rgba(255, 255, 255, 0.04); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                                {{ $order->shipping_address }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="smt-card h-100">
                <div class="smt-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-cash-stack fs-5" style="color: var(--smt-primary-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Financial Summary</h6>
                    </div>
                </div>
                <div class="smt-card-body">
                    <div class="p-3 rounded-3 mb-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                        <small class="d-block text-uppercase fw-semibold" style="color: var(--smt-text-muted); font-size: 11px;">Total Commercial Value</small>
                        <div class="fs-3 fw-bold mt-1" style="color: var(--smt-primary-teal);">${{ number_format($order->total_amount, 2) }}</div>
                        <small style="color: var(--smt-text-muted);">Currency: {{ $order->currency }}</small>
                    </div>

                    @if($order->approved_at)
                        <div class="alert alert-success border-0 small mb-0 rounded-3">
                            <strong><i class="bi bi-check2-circle me-1"></i> Approved by {{ $order->approvedByUser->name ?? 'QA/Fulfillment Team' }}</strong>
                            <p class="mb-0 mt-1">{{ $order->approval_notes ?? 'Order verified and stock reserved.' }}</p>
                        </div>
                    @elseif($order->status === 'rejected')
                        <div class="alert alert-danger border-0 small mb-0 rounded-3">
                            <strong><i class="bi bi-x-circle me-1"></i> Order Rejected:</strong>
                            <p class="mb-0 mt-1">{{ $order->rejection_reason }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 2: MEDICINE LINE ITEMS & INVENTORY CHECK --}}
    <div class="smt-card mb-5">
        <div class="smt-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.1); color: #38BDF8;">
                    <i class="bi bi-box-seam fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Ordered Line Items & Warehouse Stock Verification</h6>
                    <small style="color: var(--smt-text-muted);">Check finished batch availability and unit pricing</small>
                </div>
            </div>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Medicine Formulation</th>
                            <th class="py-3">Allocated Batch #</th>
                            <th class="py-3">Ordered Qty</th>
                            <th class="py-3">Warehouse Stock Status</th>
                            <th class="py-3">Unit Price</th>
                            <th class="text-end pe-4 py-3">Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            @php
                                $batch = $item->batch;
                                $isSufficient = $batch ? ($batch->free_quantity >= $item->quantity_ordered || $order->status === 'approved') : false;
                            @endphp
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold" style="color: var(--smt-primary-teal);">{{ $item->product->product_name ?? 'N/A' }}</div>
                                    <small style="color: var(--smt-text-muted);">{{ $item->product->dosage_form ?? '' }} • {{ $item->product->strength ?? '' }}</small>
                                </td>
                                <td class="py-3">
                                    @if($batch)
                                        <a href="{{ route('manufacturer.batches.show', $batch->id) }}" class="smt-badge smt-badge-neutral font-monospace text-decoration-none">
                                            {{ $batch->batch_number }}
                                        </a>
                                        <div style="color: var(--smt-text-muted); font-size: 10px;">Exp: {{ $batch->expiry_date->format('d M, Y') }}</div>
                                    @else
                                        <span class="text-warning small"><i class="bi bi-exclamation-circle me-1"></i> Auto-allocate on pick</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-text-dark);">{{ number_format($item->quantity_ordered) }}</span> {{ $item->unit_of_measurement }}
                                </td>
                                <td class="py-3">
                                    @if($batch)
                                        @if($isSufficient)
                                            <span class="smt-badge smt-badge-success">
                                                <i class="bi bi-check2-circle me-1"></i> In Stock ({{ number_format($batch->free_quantity) }} free)
                                            </span>
                                        @else
                                            <span class="smt-badge smt-badge-danger">
                                                <i class="bi bi-exclamation-octagon me-1"></i> Shortage (Only {{ number_format($batch->free_quantity) }} free)
                                            </span>
                                        @endif
                                    @else
                                        <span class="smt-badge smt-badge-neutral">Check Warehouse</span>
                                    @endif
                                </td>
                                <td class="py-3 font-monospace" style="color: var(--smt-text-dark);">
                                    ${{ number_format($item->unit_price, 2) }}
                                </td>
                                <td class="text-end pe-4 py-3 fw-bold font-monospace" style="color: var(--smt-primary-teal);">
                                    ${{ number_format($item->total_price, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end fw-bold pt-3" style="color: var(--smt-text-dark);">Grand Total:</td>
                            <td class="text-end pe-4 pt-3 fw-bold fs-5 font-monospace" style="color: var(--smt-primary-teal);">${{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- APPROVAL MODAL --}}
    <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form action="{{ route('manufacturer.orders.approve', $order->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold text-success" id="approveModalLabel"><i class="bi bi-check2-circle me-1"></i> Approve Distributor Order</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="p-3 mb-3 rounded-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                            <div class="d-flex justify-content-between">
                                <span class="small" style="color: var(--smt-text-muted);">Order Number:</span>
                                <strong class="font-monospace" style="color: var(--smt-primary-teal);">{{ $order->order_number }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="small" style="color: var(--smt-text-muted);">Buyer:</span>
                                <span style="color: var(--smt-text-dark);">{{ $order->distributor_name }}</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Expected Dispatch / Shipping Date <span class="text-danger">*</span></label>
                            <input type="date" name="expected_dispatch_date" class="form-control" value="{{ date('Y-m-d', strtotime('+3 days')) }}" min="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Approving Officer Name <span class="text-danger">*</span></label>
                            <input type="text" name="officer_name" class="form-control" placeholder="e.g. Fulfillment Manager John" required>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="auto_reserve" value="1" id="autoReserveCheck" checked>
                                <label class="form-check-label small fw-semibold" for="autoReserveCheck">
                                    Automatically Reserve Finished Batch Stock in Warehouse
                                </label>
                            </div>
                            <small style="color: var(--smt-text-muted); font-size: 11px;">Locks the required batch volume to prevent double-allocation to other orders.</small>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Approval Remarks & Fulfillment Notes</label>
                            <textarea name="approval_notes" class="form-control" rows="2" placeholder="Packaging requirements, temperature-controlled transit confirmed..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-success text-white">Confirm & Approve Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- REJECTION MODAL --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form action="{{ route('manufacturer.orders.reject', $order->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold text-danger" id="rejectModalLabel"><i class="bi bi-x-circle me-1"></i> Reject Purchase Order</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="e.g. Requested quantity exceeds current available batch stock. Reorder scheduled for next month." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-danger text-white">Reject Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
