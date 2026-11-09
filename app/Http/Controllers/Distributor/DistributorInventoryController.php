<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\InventoryAdjustment;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributorInventoryController extends Controller
{
    /**
     * 46. Inventory: View stock catalog and warehouse levels
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = DistributorInventory::with(['product.manufacturer.manufacturerProfile', 'batch', 'manufacturer.manufacturerProfile', 'adjustments'])
            ->where('user_id', $user->id);

        // Search by drug name, generic name, or batch
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('generic_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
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

        $allInventories = DistributorInventory::where('user_id', $user->id)->get();
        $totalStockUnits = $allInventories->sum('current_stock');
        $lowStockCount = $allInventories->where('current_stock', '<=', 'reorder_level')->where('current_stock', '>', 0)->count();
        $outOfStockCount = $allInventories->where('current_stock', '<=', 0)->count();
        $nearExpiryCount = $allInventories->filter(function ($item) {
            return $item->expiry_date && $item->expiry_date->isFuture() && $item->expiry_date->diffInDays(now()) <= 90;
        })->count();

        $metrics = [
            'total_items' => $allInventories->count(),
            'total_stock_units' => $totalStockUnits,
            'low_stock_alerts' => $lowStockCount,
            'out_of_stock' => $outOfStockCount,
            'near_expiry_count' => $nearExpiryCount,
        ];

        // Available products and batches for addition modal
        $products = Product::where('status', 'active')->orderBy('product_name')->get();
        $batches = ProductBatch::where('status', 'active')->orderBy('batch_number')->get();

        // Registered Manufacturers for existing source option
        $manufacturers = User::where(function ($q) {
            $q->where('role', 'manufacturer')->orWhereHas('manufacturerProfile');
        })->where('role', '!=', 'admin')->with('manufacturerProfile')->orderBy('name')->get();

        return view('distributor.inventory.index', compact('inventories', 'metrics', 'products', 'batches', 'manufacturers'));
    }

    /**
     * Store new stock inventory item
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'dosage_form' => ['required', 'string', 'max:100'],
            'strength' => ['nullable', 'string', 'max:50'],
            'batch_number' => ['required', 'string', 'max:100'],
            'current_stock' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'storage_location' => ['required', 'string', 'max:100'],
            'expiry_date' => ['nullable', 'date'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'unit_of_measurement' => ['required', 'string', 'max:50'],
            'product_id' => ['nullable', 'exists:products,id'],
            'product_batch_id' => ['nullable', 'exists:product_batches,id'],
            'notes' => ['nullable', 'string', 'max:500'],
            // Manufacturer source options
            'manufacturer_source_type' => ['nullable', 'in:existing,other'],
            'manufacturer_id' => ['nullable', 'required_if:manufacturer_source_type,existing', 'exists:users,id'],
            'custom_manufacturer_name' => ['nullable', 'required_if:manufacturer_source_type,other', 'string', 'max:255'],
            'custom_manufacturer_details' => ['nullable', 'string', 'max:1000'],
            'invoice_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $sourceType = $validated['manufacturer_source_type'] ?? 'existing';
        $validated['manufacturer_source_type'] = $sourceType;

        // Process file upload if invoice is attached
        if ($request->hasFile('invoice_file')) {
            $path = $request->file('invoice_file')->store('distributor/invoices', 'public');
            $validated['invoice_file'] = $path;
        }

        if ($sourceType === 'existing') {
            $validated['custom_manufacturer_name'] = null;
            $validated['custom_manufacturer_details'] = null;
        } else {
            $validated['manufacturer_id'] = null;
        }

        $status = 'in_stock';
        if ($validated['current_stock'] <= 0) {
            $status = 'out_of_stock';
        } elseif ($validated['current_stock'] <= $validated['reorder_level']) {
            $status = 'low_stock';
        }

        $inventory = DistributorInventory::create(array_merge($validated, [
            'user_id' => $user->id,
            'status' => $status,
        ]));

        if ($validated['current_stock'] > 0) {
            InventoryAdjustment::create([
                'inventory_id' => $inventory->id,
                'user_id' => $user->id,
                'adjustment_type' => 'initial_intake',
                'quantity_before' => 0,
                'quantity_change' => $validated['current_stock'],
                'quantity_after' => $validated['current_stock'],
                'reason' => 'Initial stock inventory creation',
            ]);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Distributor Stock Item Registered',
            'category' => 'inventory',
            'details' => [
                'item_name' => $inventory->item_name,
                'batch_number' => $inventory->batch_number,
                'current_stock' => $inventory->current_stock,
                'manufacturer_source' => $inventory->manufacturer_source_type,
                'manufacturer_name' => $inventory->source_display_name,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Stock item '{$inventory->item_name}' registered with " . number_format($inventory->current_stock) . ' units.');
    }

    /**
     * 47. Inventory: Update stock quantity / adjustments & specs
     */
    public function updateStock(Request $request, $id)
    {
        $user = Auth::user();

        $inventory = DistributorInventory::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'adjustment_type' => ['required', 'in:add_stock,deduct_stock,manual_set,reorder_level_update,location_update'],
            'adjustment_quantity' => ['nullable', 'integer', 'min:0'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
            'storage_location' => ['nullable', 'string', 'max:100'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $qtyBefore = $inventory->current_stock;
        $qtyAfter = $qtyBefore;
        $change = 0;

        if ($validated['adjustment_type'] === 'add_stock') {
            $change = (int) ($validated['adjustment_quantity'] ?? 0);
            $qtyAfter = $qtyBefore + $change;
        } elseif ($validated['adjustment_type'] === 'deduct_stock') {
            $change = -1 * (int) ($validated['adjustment_quantity'] ?? 0);
            $qtyAfter = max(0, $qtyBefore + $change);
        } elseif ($validated['adjustment_type'] === 'manual_set') {
            $newQty = (int) ($validated['adjustment_quantity'] ?? 0);
            $change = $newQty - $qtyBefore;
            $qtyAfter = $newQty;
        }

        $reorderLevel = $validated['reorder_level'] ?? $inventory->reorder_level;
        $storageLocation = $validated['storage_location'] ?? $inventory->storage_location;
        $unitPrice = $validated['unit_price'] ?? $inventory->unit_price;

        $status = 'in_stock';
        if ($qtyAfter <= 0) {
            $status = 'out_of_stock';
        } elseif ($qtyAfter <= $reorderLevel) {
            $status = 'low_stock';
        }

        $inventory->update([
            'current_stock' => $qtyAfter,
            'reorder_level' => $reorderLevel,
            'storage_location' => $storageLocation,
            'unit_price' => $unitPrice,
            'status' => $status,
        ]);

        // Record adjustment ledger record
        InventoryAdjustment::create([
            'inventory_id' => $inventory->id,
            'user_id' => $user->id,
            'adjustment_type' => $validated['adjustment_type'],
            'quantity_before' => $qtyBefore,
            'quantity_change' => $change,
            'quantity_after' => $qtyAfter,
            'reason' => $validated['reason'],
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Distributor Stock Quantity Updated',
            'category' => 'inventory',
            'details' => [
                'item_name' => $inventory->item_name,
                'batch_number' => $inventory->batch_number,
                'adjustment_type' => $validated['adjustment_type'],
                'quantity_before' => $qtyBefore,
                'quantity_after' => $qtyAfter,
                'reason' => $validated['reason'],
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Stock updated for '{$inventory->item_name}'. New Stock: " . number_format($qtyAfter) . ' units.');
    }
}
