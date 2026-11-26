<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\PharmacyOrder;
use App\Models\PharmacyOrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyOrderController extends Controller
{
    /**
     * 59. Medicine Orders: View Purchase Orders & Order History
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PharmacyOrder::with(['distributor.distributorProfile', 'items'])
            ->where('pharmacy_user_id', $user->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('pharmacy_name', 'like', "%{$search}%")
                  ->orWhereHas('distributor', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%")
                         ->orWhereHas('distributorProfile', function ($dp) use ($search) {
                             $dp->where('organization_name', 'like', "%{$search}%");
                         });
                  })
                  ->orWhereHas('items', function ($iq) use ($search) {
                      $iq->where('item_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $allOrders = PharmacyOrder::where('pharmacy_user_id', $user->id)->get();
        $totalOrdersCount = $allOrders->count();
        $pendingOrdersCount = $allOrders->where('status', 'pending')->count();
        $approvedOrdersCount = $allOrders->whereIn('status', ['approved', 'processing', 'shipped'])->count();
        $fulfilledOrdersCount = $allOrders->where('status', 'fulfilled')->count();

        $metrics = [
            'total_orders' => $totalOrdersCount,
            'pending_approval' => $pendingOrdersCount,
            'approved_processing' => $approvedOrdersCount,
            'dispatched_in_transit' => $allOrders->where('status', 'dispatched')->count(),
            'completed_delivered' => $fulfilledOrdersCount,
            'total_spend' => (float) $allOrders->whereNotIn('status', ['rejected'])->sum('total_amount'),
        ];

        return view('pharmacy.orders.index', compact(
            'orders',
            'metrics',
            'totalOrdersCount',
            'pendingOrdersCount',
            'approvedOrdersCount',
            'fulfilledOrdersCount'
        ));
    }

    /**
     * 59. Medicine Orders: Order Creation Screen
     */
    public function create(Request $request)
    {
        $user = Auth::user();

        // 1. Fetch Approved Licensed Distributors
        $distributors = User::where(function ($q) {
            $q->where('role', 'distributor')
              ->orWhere(function ($sub) {
                  $sub->where('role', 'distributor_pharmacy')
                      ->whereHas('distributorProfile', function ($dp) {
                          $dp->where('organization_type', '!=', 'pharmacy');
                      });
              });
        })->whereIn('status', ['approved', 'verified'])
          ->with('distributorProfile')
          ->orderBy('name')
          ->get();

        $catalogMedicines = Product::where('status', 'active')->orderBy('product_name')->get();

        // Pre-selected distributor if query string provided
        $selectedDistributorId = $request->get('distributor_id');
        if (!$selectedDistributorId && $distributors->isNotEmpty()) {
            $selectedDistributorId = $distributors->first()->id;
        }

        // Available items from selected distributor (or all distributors)
        $availableItemsQuery = DistributorInventory::where('current_stock', '>', 0)
            ->where('status', 'in_stock')
            ->with(['product', 'batch']);

        if ($selectedDistributorId) {
            $availableItemsQuery->where('user_id', $selectedDistributorId);
        }

        $availableItems = $availableItemsQuery->orderBy('item_name')->get();

        $pharmacyProfile = $user->distributorProfile;

        return view('pharmacy.orders.create', compact('distributors', 'catalogMedicines', 'selectedDistributorId', 'availableItems', 'pharmacyProfile'));
    }

    /**
     * 59. Medicine Orders: Submit New Purchase Order to Distributor
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'distributor_id' => ['required', 'exists:users,id'],
            'delivery_address' => ['nullable', 'string', 'max:500'],
            'requested_delivery_date' => ['nullable', 'date'],
            'priority' => ['nullable', 'string'],
            'urgency' => ['nullable', 'string'],
            'payment_status' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'medicine_name' => ['nullable', 'string', 'max:255'],
            'dosage_form' => ['nullable', 'string', 'max:100'],
            'quantity_requested' => ['nullable', 'integer', 'min:1'],
            'items' => ['nullable', 'array'],
        ]);

        $distributor = User::with('distributorProfile')->findOrFail($validated['distributor_id']);
        $profile = $user->distributorProfile;

        $orderNumber = 'RX-ORD-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
        $priority = $validated['priority'] ?? $validated['urgency'] ?? 'normal';
        if ($priority === 'standard') {
            $priority = 'normal';
        }

        $deliveryAddress = $validated['delivery_address'] ?? ($profile?->address ?? 'Dispensary Receiving Dock');
        $paymentStatus = $validated['payment_status'] ?? 'pending_invoice';

        $order = PharmacyOrder::create([
            'order_number' => $orderNumber,
            'distributor_id' => $distributor->id,
            'pharmacy_user_id' => $user->id,
            'pharmacy_name' => $profile?->organization_name ?? $user->organization_name ?? $user->name,
            'pharmacy_license' => $profile?->license_number ?? 'LIC-PENDING',
            'contact_person' => $profile?->authorized_person ?? $user->name,
            'contact_phone' => $profile?->contact_number ?? $user->phone,
            'contact_email' => $profile?->official_email ?? $user->email,
            'delivery_address' => $deliveryAddress,
            'order_date' => now()->toDateString(),
            'requested_delivery_date' => $validated['requested_delivery_date'] ?? null,
            'priority' => $priority,
            'payment_status' => $paymentStatus,
            'total_amount' => 0.00,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        $totalAmount = 0.00;

        if (!empty($validated['items'])) {
            foreach ($validated['items'] as $itemData) {
                $inv = DistributorInventory::find($itemData['inventory_id'] ?? null);
                $qty = (int) ($itemData['quantity'] ?? 1);
                $unitPrice = $inv ? (float) $inv->unit_price : 15.00;
                $lineTotal = round($qty * $unitPrice, 2);
                $totalAmount += $lineTotal;

                PharmacyOrderItem::create([
                    'pharmacy_order_id' => $order->id,
                    'inventory_id' => $inv?->id,
                    'item_name' => $inv?->item_name ?? ($itemData['item_name'] ?? 'Medicine'),
                    'dosage_form' => $inv?->dosage_form ?? 'Tablet',
                    'strength' => $inv?->strength ?? 'Standard',
                    'batch_number' => $inv?->batch_number ?? 'N/A',
                    'quantity_ordered' => $qty,
                    'quantity_fulfilled' => 0,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                    'unit_of_measurement' => $inv?->unit_of_measurement ?? 'Boxes',
                ]);
            }
        } elseif (!empty($validated['medicine_name'])) {
            $qty = (int) ($validated['quantity_requested'] ?? 100);
            $unitPrice = 15.00;
            $lineTotal = round($qty * $unitPrice, 2);
            $totalAmount = $lineTotal;

            PharmacyOrderItem::create([
                'pharmacy_order_id' => $order->id,
                'inventory_id' => null,
                'item_name' => $validated['medicine_name'],
                'dosage_form' => $validated['dosage_form'] ?? 'Tablet',
                'strength' => 'Standard',
                'batch_number' => 'N/A',
                'quantity_ordered' => $qty,
                'quantity_fulfilled' => 0,
                'unit_price' => $unitPrice,
                'total_price' => $lineTotal,
                'unit_of_measurement' => 'Boxes',
            ]);
        }

        $order->update(['total_amount' => $totalAmount]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Medicine Order Created',
            'category' => 'orders',
            'details' => [
                'order_number' => $order->order_number,
                'distributor_name' => $distributor->organization_name ?? $distributor->name,
                'total_amount' => $totalAmount,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('pharmacy.orders.index')
            ->with('success', "Medicine Purchase Order {$order->order_number} submitted to {$distributor->name} successfully.");
    }

    /**
     * 59. Medicine Orders: Order Details & Live Tracking
     */
    public function show($id)
    {
        $user = Auth::user();

        $order = PharmacyOrder::with(['distributor.distributorProfile', 'items.inventory', 'approvedByUser'])
            ->where('pharmacy_user_id', $user->id)
            ->findOrFail($id);

        return view('pharmacy.orders.show', compact('order'));
    }
}
