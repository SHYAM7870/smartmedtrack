<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\DistributorReturn;
use App\Models\InventoryAdjustment;
use App\Models\PharmacyOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributorReturnController extends Controller
{
    /**
     * 52. Returns: View return authorizations & intake history
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = DistributorReturn::with(['inventory', 'pharmacyOrder', 'processedByUser'])
            ->where('distributor_id', $user->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('return_number', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%")
                  ->orWhere('item_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('disposition')) {
            $query->where('disposition', $request->disposition);
        }

        $returns = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $allReturns = DistributorReturn::where('distributor_id', $user->id)->get();
        $metrics = [
            'total_returns' => $allReturns->count(),
            'pending_inspection' => $allReturns->where('disposition', 'pending_inspection')->count(),
            'restocked' => $allReturns->where('disposition', 'restocked_inventory')->count(),
            'quarantined_destroyed' => $allReturns->whereIn('disposition', ['quarantined_vault', 'scheduled_destruction'])->count(),
        ];

        $inventories = DistributorInventory::where('user_id', $user->id)->get();
        $orders = PharmacyOrder::where('distributor_id', $user->id)->get();

        return view('distributor.returns.index', compact('returns', 'metrics', 'inventories', 'orders'));
    }

    /**
     * 52. Returns: View single return authorization details
     */
    public function show($id)
    {
        $user = Auth::user();

        $returnItem = DistributorReturn::with(['inventory', 'pharmacyOrder', 'processedByUser'])
            ->where('distributor_id', $user->id)
            ->findOrFail($id);

        return view('distributor.returns.show', compact('returnItem'));
    }

    /**
     * 52. Returns: Handle return intake (Log new return)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'inventory_id' => ['nullable', 'exists:distributor_inventories,id'],
            'pharmacy_order_id' => ['nullable', 'exists:pharmacy_orders,id'],
            'source_type' => ['required', 'in:pharmacy,hospital,clinic,recall_mandate'],
            'client_name' => ['required', 'string', 'max:255'],
            'item_name' => ['required', 'string', 'max:255'],
            'batch_number' => ['required', 'string', 'max:100'],
            'quantity_returned' => ['required', 'integer', 'min:1'],
            'return_reason' => ['required', 'in:expired_stock,damaged_in_transit,customer_returned,regulatory_recall,wrong_item,near_expiry_exchange'],
            'condition' => ['required', 'in:unopened_salable,damaged_outer,broken_seal,quarantined'],
            'disposition' => ['required', 'in:pending_inspection,restocked_inventory,quarantined_vault,scheduled_destruction,returned_to_manufacturer'],
            'refund_amount' => ['nullable', 'numeric', 'min:0'],
            'inspection_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $returnNumber = 'RMA-' . date('Y') . '-' . rand(10000, 99999);

        $returnRecord = DistributorReturn::create([
            'return_number' => $returnNumber,
            'distributor_id' => $user->id,
            'pharmacy_order_id' => $validated['pharmacy_order_id'] ?? null,
            'inventory_id' => $validated['inventory_id'] ?? null,
            'source_type' => $validated['source_type'],
            'client_name' => $validated['client_name'],
            'item_name' => $validated['item_name'],
            'batch_number' => $validated['batch_number'],
            'quantity_returned' => $validated['quantity_returned'],
            'return_reason' => $validated['return_reason'],
            'condition' => $validated['condition'],
            'disposition' => $validated['disposition'],
            'refund_amount' => $validated['refund_amount'] ?? 0.00,
            'inspection_notes' => $validated['inspection_notes'] ?? null,
            'received_at' => now(),
            'processed_by' => $user->id,
        ]);

        // If disposition is restocked_inventory, automatically add back into active inventory
        if ($validated['disposition'] === 'restocked_inventory' && !empty($validated['inventory_id'])) {
            $inventory = DistributorInventory::where('user_id', $user->id)->find($validated['inventory_id']);
            if ($inventory) {
                $qtyBefore = $inventory->current_stock;
                $qtyAfter = $qtyBefore + $validated['quantity_returned'];

                $inventory->update([
                    'current_stock' => $qtyAfter,
                    'status' => $qtyAfter > $inventory->reorder_level ? 'in_stock' : 'low_stock',
                ]);

                InventoryAdjustment::create([
                    'inventory_id' => $inventory->id,
                    'user_id' => $user->id,
                    'adjustment_type' => 'return_restock',
                    'quantity_before' => $qtyBefore,
                    'quantity_change' => $validated['quantity_returned'],
                    'quantity_after' => $qtyAfter,
                    'reason' => "Restocked from Return RMA {$returnNumber}",
                ]);
            }
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Distributor Return RMA Handled',
            'category' => 'inventory',
            'details' => [
                'return_number' => $returnNumber,
                'client_name' => $returnRecord->client_name,
                'quantity_returned' => $returnRecord->quantity_returned,
                'disposition' => $returnRecord->disposition,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Return Authorization {$returnNumber} recorded ({$returnRecord->quantity_returned} units - " . ucwords(str_replace('_', ' ', $returnRecord->disposition)) . ').');
    }

    /**
     * 52. Returns: Update disposition & QA resolution
     */
    public function updateDisposition(Request $request, $id)
    {
        $user = Auth::user();

        $returnRecord = DistributorReturn::where('distributor_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'disposition' => ['required', 'in:restocked_inventory,quarantined_vault,scheduled_destruction,returned_to_manufacturer'],
            'condition' => ['required', 'in:unopened_salable,damaged_outer,broken_seal,quarantined'],
            'inspection_notes' => ['nullable', 'string', 'max:500'],
        ]);

        // If transitioning to restocked_inventory, restock stock
        if ($validated['disposition'] === 'restocked_inventory' && $returnRecord->disposition !== 'restocked_inventory' && $returnRecord->inventory_id) {
            $inventory = DistributorInventory::where('user_id', $user->id)->find($returnRecord->inventory_id);
            if ($inventory) {
                $qtyBefore = $inventory->current_stock;
                $qtyAfter = $qtyBefore + $returnRecord->quantity_returned;

                $inventory->update([
                    'current_stock' => $qtyAfter,
                    'status' => $qtyAfter > $inventory->reorder_level ? 'in_stock' : 'low_stock',
                ]);

                InventoryAdjustment::create([
                    'inventory_id' => $inventory->id,
                    'user_id' => $user->id,
                    'adjustment_type' => 'return_restock',
                    'quantity_before' => $qtyBefore,
                    'quantity_change' => $returnRecord->quantity_returned,
                    'quantity_after' => $qtyAfter,
                    'reason' => "Restocked from Return RMA {$returnRecord->return_number} upon QA inspection",
                ]);
            }
        }

        $returnRecord->update([
            'disposition' => $validated['disposition'],
            'condition' => $validated['condition'],
            'inspection_notes' => $validated['inspection_notes'] ?? $returnRecord->inspection_notes,
            'processed_by' => $user->id,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Return RMA Disposition Updated',
            'category' => 'inventory',
            'details' => [
                'return_number' => $returnRecord->return_number,
                'new_disposition' => $validated['disposition'],
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Return {$returnRecord->return_number} disposition updated to " . ucwords(str_replace('_', ' ', $validated['disposition'])) . '.');
    }
}
