<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\DistributorInventory;
use App\Models\InventoryAdjustment;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentReceivingController extends Controller
{
    /**
     * 41. Receiving: View incoming shipment list
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Shipment::with(['sender', 'batch.product'])
            ->where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)
                  ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
                  ->orWhereNull('receiver_id');
            });

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%")
                  ->orWhereHas('sender', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('receiving_status')) {
            $query->where('receiving_status', $request->receiving_status);
        }

        $shipments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $metrics = [
            'total_incoming' => Shipment::where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%');
            })->count(),
            'pending_intake' => Shipment::where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%');
            })->where('receiving_status', 'pending')->count(),
            'accepted' => Shipment::where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%');
            })->where('receiving_status', 'accepted')->count(),
            'issues_reported' => Shipment::where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%');
            })->where('receiving_status', 'issue_reported')->count(),
        ];

        return view('distributor.receiving.index', compact('shipments', 'metrics'));
    }

    /**
     * 41. Receiving: View single incoming shipment details
     */
    public function show($id)
    {
        $user = Auth::user();

        $shipment = Shipment::with(['sender', 'batch.product', 'receivedByUser'])
            ->where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)
                  ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
                  ->orWhereNull('receiver_id');
            })
            ->findOrFail($id);

        return view('distributor.receiving.show', compact('shipment'));
    }

    /**
     * 42. Receiving: Check & verify physical quantity
     */
    public function checkQuantity(Request $request, $id)
    {
        $user = Auth::user();

        $shipment = Shipment::where(function ($q) use ($user) {
            $q->where('receiver_id', $user->id)
              ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
              ->orWhereNull('receiver_id');
        })->findOrFail($id);

        $validated = $request->validate([
            'received_quantity' => ['required', 'integer', 'min:0'],
            'verification_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $shipment->update([
            'received_quantity' => $validated['received_quantity'],
            'receiving_status' => 'verified_quantity',
            'received_by' => $user->id,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Shipment Quantity Count Verified',
            'category' => 'shipment',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'expected_quantity' => $shipment->quantity,
                'received_quantity' => $validated['received_quantity'],
                'notes' => $validated['verification_notes'] ?? null,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', 'Shipment count verified: ' . number_format($validated['received_quantity']) . ' units checked.');
    }

    /**
     * 43. Receiving: Accept incoming shipment into distributor warehouse inventory
     */
    public function acceptShipment(Request $request, $id)
    {
        $user = Auth::user();

        $shipment = Shipment::where(function ($q) use ($user) {
            $q->where('receiver_id', $user->id)
              ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
              ->orWhereNull('receiver_id');
        })->findOrFail($id);

        $validated = $request->validate([
            'storage_section' => ['nullable', 'string', 'max:255'],
            'acceptance_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $receivedQty = $shipment->received_quantity ?? $shipment->quantity;

        $shipment->update([
            'status' => 'delivered',
            'receiving_status' => 'accepted',
            'received_quantity' => $receivedQty,
            'delivered_at' => $shipment->delivered_at ?? now(),
            'received_at' => now(),
            'received_by' => $user->id,
            'issue_type' => null,
            'issue_description' => null,
        ]);

        // Dynamically stock the accepted quantity into Distributor Warehouse Inventory
        $shipment->loadMissing(['batch.product']);
        $batch = $shipment->batch;
        $product = $batch?->product;

        $inventory = DistributorInventory::where('user_id', $user->id)
            ->where(function ($q) use ($shipment, $batch) {
                if ($batch) {
                    $q->where('product_batch_id', $batch->id)
                      ->orWhere('batch_number', $batch->batch_number);
                } else {
                    $q->where('item_name', $shipment->product_name);
                }
            })
            ->first();

        if (!$inventory) {
            $inventory = DistributorInventory::create([
                'user_id' => $user->id,
                'product_id' => $product?->id,
                'product_batch_id' => $batch?->id,
                'item_name' => $product?->product_name ?? $shipment->product_name,
                'generic_name' => $product?->generic_name ?? $shipment->product_name,
                'category' => $product?->category ?? 'Pharmaceutical',
                'dosage_form' => $product?->dosage_form ?? 'Units',
                'strength' => $product?->strength ?? '',
                'batch_number' => $batch?->batch_number ?? ('BATCH-' . substr(str_replace('-', '', $shipment->tracking_number), -6)),
                'current_stock' => $receivedQty,
                'reorder_level' => 100,
                'storage_location' => $validated['storage_section'] ?: 'Main Storage Bay 1',
                'expiry_date' => $batch?->expiry_date ?? now()->addYears(2),
                'unit_price' => $product?->unit_price ?? 15.00,
                'unit_of_measurement' => $product?->unit_of_measurement ?? 'Units',
                'status' => 'in_stock',
                'notes' => 'Received from shipment ' . $shipment->tracking_number,
            ]);

            InventoryAdjustment::create([
                'inventory_id' => $inventory->id,
                'user_id' => $user->id,
                'adjustment_type' => 'intake_shipment',
                'quantity_before' => 0,
                'quantity_change' => $receivedQty,
                'quantity_after' => $receivedQty,
                'reason' => "Incoming shipment {$shipment->tracking_number} accepted into warehouse inventory",
            ]);
        } else {
            $qtyBefore = $inventory->current_stock;
            $qtyAfter = $qtyBefore + $receivedQty;
            $inventory->update([
                'current_stock' => $qtyAfter,
                'storage_location' => $validated['storage_section'] ?: $inventory->storage_location,
                'status' => $qtyAfter > $inventory->reorder_level ? 'in_stock' : 'low_stock',
            ]);

            InventoryAdjustment::create([
                'inventory_id' => $inventory->id,
                'user_id' => $user->id,
                'adjustment_type' => 'intake_shipment',
                'quantity_before' => $qtyBefore,
                'quantity_change' => $receivedQty,
                'quantity_after' => $qtyAfter,
                'reason' => "Incoming shipment {$shipment->tracking_number} accepted and restocked",
            ]);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Incoming Shipment Accepted & Stocked',
            'category' => 'shipment',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'product_name' => $shipment->product_name,
                'quantity_accepted' => $receivedQty,
                'storage_section' => $validated['storage_section'] ?? 'Main Storage',
                'notes' => $validated['acceptance_notes'] ?? null,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Shipment {$shipment->tracking_number} accepted and successfully received into inventory.");
    }

    /**
     * 44. Receiving: Report shipment issue (damaged packaging, quantity discrepancy, temperature excursion)
     */
    public function reportIssue(Request $request, $id)
    {
        $user = Auth::user();

        $shipment = Shipment::where(function ($q) use ($user) {
            $q->where('receiver_id', $user->id)
              ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
              ->orWhereNull('receiver_id');
        })->findOrFail($id);

        $validated = $request->validate([
            'issue_type' => ['required', 'string', 'in:damaged_packaging,quantity_mismatch,seal_broken,temperature_violation,wrong_product,expired_stock'],
            'issue_description' => ['required', 'string', 'max:1000'],
            'severity' => ['required', 'in:low,medium,high,critical'],
        ]);

        $shipment->update([
            'receiving_status' => 'issue_reported',
            'issue_type' => $validated['issue_type'],
            'issue_description' => $validated['issue_description'],
            'received_by' => $user->id,
        ]);

        // Auto-create a formal regulatory/investigation ticket under complaints
        $ticketNo = 'INC-' . strtoupper(uniqid());
        Complaint::create([
            'complaint_ticket' => $ticketNo,
            'user_id' => $user->id,
            'reporter_name' => $user->name,
            'reporter_email' => $user->email,
            'reporter_type' => 'distributor',
            'batch_number' => $shipment->batch->batch_number ?? 'UNKNOWN-BATCH',
            'title' => 'Shipment Incident: ' . ucfirst(str_replace('_', ' ', $validated['issue_type'])) . " ({$shipment->tracking_number})",
            'description' => "Reported by {$user->name} on shipment {$shipment->tracking_number}. Details: " . $validated['issue_description'],
            'severity' => $validated['severity'],
            'status' => 'investigating',
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Shipment Issue Discrepancy Filed',
            'category' => 'security',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'issue_type' => $validated['issue_type'],
                'severity' => $validated['severity'],
                'incident_ticket' => $ticketNo,
                'description' => $validated['issue_description'],
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('warning_message', "Discrepancy reported for shipment {$shipment->tracking_number}. Incident Ticket {$ticketNo} opened.");
    }
}
