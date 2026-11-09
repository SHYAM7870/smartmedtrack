<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\InventoryAdjustment;
use App\Models\PharmacyOrder;
use App\Models\PharmacyOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyOrderController extends Controller
{
    /**
     * 48. Orders: Receive / View incoming pharmacy orders
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PharmacyOrder::with(['items.inventory', 'pharmacyUser', 'approvedByUser'])
            ->where('distributor_id', $user->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('pharmacy_name', 'like', "%{$search}%")
                  ->orWhereHas('items', function ($iq) use ($search) {
                      $iq->where('item_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $allOrders = PharmacyOrder::where('distributor_id', $user->id)->get();
        $metrics = [
            'total_orders' => $allOrders->count(),
            'pending_approval' => $allOrders->where('status', 'pending')->count(),
            'approved_processing' => $allOrders->whereIn('status', ['approved', 'processing'])->count(),
            'completed_dispatched' => $allOrders->whereIn('status', ['dispatched', 'delivered'])->count(),
        ];

        $availableInventories = DistributorInventory::where('user_id', $user->id)
            ->where('current_stock', '>', 0)
            ->orderBy('item_name')
            ->get();

        return view('distributor.orders.index', compact('orders', 'metrics', 'availableInventories'));
    }

    /**
     * 48. Orders: Receive pharmacy order details
     */
    public function show($id)
    {
        $user = Auth::user();

        $order = PharmacyOrder::with(['items.inventory', 'pharmacyUser', 'approvedByUser'])
            ->where('distributor_id', $user->id)
            ->findOrFail($id);

        return view('distributor.orders.show', compact('order'));
    }

    /**
     * Receive / Create incoming pharmacy order from retail pharmacy client
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'pharmacy_name' => ['required', 'string', 'max:255'],
            'pharmacy_license' => ['nullable', 'string', 'max:100'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'delivery_address' => ['required', 'string'],
            'requested_delivery_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:normal,high,urgent'],
            'payment_status' => ['required', 'in:pending_invoice,paid,credit_30_days,cod'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventory_id' => ['required', 'exists:distributor_inventories,id'],
            'items.*.quantity_ordered' => ['required', 'integer', 'min:1'],
        ]);

        $orderNumber = 'RX-ORD-' . date('Y') . '-' . rand(10000, 99999);
        $totalAmount = 0.00;

        $order = PharmacyOrder::create([
            'order_number' => $orderNumber,
            'distributor_id' => $user->id,
            'pharmacy_name' => $validated['pharmacy_name'],
            'pharmacy_license' => $validated['pharmacy_license'] ?? null,
            'contact_person' => $validated['contact_person'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'delivery_address' => $validated['delivery_address'],
            'order_date' => now(),
            'requested_delivery_date' => $validated['requested_delivery_date'] ?? null,
            'priority' => $validated['priority'],
            'payment_status' => $validated['payment_status'],
            'total_amount' => 0,
            'status' => 'pending',
        ]);

        foreach ($validated['items'] as $itemData) {
            $inv = DistributorInventory::where('user_id', $user->id)->findOrFail($itemData['inventory_id']);
            $qty = (int) $itemData['quantity_ordered'];
            $unitPrice = $inv->unit_price;
            $lineTotal = $qty * $unitPrice;
            $totalAmount += $lineTotal;

            PharmacyOrderItem::create([
                'pharmacy_order_id' => $order->id,
                'inventory_id' => $inv->id,
                'item_name' => $inv->item_name,
                'dosage_form' => $inv->dosage_form,
                'strength' => $inv->strength,
                'batch_number' => $inv->batch_number,
                'quantity_ordered' => $qty,
                'quantity_fulfilled' => 0,
                'unit_price' => $unitPrice,
                'total_price' => $lineTotal,
                'unit_of_measurement' => $inv->unit_of_measurement,
            ]);
        }

        $order->update(['total_amount' => $totalAmount]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Purchase Order Received',
            'category' => 'orders',
            'details' => [
                'order_number' => $order->order_number,
                'pharmacy_name' => $order->pharmacy_name,
                'total_amount' => $totalAmount,
                'items_count' => count($validated['items']),
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Order {$order->order_number} received from {$order->pharmacy_name} ($" . number_format($totalAmount, 2) . ').');
    }

    /**
     * 49. Orders: Approve pharmacy order & allocate warehouse stock
     */
    public function approve(Request $request, $id)
    {
        $user = Auth::user();

        $order = PharmacyOrder::with('items.inventory')
            ->where('distributor_id', $user->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'approval_notes' => ['nullable', 'string', 'max:500'],
            'deduct_stock_immediately' => ['nullable', 'boolean'],
        ]);

        // Verify warehouse stock availability before approving
        foreach ($order->items as $item) {
            if ($item->inventory && $item->inventory->current_stock < $item->quantity_ordered) {
                return back()->with('warning_message', "Cannot approve: Insufficient stock for '{$item->item_name}'. Required: {$item->quantity_ordered}, In Stock: {$item->inventory->current_stock}.");
            }
        }

        // Deduct/Allocate stock from distributor warehouse inventory
        foreach ($order->items as $item) {
            if ($item->inventory) {
                $qtyBefore = $item->inventory->current_stock;
                $qtyAfter = max(0, $qtyBefore - $item->quantity_ordered);

                $item->inventory->update([
                    'current_stock' => $qtyAfter,
                    'status' => $qtyAfter <= 0 ? 'out_of_stock' : ($qtyAfter <= $item->inventory->reorder_level ? 'low_stock' : 'in_stock'),
                ]);

                $item->update(['quantity_fulfilled' => $item->quantity_ordered]);

                InventoryAdjustment::create([
                    'inventory_id' => $item->inventory->id,
                    'user_id' => $user->id,
                    'adjustment_type' => 'dispatch_order',
                    'quantity_before' => $qtyBefore,
                    'quantity_change' => -1 * $item->quantity_ordered,
                    'quantity_after' => $qtyAfter,
                    'reason' => "Fulfillment allocation for Pharmacy Order {$order->order_number}",
                ]);
            }
        }

        $order->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $user->id,
            'approval_notes' => $validated['approval_notes'] ?? 'Approved and stock allocated for pharmacy dispatch.',
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Order Approved & Dispatched',
            'category' => 'orders',
            'details' => [
                'order_number' => $order->order_number,
                'pharmacy_name' => $order->pharmacy_name,
                'total_amount' => $order->total_amount,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Order {$order->order_number} approved! Inventory allocated and ready for packing/dispatch.");
    }

    /**
     * Reject pharmacy order
     */
    public function reject(Request $request, $id)
    {
        $user = Auth::user();

        $order = PharmacyOrder::where('distributor_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $order->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'approved_by' => $user->id,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Order Rejected',
            'category' => 'orders',
            'details' => [
                'order_number' => $order->order_number,
                'pharmacy_name' => $order->pharmacy_name,
                'reason' => $validated['rejection_reason'],
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('warning_message', "Order {$order->order_number} rejected.");
    }
}
