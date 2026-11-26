<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\PharmacyInventory;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyReceivingController extends Controller
{
    /**
     * 60. Receiving: View incoming shipment consignments from distributors
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Shipment::with(['sender.distributorProfile', 'distributor.distributorProfile', 'batch.product'])
            ->where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)
                  ->orWhere('pharmacy_id', $user->id)
                  ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
                  ->orWhere('receiver_name', 'like', '%' . ($user->organization_name ?? '') . '%');
            });

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%")
                  ->orWhereHas('sender', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'delivered') {
                $query->where('status', 'delivered');
            } elseif ($status === 'accepted') {
                $query->where(function ($q) {
                    $q->where('receiving_status', 'accepted')->orWhere('status', 'accepted');
                });
            } else {
                $query->where(function ($q) use ($status) {
                    $q->where('receiving_status', $status)->orWhere('status', $status);
                });
            }
        }

        $incomingShipments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $shipments = $incomingShipments;

        $allShipments = Shipment::where(function ($q) use ($user) {
            $q->where('receiver_id', $user->id)
              ->orWhere('pharmacy_id', $user->id)
              ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
              ->orWhere('receiver_name', 'like', '%' . ($user->organization_name ?? '') . '%');
        })->get();

        $totalIncoming = $allShipments->count();
        $readyToInspect = $allShipments->where('status', 'delivered')->whereNotIn('receiving_status', ['accepted'])->count();
        $receivedCount = $allShipments->whereIn('receiving_status', ['accepted'])->count();
        $issuesReported = $allShipments->whereIn('receiving_status', ['issue_reported'])->count();

        $metrics = [
            'total_shipments' => $totalIncoming,
            'pending_dock' => $readyToInspect,
            'verified_qty' => $allShipments->where('receiving_status', 'verified_quantity')->count(),
            'accepted_stocked' => $receivedCount,
            'issues_reported' => $issuesReported,
        ];

        return view('pharmacy.receiving.index', compact(
            'incomingShipments',
            'shipments',
            'metrics',
            'totalIncoming',
            'readyToInspect',
            'receivedCount',
            'issuesReported'
        ));
    }

    /**
     * 60. Receiving: Shipment Manifest Details
     */
    public function show($id)
    {
        $user = Auth::user();

        $shipment = Shipment::with(['sender.distributorProfile', 'distributor.distributorProfile', 'batch.product', 'receivedByUser'])
            ->where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)
                  ->orWhere('pharmacy_id', $user->id)
                  ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
                  ->orWhere('receiver_name', 'like', '%' . ($user->organization_name ?? '') . '%');
            })
            ->findOrFail($id);

        return view('pharmacy.receiving.show', compact('shipment'));
    }

    /**
     * 61. Receiving: Check physical quantity against shipment manifest
     */
    public function checkQuantity(Request $request, $id)
    {
        $user = Auth::user();

        $shipment = Shipment::where(function ($q) use ($user) {
            $q->where('receiver_id', $user->id)
              ->orWhere('pharmacy_id', $user->id)
              ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
              ->orWhere('receiver_name', 'like', '%' . ($user->organization_name ?? '') . '%');
        })->findOrFail($id);

        $validated = $request->validate([
            'received_quantity' => ['required', 'integer', 'min:0'],
        ]);

        $shipment->update([
            'received_quantity' => $validated['received_quantity'],
            'receiving_status' => 'verified_quantity',
        ]);

        $discrepancy = $validated['received_quantity'] - $shipment->quantity;
        $message = "Shipment {$shipment->tracking_number} physical check verified: " . number_format($validated['received_quantity']) . ' units checked.';

        if ($discrepancy !== 0) {
            $diffText = $discrepancy > 0 ? "+{$discrepancy} over manifest" : "{$discrepancy} short of manifest";
            $message .= " Notice: Quantity discrepancy detected ({$diffText}).";
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Inbound Shipment Quantity Verified',
            'category' => 'shipment',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'manifest_quantity' => $shipment->quantity,
                'received_quantity' => $validated['received_quantity'],
                'discrepancy' => $discrepancy,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', $message)->with('success_message', $message);
    }

    /**
     * 62. Receiving: Accept shipment and stock medicines into Pharmacy Inventory
     */
    public function acceptShipment(Request $request, $id)
    {
        $user = Auth::user();

        $shipment = Shipment::with(['batch.product', 'sender', 'distributor'])->where(function ($q) use ($user) {
            $q->where('receiver_id', $user->id)
              ->orWhere('pharmacy_id', $user->id)
              ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
              ->orWhere('receiver_name', 'like', '%' . ($user->organization_name ?? '') . '%');
        })->findOrFail($id);

        $quantityToStock = $request->input('received_quantity') ?? $shipment->received_quantity ?? $shipment->quantity;
        if ($quantityToStock <= 0) {
            return back()->with('error', 'Cannot accept shipment: Quantity to stock must be greater than zero.');
        }

        $shelfLocation = $request->input('storage_location') ?: $request->input('shelf_location', 'Dispensary Shelf A-1');
        $unitPrice = $request->filled('unit_price') ? (float) $request->unit_price : 20.00;
        $reorderLevel = $request->filled('reorder_level') ? (int) $request->reorder_level : 20;

        $batch = $shipment->batch;
        $product = $batch?->product;
        $batchNumber = $shipment->batch_number ?? $batch?->batch_number ?? ('BATCH-' . strtoupper(substr(md5(uniqid()), 0, 6)));
        $distributorId = $shipment->distributor_id ?? $shipment->sender_id;

        // Auto-create or increment PharmacyInventory
        $inventory = PharmacyInventory::where('user_id', $user->id)
            ->where('batch_number', $batchNumber)
            ->first();

        if ($inventory) {
            $inventory->increment('current_stock', $quantityToStock);
            $inventory->update([
                'status' => 'active',
                'storage_location' => $shelfLocation,
                'shelf_location' => $shelfLocation,
                'unit_price' => $unitPrice,
            ]);
        } else {
            $inventory = PharmacyInventory::create([
                'user_id' => $user->id,
                'distributor_id' => $distributorId,
                'product_id' => $product?->id,
                'product_batch_id' => $batch?->id,
                'item_name' => $product?->product_name ?? ($shipment->product_name ?: 'Pharmaceutical Formulation'),
                'generic_name' => $product?->generic_name ?? 'Amoxicillin',
                'category' => $product?->category ?? 'Antibiotics',
                'dosage_form' => $product?->dosage_form ?? 'Tablet',
                'strength' => $product?->strength ?? '500mg',
                'batch_number' => $batchNumber,
                'current_stock' => $quantityToStock,
                'reorder_level' => $reorderLevel,
                'storage_location' => $shelfLocation,
                'shelf_location' => $shelfLocation,
                'expiry_date' => $batch?->expiry_date ?? now()->addYears(2),
                'unit_price' => $unitPrice,
                'cost_price' => round($unitPrice * 0.75, 2),
                'unit_of_measurement' => $product?->unit_of_measurement ?? 'Boxes',
                'status' => 'active',
                'supplier_name' => $shipment->sender?->organization_name ?? $shipment->distributor?->name ?? 'Authorized Distributor',
            ]);
        }

        $shipment->update([
            'receiving_status' => 'accepted',
            'status' => 'accepted',
            'delivered_at' => now(),
            'received_at' => now(),
            'received_by' => $user->id,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Inbound Shipment Accepted & Stocked',
            'category' => 'inventory',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'item_name' => $inventory->item_name,
                'quantity_stocked' => $quantityToStock,
                'new_total_stock' => $inventory->current_stock,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $msg = "Shipment {$shipment->tracking_number} accepted! {$quantityToStock} units stocked into pharmacy inventory ({$inventory->item_name}).";
        return redirect()->route('pharmacy.inventory.index')->with('success', $msg)->with('success_message', $msg);
    }

    /**
     * 60. Receiving: Report shipment discrepancy or damaged goods
     */
    public function reportIssue(Request $request, $id)
    {
        $user = Auth::user();

        $shipment = Shipment::where(function ($q) use ($user) {
            $q->where('receiver_id', $user->id)
              ->orWhere('pharmacy_id', $user->id)
              ->orWhere('receiver_name', 'like', '%' . ($user->name ?? '') . '%')
              ->orWhere('receiver_name', 'like', '%' . ($user->organization_name ?? '') . '%');
        })->findOrFail($id);

        $issueType = $request->input('issue_type') ?: $request->input('issue_category', 'damaged');
        $issueDesc = $request->input('issue_description', 'Discrepancy reported by pharmacy receiving staff.');

        $shipment->update([
            'receiving_status' => 'issue_reported',
            'status' => 'issue_reported',
            'issue_type' => $issueType,
            'issue_description' => $issueDesc,
        ]);

        $ticketNo = 'INC-RX-' . strtoupper(substr(md5(uniqid()), 0, 6));

        Complaint::create([
            'complaint_ticket' => $ticketNo,
            'user_id' => $user->id,
            'reporter_name' => $user->name,
            'reporter_email' => $user->email,
            'reporter_type' => 'pharmacy',
            'product_id' => $shipment->product_id,
            'batch_number' => $shipment->batch_number,
            'title' => "Shipment Issue: {$shipment->tracking_number} ({$issueType})",
            'description' => "Pharmacy Consignment Incident [{$ticketNo}]: " . $issueDesc,
            'severity' => in_array($issueType, ['damaged', 'tampered', 'temperature_excursion']) ? 'high' : 'medium',
            'status' => 'pending',
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Shipment Discrepancy Reported',
            'category' => 'shipment',
            'details' => [
                'tracking_number' => $shipment->tracking_number,
                'issue_type' => $issueType,
                'ticket_number' => $ticketNo,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $msg = "Discrepancy reported for shipment {$shipment->tracking_number}. Quality Incident Ticket {$ticketNo} logged.";
        return redirect()->route('pharmacy.receiving.index')->with('warning', $msg)->with('warning_message', $msg);
    }
}
