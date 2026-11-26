<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\DistributorReturn;
use App\Models\InventoryAdjustment;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Recall;
use App\Models\RecallReturn;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DistributorRecallController extends Controller
{
    /**
     * Recalls: Handle recalled stock - List active recalls & warehouse exposure
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Recall::with(['product', 'batch', 'manufacturer', 'returns']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('recall_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhereHas('product', fn($pq) => $pq->where('product_name', 'like', "%{$search}%")->orWhere('generic_name', 'like', "%{$search}%"))
                  ->orWhereHas('batch', fn($bq) => $bq->where('batch_number', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('recall_class')) {
            $query->where('recall_class', $request->recall_class);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $recalls = $query->latest('initiated_at')->paginate(10)->withQueryString();

        // Check distributor's inventory matches
        $distributorInventories = DistributorInventory::where('user_id', $user->id)->get()->keyBy('batch_number');

        // Calculate summary metrics
        $allRecalls = Recall::all();
        $recalledBatchNumbers = ProductBatch::whereIn('id', $allRecalls->pluck('product_batch_id'))->pluck('batch_number');
        $affectedInventoryCount = DistributorInventory::where('user_id', $user->id)
            ->whereIn('batch_number', $recalledBatchNumbers)
            ->count();
        
        $totalQuarantinedStock = DistributorInventory::where('user_id', $user->id)
            ->where('status', 'recalled_quarantine')
            ->sum('current_stock');

        $returnsLoggedByDistributor = RecallReturn::where('returned_by_user_id', $user->id)->sum('quantity_returned');

        $metrics = [
            'total_recalls' => $allRecalls->count(),
            'active_recalls' => $allRecalls->whereIn('status', ['initiated', 'in_progress', 'quarantine_review'])->count(),
            'warehouse_affected_batches' => $affectedInventoryCount,
            'quarantined_units' => $totalQuarantinedStock,
            'returns_processed' => $returnsLoggedByDistributor,
        ];

        return view('distributor.recalls.index', compact('recalls', 'distributorInventories', 'metrics'));
    }

    /**
     * Recalls: View single recall details & action directives
     */
    public function show($id)
    {
        $user = Auth::user();

        $recall = Recall::with(['product', 'batch', 'manufacturer', 'returns' => function ($q) use ($user) {
            $q->where('returned_by_user_id', $user->id)->orWhere('source_name', $user->name);
        }])->findOrFail($id);

        $inventory = DistributorInventory::where('user_id', $user->id)
            ->where('batch_number', $recall->batch->batch_number ?? '')
            ->first();

        $dispatchedShipments = Shipment::where('sender_id', $user->id)
            ->where('batch_id', $recall->product_batch_id)
            ->latest()
            ->get();

        return view('distributor.recalls.show', compact('recall', 'inventory', 'dispatchedShipments'));
    }

    /**
     * Recalls: Quarantine distributor warehouse stock for the recalled batch
     */
    public function quarantineStock(Request $request, $id)
    {
        $user = Auth::user();

        $recall = Recall::with('batch')->findOrFail($id);
        $batchNumber = $recall->batch->batch_number ?? null;

        $inventory = DistributorInventory::where('user_id', $user->id)
            ->where('batch_number', $batchNumber)
            ->first();

        if (!$inventory) {
            return back()->with('error_message', 'No matching batch inventory found in your warehouse to quarantine.');
        }

        $validated = $request->validate([
            'quarantine_location' => ['nullable', 'string', 'max:255'],
            'quarantine_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $qtyToQuarantine = $inventory->current_stock;

        $inventory->update([
            'status' => 'recalled_quarantine',
            'storage_location' => $validated['quarantine_location'] ?? ($inventory->storage_location . ' [QUARANTINED VAULT]'),
        ]);

        // Record Inventory Adjustment
        InventoryAdjustment::create([
            'inventory_id' => $inventory->id,
            'user_id' => $user->id,
            'adjustment_type' => 'recalled_quarantine',
            'quantity_before' => $qtyToQuarantine,
            'quantity_change' => 0,
            'quantity_after' => $qtyToQuarantine,
            'reason' => "Mandatory Quarantine under Recall {$recall->recall_number}: " . ($validated['quarantine_notes'] ?? 'Batch locked from order allocation and fulfillment.'),
        ]);

        // Increment recall quarantined quantity
        $recall->increment('quarantined_quantity', $qtyToQuarantine);
        if ($recall->status === 'initiated') {
            $recall->update(['status' => 'in_progress']);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Warehouse Stock Quarantined under Recall',
            'category' => 'compliance',
            'details' => [
                'recall_number' => $recall->recall_number,
                'batch_number' => $batchNumber,
                'quarantined_units' => $qtyToQuarantine,
                'location' => $inventory->storage_location,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Successfully quarantined {$qtyToQuarantine} units of Batch {$batchNumber} under Recall {$recall->recall_number}.");
    }

    /**
     * Recalls: Intake returned recalled stock from downstream pharmacy / clinic
     */
    public function logPharmacyReturn(Request $request, $id)
    {
        $user = Auth::user();

        $recall = Recall::with('batch', 'product')->findOrFail($id);

        $validated = $request->validate([
            'pharmacy_name' => ['required', 'string', 'max:255'],
            'pharmacy_location' => ['nullable', 'string', 'max:255'],
            'quantity_returned' => ['required', 'integer', 'min:1'],
            'lot_condition' => ['required', 'in:sealed,opened,damaged,expired'],
            'inspection_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $returnReference = 'REC-RET-' . date('Y') . '-' . strtoupper(Str::random(6));

        // Create recall_return record
        $recallReturn = RecallReturn::create([
            'recall_id' => $recall->id,
            'user_id' => $recall->user_id, // Manufacturer
            'return_reference' => $returnReference,
            'return_source_type' => 'pharmacy',
            'returned_by_user_id' => $user->id,
            'source_name' => $validated['pharmacy_name'],
            'source_location' => $validated['pharmacy_location'] ?? 'Downstream Pharmacy Facility',
            'quantity_returned' => $validated['quantity_returned'],
            'disposition_status' => 'in_quarantine',
            'lot_condition' => $validated['lot_condition'],
            'inspection_notes' => $validated['inspection_notes'] ?? 'Received and secured into quarantine holding.',
            'received_at' => now(),
            'received_by_officer' => $user->name,
        ]);

        // Also track under Distributor Returns RMA system
        DistributorReturn::create([
            'return_number' => 'RMA-' . date('Y') . '-' . rand(10000, 99999),
            'distributor_id' => $user->id,
            'source_type' => 'pharmacy',
            'client_name' => $validated['pharmacy_name'],
            'item_name' => $recall->product->name ?? $recall->product->product_name ?? 'Recalled Medicine',
            'batch_number' => $recall->batch->batch_number ?? 'BATCH-RECALL',
            'quantity_returned' => $validated['quantity_returned'],
            'return_reason' => 'regulatory_recall',
            'condition' => $validated['lot_condition'] === 'sealed' ? 'unopened_salable' : 'quarantined',
            'disposition' => 'quarantined_vault',
            'inspection_notes' => "RMA under Recall {$recall->recall_number}: " . ($validated['inspection_notes'] ?? ''),
            'received_at' => now(),
            'processed_by' => $user->id,
        ]);

        // Update recall quantities
        $recall->increment('returned_quantity', $validated['quantity_returned']);
        $recall->increment('quarantined_quantity', $validated['quantity_returned']);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Recalled Pharmacy Return Received & Quarantined',
            'category' => 'compliance',
            'details' => [
                'recall_number' => $recall->recall_number,
                'return_reference' => $returnReference,
                'pharmacy_name' => $validated['pharmacy_name'],
                'quantity_returned' => $validated['quantity_returned'],
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Recorded return of {$validated['quantity_returned']} units from {$validated['pharmacy_name']} (Ref: {$returnReference}).");
    }

    /**
     * Recalls: Dispatch quarantined recalled stock back to the Manufacturer
     */
    public function returnToManufacturer(Request $request, $id)
    {
        $user = Auth::user();

        $recall = Recall::with(['product', 'batch', 'manufacturer'])->findOrFail($id);

        $validated = $request->validate([
            'quantity_to_ship' => ['required', 'integer', 'min:1'],
            'carrier_name' => ['required', 'string', 'max:150'],
            'tracking_code' => ['nullable', 'string', 'max:100'],
            'shipping_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $trackingNumber = $validated['tracking_code'] ?: ('TRK-REV-REC-' . date('Y') . '-' . strtoupper(Str::random(6)));

        $shipment = Shipment::create([
            'tracking_number' => $trackingNumber,
            'sender_id' => $user->id,
            'receiver_id' => $recall->user_id, // Manufacturer
            'receiver_name' => $recall->manufacturer->name ?? 'Origin Manufacturer Plant',
            'batch_id' => $recall->product_batch_id,
            'product_name' => $recall->product->name ?? $recall->product->product_name ?? 'Recalled Product',
            'quantity' => $validated['quantity_to_ship'],
            'carrier_name' => $validated['carrier_name'],
            'origin_address' => 'Distributor Central Quarantine Dock',
            'destination_address' => 'Manufacturer Disposal & Quarantine Facility',
            'status' => 'in_transit',
            'receiving_status' => 'pending',
            'notes' => "Reverse logistics shipment of recalled stock for Recall {$recall->recall_number}. " . ($validated['shipping_notes'] ?? ''),
            'dispatched_at' => now(),
        ]);

        // If distributor has inventory, reduce stock accordingly
        $inventory = DistributorInventory::where('user_id', $user->id)
            ->where('batch_number', $recall->batch->batch_number ?? '')
            ->first();

        if ($inventory) {
            $newStock = max(0, $inventory->current_stock - $validated['quantity_to_ship']);
            $inventory->update(['current_stock' => $newStock]);

            InventoryAdjustment::create([
                'inventory_id' => $inventory->id,
                'user_id' => $user->id,
                'adjustment_type' => 'recalled_return_dispatch',
                'quantity_before' => $inventory->current_stock + $validated['quantity_to_ship'],
                'quantity_change' => -$validated['quantity_to_ship'],
                'quantity_after' => $newStock,
                'reason' => "Dispatched to Manufacturer under Recall {$recall->recall_number} (Tracking: {$trackingNumber})",
            ]);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Recalled Stock Dispatched to Manufacturer',
            'category' => 'shipment',
            'details' => [
                'recall_number' => $recall->recall_number,
                'tracking_number' => $trackingNumber,
                'quantity_shipped' => $validated['quantity_to_ship'],
                'manufacturer' => $recall->manufacturer->name ?? 'Manufacturer',
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Created reverse shipment {$trackingNumber} to return {$validated['quantity_to_ship']} units to manufacturer.");
    }
}
