<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Shipment;
use App\Models\StockReservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Order::with(['items.product', 'items.batch', 'distributor'])
            ->where('manufacturer_id', $user->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('distributor_name', 'like', "%{$s}%")
                  ->orWhereHas('items.product', fn($pq) => $pq->where('product_name', 'like', "%{$s}%"));
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $allOrders = Order::where('manufacturer_id', $user->id);
        $stats = [
            'total_orders'    => (clone $allOrders)->count(),
            'pending_review'  => (clone $allOrders)->where('status', 'pending')->count(),
            'approved_orders' => (clone $allOrders)->where('status', 'approved')->count(),
            'processing'      => (clone $allOrders)->where('status', 'processing')->count(),
            'shipped'         => (clone $allOrders)->where('status', 'shipped')->count(),
            'total_revenue'   => (clone $allOrders)->whereNotIn('status', ['rejected', 'cancelled'])->sum('total_amount'),
        ];

        return view('manufacturer.orders.index', compact('orders', 'stats'));
    }

    public function create()
    {
        $user = Auth::user();
        $products = Product::where('user_id', $user->id)->where('status', 'active')->orderBy('product_name')->get();
        $batches = ProductBatch::with('product')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereDate('expiry_date', '>=', now())
            ->get();

        $distributors = User::whereIn('role', ['distributor', 'distributor_pharmacy', 'pharmacy'])
            ->with('distributorProfile')
            ->get();

        $year = date('Y');
        $count = Order::where('manufacturer_id', $user->id)->whereYear('created_at', $year)->count() + 1;
        $suggestedOrderNumber = 'ORD-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('manufacturer.orders.create', compact('products', 'batches', 'distributors', 'suggestedOrderNumber'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'order_number'            => ['required', 'string', 'max:50', 'unique:orders,order_number'],
            'distributor_id'          => ['nullable', 'exists:users,id'],
            'distributor_name'        => ['required', 'string', 'max:255'],
            'distributor_email'       => ['nullable', 'email', 'max:255'],
            'distributor_phone'       => ['nullable', 'string', 'max:50'],
            'shipping_address'        => ['required', 'string'],
            'order_date'              => ['required', 'date'],
            'requested_delivery_date' => ['nullable', 'date', 'after_or_equal:order_date'],
            'priority'                => ['required', 'in:normal,high,urgent'],
            'payment_terms'           => ['nullable', 'string', 'max:100'],
            'notes'                   => ['nullable', 'string'],
            'items'                   => ['required', 'array', 'min:1'],
            'items.*.product_id'      => ['required', 'exists:products,id'],
            'items.*.batch_id'        => ['nullable', 'exists:product_batches,id'],
            'items.*.quantity'        => ['required', 'numeric', 'min:1'],
            'items.*.unit_price'      => ['nullable', 'numeric', 'min:0'],
            'items.*.unit'            => ['required', 'string', 'max:30'],
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $qty = (float)$item['quantity'];
                $price = (float)($item['unit_price'] ?? 0);
                $totalAmount += ($qty * $price);
            }

            $order = Order::create([
                'order_number'            => $validated['order_number'],
                'manufacturer_id'         => $user->id,
                'distributor_id'          => $validated['distributor_id'] ?? null,
                'distributor_name'        => $validated['distributor_name'],
                'distributor_email'       => $validated['distributor_email'] ?? null,
                'distributor_phone'       => $validated['distributor_phone'] ?? null,
                'shipping_address'        => $validated['shipping_address'],
                'order_date'              => $validated['order_date'],
                'requested_delivery_date' => $validated['requested_delivery_date'] ?? null,
                'priority'                => $validated['priority'],
                'payment_terms'           => $validated['payment_terms'] ?? 'Net 30 Days',
                'total_amount'            => $totalAmount,
                'status'                  => 'pending',
                'notes'                   => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $qty = (float)$item['quantity'];
                $price = (float)($item['unit_price'] ?? 0);
                $lineTotal = $qty * $price;

                OrderItem::create([
                    'order_id'            => $order->id,
                    'product_id'          => $item['product_id'],
                    'product_batch_id'    => !empty($item['batch_id']) ? $item['batch_id'] : null,
                    'quantity_ordered'    => $qty,
                    'unit_price'          => $price,
                    'total_price'         => $lineTotal,
                    'unit_of_measurement' => $item['unit'] ?? 'Boxes',
                ]);
            }

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "RECEIVED DISTRIBUTOR ORDER: #{$order->order_number} from {$order->distributor_name} for $" . number_format($totalAmount, 2),
                'category'    => 'order',
                'entity_type' => 'Order',
                'entity_id'   => $order->id,
                'details'     => json_encode(['order' => $order->order_number, 'buyer' => $order->distributor_name, 'total' => $totalAmount]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.orders.show', $order->id)
                ->with('success_message', "Distributor Order #{$order->order_number} received and registered for review!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to receive order: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $order = Order::with(['items.product', 'items.batch', 'distributor', 'approvedByUser'])
            ->where('manufacturer_id', $user->id)
            ->findOrFail($id);

        $availableBatches = ProductBatch::where('user_id', $user->id)
            ->where('status', 'active')
            ->whereDate('expiry_date', '>=', now())
            ->get();

        return view('manufacturer.orders.show', compact('order', 'availableBatches'));
    }

    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $order = Order::with(['items.product', 'items.batch'])->where('manufacturer_id', $user->id)->findOrFail($id);

        $request->validate([
            'expected_dispatch_date' => ['required', 'date', 'after_or_equal:today'],
            'approval_notes'         => ['nullable', 'string'],
            'officer_name'           => ['required', 'string', 'max:255'],
            'auto_reserve'           => ['nullable', 'boolean'],
        ]);

        DB::beginTransaction();
        try {
            // Check stock & optionally reserve
            $autoReserve = $request->boolean('auto_reserve', true);

            foreach ($order->items as $item) {
                // If item has a specific batch assigned, check that batch; otherwise check any active batch for that product
                if ($item->product_batch_id) {
                    $batch = ProductBatch::where('user_id', $user->id)->lockForUpdate()->find($item->product_batch_id);
                    if ($batch) {
                        if ($autoReserve) {
                            if ($batch->free_quantity < $item->quantity_ordered) {
                                return back()->with('error_message', "Cannot approve: Batch #{$batch->batch_number} has only {$batch->free_quantity} free units available, but order requires {$item->quantity_ordered}.");
                            }

                            $batch->increment('quantity_reserved', (int)$item->quantity_ordered);

                            // Create reservation
                            $year = date('Y');
                            $resCount = StockReservation::where('user_id', $user->id)->whereYear('created_at', $year)->count() + 1;
                            $resCode = 'RES-' . $year . '-' . str_pad($resCount, 4, '0', STR_PAD_LEFT);

                            StockReservation::create([
                                'user_id'           => $user->id,
                                'reservation_code'  => $resCode,
                                'inventory_type'    => 'finished_batch',
                                'product_batch_id'  => $batch->id,
                                'reserved_quantity' => $item->quantity_ordered,
                                'unit'              => $item->unit_of_measurement,
                                'purpose'           => 'distributor_order',
                                'reference_id'      => $order->order_number,
                                'reserved_for'      => "Order #{$order->order_number} ({$order->distributor_name})",
                                'status'            => 'active',
                                'reserved_until'    => $request->expected_dispatch_date,
                                'reserved_by'       => $request->officer_name,
                                'notes'             => 'Auto-reserved upon order approval.',
                            ]);
                        }
                    }
                }
            }

            $order->update([
                'status'                 => 'approved',
                'approved_at'            => now(),
                'approved_by'            => $user->id,
                'approval_notes'         => $request->approval_notes ?? ("Order approved by " . $request->officer_name),
                'expected_dispatch_date' => $request->expected_dispatch_date,
            ]);

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "ORDER APPROVED: #{$order->order_number} for {$order->distributor_name} approved by {$request->officer_name}. Expected dispatch: {$order->expected_dispatch_date->format('d M, Y')}",
                'category'    => 'order',
                'entity_type' => 'Order',
                'entity_id'   => $order->id,
                'details'     => json_encode(['order' => $order->order_number, 'officer' => $request->officer_name, 'dispatch' => $order->expected_dispatch_date->toDateString()]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return back()->with('success_message', "Order #{$order->order_number} has been officially Approved! Stock has been reserved for dispatch.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_message', 'Failed to approve order: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $user = Auth::user();
        $order = Order::with('items')->where('manufacturer_id', $user->id)->findOrFail($id);

        $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5'],
        ]);

        DB::beginTransaction();
        try {
            // Release any linked reservations
            $reservations = StockReservation::where('user_id', $user->id)
                ->where('reference_id', $order->order_number)
                ->where('status', 'active')
                ->get();

            foreach ($reservations as $res) {
                if ($res->productBatch) {
                    $batch = $res->productBatch;
                    $newRes = max(0, $batch->quantity_reserved - (int)$res->reserved_quantity);
                    $batch->update(['quantity_reserved' => $newRes]);
                }
                $res->update(['status' => 'cancelled']);
            }

            $order->update([
                'status'           => 'rejected',
                'rejection_reason' => $request->rejection_reason,
            ]);

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "ORDER REJECTED: #{$order->order_number} rejected. Reason: {$request->rejection_reason}",
                'category'    => 'order',
                'entity_type' => 'Order',
                'entity_id'   => $order->id,
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return back()->with('error_message', "Order #{$order->order_number} has been rejected and reserved stock released.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_message', 'Failed to reject order: ' . $e->getMessage());
        }
    }

    public function dispatchShipment(Request $request, $id)
    {
        $user = Auth::user();
        $order = Order::with(['items.product', 'items.batch'])->where('manufacturer_id', $user->id)->findOrFail($id);

        if ($order->status !== 'approved' && $order->status !== 'processing') {
            return back()->with('error_message', 'Only approved orders can be dispatched.');
        }

        DB::beginTransaction();
        try {
            $mfgProfile = $user->manufacturerProfile;
            $originAddress = $mfgProfile ? ($mfgProfile->address . ', ' . ($mfgProfile->city ?? '')) : 'Manufacturer Main Facility';

            $firstItem = $order->items->first();
            $batch = $firstItem->batch ?? ProductBatch::where('user_id', $user->id)->where('product_id', $firstItem->product_id)->first();

            $trackingNumber = 'TRK-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $shipment = Shipment::create([
                'tracking_number'     => $trackingNumber,
                'sender_id'           => $user->id,
                'receiver_id'         => $order->distributor_id,
                'receiver_name'       => $order->distributor_name,
                'batch_id'            => $batch ? $batch->id : null,
                'product_name'        => $firstItem->product->product_name ?? 'Pharmaceutical Shipment',
                'quantity'            => (int)$order->items->sum('quantity_ordered'),
                'origin_address'      => $originAddress,
                'destination_address' => $order->shipping_address,
                'status'              => 'in_transit',
                'dispatched_at'       => now(),
                'estimated_delivery'  => $order->requested_delivery_date ? Carbon::parse($order->requested_delivery_date) : now()->addDays(3),
            ]);

            // Mark order as shipped
            $order->update(['status' => 'shipped']);

            // Consume any stock reservations and deduct on-hand batch quantity
            $reservations = StockReservation::where('user_id', $user->id)
                ->where('reference_id', $order->order_number)
                ->where('status', 'active')
                ->get();

            foreach ($reservations as $res) {
                if ($res->productBatch) {
                    $b = $res->productBatch;
                    $deductQty = (int)$res->reserved_quantity;
                    $newQty = max(0, $b->quantity - $deductQty);
                    $newRes = max(0, $b->quantity_reserved - $deductQty);
                    $b->update([
                        'quantity'          => $newQty,
                        'quantity_reserved' => $newRes,
                    ]);
                }
                $res->update(['status' => 'consumed']);
            }

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "DISPATCHED SHIPMENT: #{$shipment->tracking_number} for Order #{$order->order_number} to {$order->distributor_name}",
                'category'    => 'shipment',
                'entity_type' => 'Shipment',
                'entity_id'   => $shipment->id,
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.orders.show', $order->id)
                ->with('success_message', "Consignment dispatched! Tracking Number #{$shipment->tracking_number} generated.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_message', 'Failed to dispatch shipment: ' . $e->getMessage());
        }
    }
}
