<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PharmacyInventory;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyInventoryController extends Controller
{
    /**
     * 65. Inventory: View dispensary medicine stock catalog and shelf levels
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PharmacyInventory::with(['product', 'batch', 'distributor'])
            ->where('user_id', $user->id);

        // Search by drug name, generic name, or batch
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('generic_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhere('shelf_location', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $inventories = $query->orderBy('item_name', 'asc')->paginate(12)->withQueryString();

        $allInventories = PharmacyInventory::where('user_id', $user->id)->get();
        $totalStockUnits = $allInventories->sum('current_stock');
        $lowStockCount = $allInventories->filter->is_low_stock->count();
        $outOfStockCount = $allInventories->filter->is_out_of_stock->count();
        $nearExpiryCount = $allInventories->filter->is_near_expiry->count();
        $totalValuation = $allInventories->sum(function ($item) {
            return $item->current_stock * $item->unit_price;
        });

        $metrics = [
            'total_items' => $allInventories->count(),
            'total_stock_units' => $totalStockUnits,
            'low_stock_alerts' => $lowStockCount,
            'out_of_stock' => $outOfStockCount,
            'near_expiry_count' => $nearExpiryCount,
            'total_valuation' => $totalValuation,
        ];

        // Categories list for filter dropdown
        $categories = [
            'Antibiotics',
            'Analgesics & Pain',
            'Cardiovascular',
            'Respiratory',
            'Antidiabetic',
            'Gastrointestinal',
            'Dermatology',
            'Vitamins & Supplements',
            'General Medicine'
        ];

        $distributors = User::where(function ($q) {
            $q->where('role', 'distributor')->orWhere('role', 'distributor_pharmacy');
        })->where('id', '!=', $user->id)->get();

        return view('pharmacy.inventory.index', compact(
            'inventories',
            'metrics',
            'categories',
            'totalStockUnits',
            'lowStockCount',
            'outOfStockCount',
            'nearExpiryCount',
            'distributors'
        ));
    }

    /**
     * Store new stock inventory item directly at the pharmacy
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'dosage_form' => ['nullable', 'string', 'max:100'],
            'strength' => ['nullable', 'string', 'max:50'],
            'batch_number' => ['required', 'string', 'max:100'],
            'current_stock' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
            'storage_location' => ['nullable', 'string', 'max:100'],
            'shelf_location' => ['nullable', 'string', 'max:100'],
            'expiry_date' => ['nullable', 'date'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'unit_of_measurement' => ['nullable', 'string', 'max:50'],
            'distributor_id' => ['nullable', 'exists:users,id'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'barcode_gtin' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $reorderLevel = $validated['reorder_level'] ?? 20;
        $shelfLocation = $validated['storage_location'] ?? $validated['shelf_location'] ?? 'Dispensary Shelf A-01';
        $dosageForm = $validated['dosage_form'] ?? 'Tablet';
        $category = $validated['category'] ?? 'General Medicine';
        $uom = $validated['unit_of_measurement'] ?? 'Boxes';

        $status = 'active';
        if ($validated['current_stock'] <= 0) {
            $status = 'out_of_stock';
        } elseif ($validated['current_stock'] <= $reorderLevel) {
            $status = 'low_stock';
        }

        if (!empty($validated['expiry_date']) && Carbon::parse($validated['expiry_date'])->isPast()) {
            $status = 'expired';
        }

        $inventory = PharmacyInventory::create([
            'user_id' => $user->id,
            'distributor_id' => $validated['distributor_id'] ?? null,
            'item_name' => $validated['item_name'],
            'generic_name' => $validated['generic_name'] ?? $validated['item_name'],
            'category' => $category,
            'dosage_form' => $dosageForm,
            'strength' => $validated['strength'] ?? 'Standard',
            'batch_number' => $validated['batch_number'],
            'current_stock' => $validated['current_stock'],
            'reorder_level' => $reorderLevel,
            'storage_location' => $shelfLocation,
            'shelf_location' => $shelfLocation,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'unit_price' => $validated['unit_price'],
            'cost_price' => $validated['cost_price'] ?? round($validated['unit_price'] * 0.75, 2),
            'unit_of_measurement' => $uom,
            'supplier_name' => $validated['supplier_name'] ?? 'Authorized Vendor',
            'barcode_gtin' => $validated['barcode_gtin'] ?? null,
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Inventory Item Added',
            'category' => 'inventory',
            'details' => [
                'item_name' => $inventory->item_name,
                'batch_number' => $inventory->batch_number,
                'current_stock' => $inventory->current_stock,
                'unit_price' => $inventory->unit_price,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $msg = "Medicine item '{$inventory->item_name}' registered with " . number_format($inventory->current_stock) . ' units.';
        return redirect()->route('pharmacy.inventory.index')->with('success', $msg)->with('success_message', $msg);
    }

    /**
     * Detailed view of medicine inventory SKU and dispensing history
     */
    public function show($id)
    {
        $user = Auth::user();

        $inventory = PharmacyInventory::with(['product', 'batch', 'distributor', 'saleItems.sale'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $recentSales = $inventory->saleItems()->with('sale')->latest()->take(10)->get();

        return view('pharmacy.inventory.show', compact('inventory', 'recentSales'));
    }

    /**
     * 67. Inventory: Track batch & expiry / update stock levels
     */
    public function updateStock(Request $request, $id)
    {
        $user = Auth::user();

        $inventory = PharmacyInventory::where('user_id', $user->id)->findOrFail($id);

        if ($request->has('current_stock')) {
            $qtyAfter = (int) $request->input('current_stock');
            $reorderLevel = (int) $request->input('reorder_level', $inventory->reorder_level);
            $unitPrice = $request->filled('unit_price') ? (float) $request->input('unit_price') : $inventory->unit_price;
            $location = $request->input('storage_location') ?: $request->input('shelf_location', $inventory->storage_location);
            $reqStatus = $request->input('status', $inventory->status);

            $status = $reqStatus;
            if ($qtyAfter <= 0) {
                $status = 'out_of_stock';
            } elseif ($qtyAfter <= $reorderLevel && in_array($status, ['active', 'in_stock'])) {
                $status = 'low_stock';
            }

            if ($inventory->expiry_date && Carbon::parse($inventory->expiry_date)->isPast()) {
                $status = 'expired';
            }

            $inventory->update([
                'current_stock' => $qtyAfter,
                'reorder_level' => $reorderLevel,
                'storage_location' => $location,
                'shelf_location' => $location,
                'unit_price' => $unitPrice,
                'status' => $status,
            ]);

            $msg = "Stock updated for '{$inventory->item_name}'. New Stock: " . number_format($qtyAfter) . ' units.';
            return back()->with('success', $msg)->with('success_message', $msg);
        }

        $validated = $request->validate([
            'adjustment_type' => ['required', 'in:set_quantity,add_stock,damaged_loss,expired_writeoff'],
            'adjustment_quantity' => ['required', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
            'shelf_location' => ['nullable', 'string', 'max:100'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $qtyBefore = $inventory->current_stock;
        $change = (int) $validated['adjustment_quantity'];
        $qtyAfter = match ($validated['adjustment_type']) {
            'set_quantity' => $change,
            'add_stock' => $qtyBefore + $change,
            'damaged_loss', 'expired_writeoff' => max(0, $qtyBefore - $change),
        };

        $status = 'active';
        if ($qtyAfter <= 0) {
            $status = 'out_of_stock';
        } elseif ($qtyAfter <= ($validated['reorder_level'] ?? $inventory->reorder_level)) {
            $status = 'low_stock';
        }

        if ($inventory->expiry_date && Carbon::parse($inventory->expiry_date)->isPast()) {
            $status = 'expired';
        }

        $inventory->update([
            'current_stock' => $qtyAfter,
            'reorder_level' => $validated['reorder_level'] ?? $inventory->reorder_level,
            'shelf_location' => $validated['shelf_location'] ?? $inventory->shelf_location,
            'storage_location' => $validated['shelf_location'] ?? $inventory->storage_location,
            'unit_price' => $validated['unit_price'] ?? $inventory->unit_price,
            'status' => $status,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Stock Level Adjusted',
            'category' => 'inventory',
            'details' => [
                'item_name' => $inventory->item_name,
                'batch_number' => $inventory->batch_number,
                'type' => $validated['adjustment_type'],
                'before' => $qtyBefore,
                'after' => $qtyAfter,
                'reason' => $validated['reason'] ?? 'Manual stock adjustment',
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $msg = "Stock updated for '{$inventory->item_name}'. New Stock: " . number_format($qtyAfter) . ' units.';
        return back()->with('success', $msg)->with('success_message', $msg);
    }
}
