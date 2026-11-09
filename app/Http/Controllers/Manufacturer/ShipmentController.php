<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ProductBatch;
use App\Models\User;
use App\Models\AuditLog;
use App\Models\StockReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Shipment::with(['batch.product', 'receiver'])
            ->where('sender_id', $user->id);

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Temperature Alert
        if ($request->filled('temp_alert')) {
            if ($request->temp_alert === 'alert') {
                $query->where('temperature_alert', true);
            } elseif ($request->temp_alert === 'normal') {
                $query->where('temperature_alert', false);
            }
        }

        // Search by tracking number, product name, or receiver name
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('tracking_number', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('receiver_name', 'like', "%{$s}%");
            });
        }

        $shipments = $query->latest()->paginate(15)->withQueryString();

        // High-level statistics
        $allShipments = Shipment::where('sender_id', $user->id);
        $stats = [
            'total'             => (clone $allShipments)->count(),
            'in_transit'        => (clone $allShipments)->where('status', 'in_transit')->count(),
            'delivered'         => (clone $allShipments)->where('status', 'delivered')->count(),
            'delayed'           => (clone $allShipments)->where('status', 'delayed')->count(),
            'temperature_alert' => (clone $allShipments)->where('temperature_alert', true)->count(),
        ];

        return view('manufacturer.shipments.index', compact('shipments', 'stats'));
    }

    public function create()
    {
        $user = Auth::user();

        // Eligible batches with available quantity
        $batches = ProductBatch::with('product')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereDate('expiry_date', '>=', now())
            ->get()
            ->filter(function ($b) {
                return ($b->quantity - ($b->quantity_reserved ?? 0)) > 0;
            });

        // Distributors / Pharmacies registered
        $distributors = User::whereIn('role', ['distributor', 'distributor_pharmacy'])
            ->where('status', 'approved')
            ->get();

        $defaultOrigin = '';
        if ($user->manufacturerProfile) {
            $defaultOrigin = $user->manufacturerProfile->facility_address ?? ($user->manufacturerProfile->address . ', ' . ($user->manufacturerProfile->city ?? ''));
        }
        if (empty($defaultOrigin)) {
            $defaultOrigin = $user->address ?? 'Manufacturer Central Plant & Logistics Hub';
        }

        $defaultTracking = 'TRK-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        return view('manufacturer.shipments.create', compact('batches', 'distributors', 'defaultOrigin', 'defaultTracking'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'tracking_number'     => ['required', 'string', 'max:50', 'unique:shipments,tracking_number'],
            'batch_id'            => ['required', 'exists:product_batches,id'],
            'receiver_type'       => ['required', 'in:registered,custom'],
            'receiver_id'         => ['nullable', 'required_if:receiver_type,registered', 'exists:users,id'],
            'receiver_name'       => ['required', 'string', 'max:255'],
            'quantity'            => ['required', 'integer', 'min:1'],
            'origin_address'      => ['required', 'string', 'max:500'],
            'destination_address' => ['required', 'string', 'max:500'],
            'dispatched_at'       => ['required', 'date'],
            'estimated_delivery'  => ['required', 'date', 'after_or_equal:dispatched_at'],
            'temperature_monitored' => ['nullable', 'boolean'],
        ]);

        $batch = ProductBatch::where('user_id', $user->id)->findOrFail($validated['batch_id']);
        $freeQty = $batch->quantity - ($batch->quantity_reserved ?? 0);

        if ($validated['quantity'] > $freeQty) {
            return back()->withInput()->with('error_message', "Insufficient free stock. Batch {$batch->batch_number} only has {$freeQty} units available.");
        }

        DB::beginTransaction();
        try {
            // Deduct stock from the batch
            $newQty = $batch->quantity - $validated['quantity'];
            $batch->update(['quantity' => max(0, $newQty)]);

            $shipment = Shipment::create([
                'tracking_number'     => strtoupper($validated['tracking_number']),
                'sender_id'           => $user->id,
                'receiver_id'         => $validated['receiver_type'] === 'registered' ? $validated['receiver_id'] : null,
                'receiver_name'       => $validated['receiver_name'],
                'batch_id'            => $batch->id,
                'product_name'        => $batch->product ? $batch->product->product_name : 'Pharmaceutical Consignment',
                'quantity'            => $validated['quantity'],
                'origin_address'      => $validated['origin_address'],
                'destination_address' => $validated['destination_address'],
                'status'              => 'in_transit',
                'dispatched_at'       => Carbon::parse($validated['dispatched_at']),
                'estimated_delivery'  => Carbon::parse($validated['estimated_delivery']),
                'delivered_at'        => null,
                'temperature_alert'   => false,
            ]);

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "CREATED SHIPMENT: {$shipment->tracking_number} with {$shipment->quantity} units of {$shipment->product_name} (Batch #{$batch->batch_number}) to {$shipment->receiver_name}",
                'category'    => 'shipment',
                'entity_type' => 'Shipment',
                'entity_id'   => $shipment->id,
                'details'     => json_encode([
                    'tracking' => $shipment->tracking_number,
                    'batch'    => $batch->batch_number,
                    'qty'      => $shipment->quantity,
                    'receiver' => $shipment->receiver_name
                ]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.shipments.show', $shipment->id)
                ->with('success_message', "Shipment consignment #{$shipment->tracking_number} created successfully and marked In-Transit!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to create shipment: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $shipment = Shipment::with(['batch.product', 'receiver', 'sender'])
            ->where('sender_id', $user->id)
            ->findOrFail($id);

        return view('manufacturer.shipments.show', compact('shipment'));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        $shipment = Shipment::where('sender_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'status'         => ['required', 'in:in_transit,delivered,delayed,held_customs,cancelled'],
            'status_note'    => ['nullable', 'string', 'max:255'],
            'delivered_date' => ['nullable', 'required_if:status,delivered', 'date'],
        ]);

        $updateData = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'delivered') {
            $updateData['delivered_at'] = $validated['delivered_date'] ? Carbon::parse($validated['delivered_date']) : now();
        } elseif ($shipment->status === 'delivered' && $validated['status'] !== 'delivered') {
            $updateData['delivered_at'] = null;
        }

        $shipment->update($updateData);

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "UPDATED SHIPMENT STATUS: {$shipment->tracking_number} updated to " . strtoupper(str_replace('_', ' ', $validated['status'])) . ($validated['status_note'] ? " - Reason: {$validated['status_note']}" : ""),
            'category'    => 'shipment',
            'entity_type' => 'Shipment',
            'entity_id'   => $shipment->id,
            'details'     => json_encode([
                'tracking' => $shipment->tracking_number,
                'status'   => $validated['status'],
                'note'     => $validated['status_note'] ?? null
            ]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Shipment status updated to " . strtoupper(str_replace('_', ' ', $validated['status'])));
    }

    public function toggleTemperatureAlert(Request $request, $id)
    {
        $user = Auth::user();
        $shipment = Shipment::where('sender_id', $user->id)->findOrFail($id);

        $newAlertState = !$shipment->temperature_alert;
        $shipment->update([
            'temperature_alert' => $newAlertState,
        ]);

        $statusText = $newAlertState ? 'TRIGGERED (Cold-Chain Excursion)' : 'CLEARED (Normal Temperature)';

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "SHIPMENT TEMPERATURE TELEMETRY: #{$shipment->tracking_number} temperature alert {$statusText}",
            'category'    => 'shipment',
            'entity_type' => 'Shipment',
            'entity_id'   => $shipment->id,
            'details'     => json_encode(['alert' => $newAlertState, 'tracking' => $shipment->tracking_number]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Shipment #{$shipment->tracking_number} temperature status updated: {$statusText}");
    }
}
