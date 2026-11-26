<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\InventoryAdjustment;
use App\Models\PharmacyOrder;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributorShipmentController extends Controller
{
    /**
     * 51. Shipments: Track delivery & outbound fleet shipments
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Shipment::with(['batch.product', 'receivedByUser'])
            ->where('sender_id', $user->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('receiver_name', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $allShipments = Shipment::where('sender_id', $user->id)->get();
        $metrics = [
            'total_dispatched' => $allShipments->count(),
            'in_transit' => $allShipments->where('status', 'in_transit')->count(),
            'delivered' => $allShipments->where('status', 'delivered')->count(),
            'temperature_alerts' => $allShipments->where('temperature_alert', true)->count(),
        ];

        // Approved orders ready for shipment creation
        $approvedOrders = PharmacyOrder::with('items')
            ->where('distributor_id', $user->id)
            ->whereIn('status', ['approved', 'processing'])
            ->get();

        $availableInventories = DistributorInventory::where('user_id', $user->id)
            ->where('current_stock', '>', 0)
            ->get();

        return view('distributor.shipments.index', compact('shipments', 'metrics', 'approvedOrders', 'availableInventories'));
    }

    /**
     * 51. Shipments: Track single delivery details & cold-chain telemetry
     */
    public function show($id)
    {
        $user = Auth::user();

        $shipment = Shipment::with(['batch.product', 'receivedByUser'])
            ->where('sender_id', $user->id)
            ->findOrFail($id);

        return view('distributor.shipments.show', compact('shipment'));
    }

    /**
     * 50. Shipments: Create pharmacy shipment
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'order_id' => ['nullable', 'exists:pharmacy_orders,id'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'destination_address' => ['required', 'string'],
            'inventory_id' => ['required', 'exists:distributor_inventories,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'estimated_delivery' => ['required', 'date'],
            'origin_address' => ['nullable', 'string', 'max:255'],
        ]);

        $inventory = DistributorInventory::where('user_id', $user->id)->findOrFail($validated['inventory_id']);
        $trackingNumber = 'TRK-PHARM-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
        $originAddress = $validated['origin_address'] ?? ($user->distributorProfile->address ?? 'Central Distribution Hub');

        $shipment = Shipment::create([
            'tracking_number' => $trackingNumber,
            'sender_id' => $user->id,
            'receiver_id' => null,
            'receiver_name' => $validated['receiver_name'],
            'batch_id' => $inventory->product_batch_id,
            'product_name' => $inventory->item_name,
            'quantity' => $validated['quantity'],
            'origin_address' => $originAddress,
            'destination_address' => $validated['destination_address'],
            'status' => 'in_transit',
            'receiving_status' => 'pending',
            'dispatched_at' => now(),
            'estimated_delivery' => $validated['estimated_delivery'],
            'temperature_alert' => false,
        ]);

        // If created from a pharmacy order, update order status to dispatched and associate pharmacy receiver
        if (!empty($validated['order_id'])) {
            $order = PharmacyOrder::where('distributor_id', $user->id)->find($validated['order_id']);
            if ($order) {
                $order->update(['status' => 'dispatched']);
                $shipment->update([
                    'receiver_id' => $order->pharmacy_user_id,
                ]);
            }
        } else {
            // Direct manual dispatch: deduct stock from distributor inventory
            $qtyBefore = $inventory->current_stock;
            $qtyAfter = max(0, $qtyBefore - $validated['quantity']);
            $inventory->update([
                'current_stock' => $qtyAfter,
                'status' => $qtyAfter <= 0 ? 'out_of_stock' : ($qtyAfter <= $inventory->reorder_level ? 'low_stock' : 'in_stock'),
            ]);

            InventoryAdjustment::create([
                'inventory_id' => $inventory->id,
                'user_id' => $user->id,
                'adjustment_type' => 'dispatch_shipment',
                'quantity_before' => $qtyBefore,
                'quantity_change' => -$validated['quantity'],
                'quantity_after' => $qtyAfter,
                'reason' => "Manual outbound shipment dispatch {$trackingNumber}",
            ]);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Shipment Dispatched',
            'category' => 'shipment',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'receiver_name' => $shipment->receiver_name,
                'product_name' => $shipment->product_name,
                'quantity' => $shipment->quantity,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Shipment {$shipment->tracking_number} dispatched to {$shipment->receiver_name}.");
    }

    /**
     * 51. Shipments: Update delivery status & temperature telemetry
     */
    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();

        $shipment = Shipment::where('sender_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:in_transit,delivered,delayed,cancelled'],
            'temperature_alert' => ['nullable', 'boolean'],
        ]);

        $data = [
            'status' => $validated['status'],
            'temperature_alert' => $request->boolean('temperature_alert'),
        ];

        if ($validated['status'] === 'delivered' && !$shipment->delivered_at) {
            $data['delivered_at'] = now();
            $data['receiving_status'] = 'accepted';
        }

        $shipment->update($data);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Shipment Delivery Status Updated',
            'category' => 'shipment',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'new_status' => $validated['status'],
                'temperature_alert' => $request->boolean('temperature_alert'),
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Delivery status for {$shipment->tracking_number} updated to " . ucfirst(str_replace('_', ' ', $validated['status'])) . '.');
    }
}
