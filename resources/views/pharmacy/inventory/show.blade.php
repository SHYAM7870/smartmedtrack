@extends('layouts.pharmacy')

@section('title', $inventory->item_name . ' — SmartMedTrack')
@section('page-title', 'Medicine Stock Specifications')
@section('page-subtitle', 'Batch #' . $inventory->batch_number . ' &bull; ' . $inventory->item_name)

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-11">

            <!-- TOP NAV LINK -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="{{ route('pharmacy.inventory.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Inventory
                </a>
                <div class="d-flex gap-2">
                    <a href="{{ route('pharmacy.sales.create', ['preselect_inventory_id' => $inventory->id]) }}" class="btn btn-teal btn-sm">
                        <i class="bi bi-receipt me-1"></i> Dispense at POS
                    </a>
                </div>
            </div>

            <!-- MAIN INVENTORY CARD -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-4">
                    <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h4 class="fw-bold mb-0">{{ $inventory->item_name }}</h4>
                                @if ($inventory->status === 'active')
                                    <span class="badge badge-soft-success">In Stock</span>
                                @elseif ($inventory->status === 'low_stock')
                                    <span class="badge badge-soft-warning">Low Stock</span>
                                @elseif ($inventory->status === 'out_of_stock')
                                    <span class="badge badge-soft-danger">Out of Stock</span>
                                @elseif ($inventory->status === 'recalled')
                                    <span class="badge badge-soft-danger"><i class="bi bi-shield-x me-1"></i> Recalled</span>
                                @elseif ($inventory->status === 'quarantined')
                                    <span class="badge badge-soft-warning"><i class="bi bi-slash-circle me-1"></i> Quarantined</span>
                                @elseif ($inventory->status === 'expired')
                                    <span class="badge badge-soft-danger">Expired</span>
                                @endif
                            </div>
                            <small class="text-muted">
                                {{ $inventory->dosage_form ?? 'Dosage Form' }} &bull; {{ $inventory->category ?? 'Pharmaceutical' }} &bull; Shelf Bay: <strong>{{ $inventory->storage_location ?? 'Main Dispensary' }}</strong>
                            </small>
                        </div>
                        <div class="text-md-end">
                            <span class="d-block text-muted" style="font-size: 0.75rem;">CURRENT AVAILABLE STOCK</span>
                            <span class="fw-800 fs-3 text-dark">{{ number_format($inventory->current_stock) }}</span> <small class="text-muted">units</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- DETAILS GRID -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">BATCH NUMBER</small>
                                <span class="fw-bold fw-mono text-dark">{{ $inventory->batch_number }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">UNIT RETAIL PRICE</small>
                                <span class="fw-bold text-success fs-6">${{ number_format($inventory->unit_price, 2) }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">TOTAL ASSET VALUATION</small>
                                <span class="fw-bold text-dark fs-6">${{ number_format($inventory->current_stock * $inventory->unit_price, 2) }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="p-3 rounded-3" style="background: var(--smt-border-subtle);">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">EXPIRY DATE</small>
                                <span class="fw-bold text-dark fs-6">{{ $inventory->expiry_date ? \Carbon\Carbon::parse($inventory->expiry_date)->format('M d, Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- UPDATE FORM -->
                    <div class="card border p-4 mb-4" style="border-radius: 14px; background: var(--smt-card-bg);">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-sliders text-teal"></i> Update Stock Level & Parameters
                        </h6>

                        <form action="{{ route('pharmacy.inventory.update-stock', $inventory->id) }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <label class="form-label fw-600" style="font-size: 0.85rem;">Stock Count (Units)</label>
                                    <input type="number" name="current_stock" class="form-control" value="{{ $inventory->current_stock }}" min="0" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label fw-600" style="font-size: 0.85rem;">Reorder Threshold</label>
                                    <input type="number" name="reorder_level" class="form-control" value="{{ $inventory->reorder_level }}" min="1" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label fw-600" style="font-size: 0.85rem;">Unit Retail Price ($)</label>
                                    <input type="number" step="0.01" name="unit_price" class="form-control" value="{{ $inventory->unit_price }}" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label fw-600" style="font-size: 0.85rem;">Operational Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="active" {{ $inventory->status === 'active' ? 'selected' : '' }}>Active (Normal)</option>
                                        <option value="low_stock" {{ $inventory->status === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                        <option value="out_of_stock" {{ $inventory->status === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                        <option value="quarantined" {{ $inventory->status === 'quarantined' ? 'selected' : '' }}>Quarantined</option>
                                        <option value="recalled" {{ $inventory->status === 'recalled' ? 'selected' : '' }}>Recalled</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-600" style="font-size: 0.85rem;">Storage Location / Bay</label>
                                    <input type="text" name="storage_location" class="form-control" value="{{ $inventory->storage_location }}">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                <button type="submit" class="btn btn-teal px-4">
                                    <i class="bi bi-check-lg me-1"></i> Update Inventory Record
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- RECENT SALES / DISPENSING HISTORY FOR THIS ITEM -->
                    <h6 class="fw-bold mb-2">Recent Counter Dispensing History</h6>
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Receipt #</th>
                                    <th>Date</th>
                                    <th>Customer / Rx</th>
                                    <th>Units Dispensed</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentSales as $saleItem)
                                    <tr>
                                        <td>
                                            <a href="{{ route('pharmacy.sales.show', $saleItem->pharmacy_sale_id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                                {{ $saleItem->sale->receipt_number ?? 'REC-' . $saleItem->pharmacy_sale_id }}
                                            </a>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $saleItem->created_at->format('M d, Y &bull; H:i') }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark">{{ $saleItem->sale->customer_name ?? 'Walk-in Patient' }}</div>
                                            <small class="text-muted">{{ $saleItem->sale->prescription_number ?? 'OTC' }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $saleItem->quantity }}</span> units
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">${{ number_format($saleItem->subtotal, 2) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No sales recorded for this batch yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
