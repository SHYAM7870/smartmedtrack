<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\RawMaterial;
use App\Models\StockReservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $activeTab = $request->get('tab', 'overview');

        // Raw Materials Query
        $rawQuery = RawMaterial::where('user_id', $user->id);
        if ($request->filled('raw_search')) {
            $s = $request->raw_search;
            $rawQuery->where(function ($q) use ($s) {
                $q->where('material_name', 'like', "%{$s}%")
                  ->orWhere('lot_number', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%")
                  ->orWhere('supplier_name', 'like', "%{$s}%");
            });
        }
        if ($request->filled('raw_status')) {
            $rawQuery->where('status', $request->raw_status);
        }
        $rawMaterials = $rawQuery->orderBy('material_name')->get();

        // Finished Batches Query
        $batchQuery = ProductBatch::with('product')->where('user_id', $user->id);
        if ($request->filled('batch_search')) {
            $s = $request->batch_search;
            $batchQuery->where(function ($q) use ($s) {
                $q->where('batch_number', 'like', "%{$s}%")
                  ->orWhere('gtin', 'like', "%{$s}%")
                  ->orWhereHas('product', fn($pq) => $pq->where('product_name', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('batch_status')) {
            $batchQuery->where('status', $request->batch_status);
        }
        $finishedBatches = $batchQuery->orderBy('created_at', 'desc')->get();

        // Stock Reservations Query
        $resQuery = StockReservation::with(['rawMaterial', 'productBatch.product'])->where('user_id', $user->id);
        if ($request->filled('res_status')) {
            $resQuery->where('status', $request->res_status);
        } else {
            $resQuery->where('status', 'active');
        }
        $reservations = $resQuery->orderBy('created_at', 'desc')->get();

        // KPI Summary Stats
        $stats = [
            'total_raw_lots'      => RawMaterial::where('user_id', $user->id)->count(),
            'raw_available_qty'   => RawMaterial::where('user_id', $user->id)->sum('quantity_available'),
            'raw_reserved_qty'    => RawMaterial::where('user_id', $user->id)->sum('quantity_reserved'),
            'total_batches'       => ProductBatch::where('user_id', $user->id)->count(),
            'finished_total_qty'  => ProductBatch::where('user_id', $user->id)->sum('quantity'),
            'finished_reserved_qty'=> ProductBatch::where('user_id', $user->id)->sum('quantity_reserved'),
            'active_reservations' => StockReservation::where('user_id', $user->id)->where('status', 'active')->count(),
            'near_expiry_raw'     => RawMaterial::where('user_id', $user->id)
                                        ->whereDate('expiry_date', '>=', now())
                                        ->whereDate('expiry_date', '<=', now()->addDays(90))
                                        ->count(),
            'near_expiry_batches' => ProductBatch::where('user_id', $user->id)
                                        ->whereDate('expiry_date', '>=', now())
                                        ->whereDate('expiry_date', '<=', now()->addDays(90))
                                        ->count(),
            'quarantined_items'   => RawMaterial::where('user_id', $user->id)->where('quality_status', 'quarantined')->count()
                                    + ProductBatch::where('user_id', $user->id)->where('status', 'quarantined')->count(),
        ];

        return view('manufacturer.inventory.index', compact(
            'rawMaterials',
            'finishedBatches',
            'reservations',
            'stats',
            'activeTab'
        ));
    }

    public function reserve(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'inventory_type'    => ['required', 'in:raw_material,finished_batch'],
            'raw_material_id'   => ['required_if:inventory_type,raw_material', 'nullable', 'exists:raw_materials,id'],
            'product_batch_id'  => ['required_if:inventory_type,finished_batch', 'nullable', 'exists:product_batches,id'],
            'reserved_quantity' => ['required', 'numeric', 'min:0.001'],
            'purpose'           => ['required', 'string', 'max:100'],
            'reserved_for'      => ['required', 'string', 'max:255'],
            'reference_id'      => ['nullable', 'string', 'max:100'],
            'reserved_until'    => ['nullable', 'date', 'after_or_equal:today'],
            'reserved_by'       => ['required', 'string', 'max:255'],
            'notes'             => ['nullable', 'string'],
        ]);

        $year = date('Y');
        $count = StockReservation::where('user_id', $user->id)->whereYear('created_at', $year)->count() + 1;
        $resCode = 'RES-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();
        try {
            $unit = 'units';
            $itemName = '';

            if ($validated['inventory_type'] === 'raw_material') {
                $rawMat = RawMaterial::where('user_id', $user->id)->lockForUpdate()->findOrFail($validated['raw_material_id']);
                $freeStock = $rawMat->free_quantity;

                if ($validated['reserved_quantity'] > $freeStock) {
                    return back()->withInput()->with('error_message', "Insufficient unreserved inventory for {$rawMat->material_name} (Lot #{$rawMat->lot_number}). Free Available: {$freeStock} {$rawMat->unit}, Requested Reservation: {$validated['reserved_quantity']} {$rawMat->unit}.");
                }

                $rawMat->increment('quantity_reserved', $validated['reserved_quantity']);
                $unit = $rawMat->unit;
                $itemName = $rawMat->material_name . " (Lot #{$rawMat->lot_number})";
            } else {
                $batch = ProductBatch::where('user_id', $user->id)->lockForUpdate()->findOrFail($validated['product_batch_id']);
                $freeStock = $batch->free_quantity;

                if ($validated['reserved_quantity'] > $freeStock) {
                    return back()->withInput()->with('error_message', "Insufficient unreserved batch stock for Batch #{$batch->batch_number}. Free Available: {$freeStock} {$batch->unit_of_measurement}, Requested: {$validated['reserved_quantity']}.");
                }

                $batch->increment('quantity_reserved', (int)$validated['reserved_quantity']);
                $unit = $batch->unit_of_measurement;
                $itemName = ($batch->product->product_name ?? 'Medicine') . " (Batch #{$batch->batch_number})";
            }

            $reservation = StockReservation::create([
                'user_id'           => $user->id,
                'reservation_code'  => $resCode,
                'inventory_type'    => $validated['inventory_type'],
                'raw_material_id'   => $validated['raw_material_id'] ?? null,
                'product_batch_id'  => $validated['product_batch_id'] ?? null,
                'reserved_quantity' => $validated['reserved_quantity'],
                'unit'              => $unit,
                'purpose'           => $validated['purpose'],
                'reference_id'      => $validated['reference_id'] ?? null,
                'reserved_for'      => $validated['reserved_for'],
                'status'            => 'active',
                'reserved_until'    => $validated['reserved_until'] ?? null,
                'reserved_by'       => $validated['reserved_by'],
                'notes'             => $validated['notes'] ?? null,
            ]);

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "STOCK RESERVED: #{$reservation->reservation_code} — {$reservation->reserved_quantity} {$unit} of {$itemName} for '{$reservation->reserved_for}' by {$reservation->reserved_by}",
                'category'    => 'inventory',
                'entity_type' => 'StockReservation',
                'entity_id'   => $reservation->id,
                'details'     => json_encode(['code' => $resCode, 'item' => $itemName, 'qty' => $reservation->reserved_quantity, 'purpose' => $reservation->purpose]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.inventory.index', ['tab' => 'reservations'])
                ->with('success_message', "Stock Reservation #{$resCode} created successfully! {$validated['reserved_quantity']} {$unit} allocated for {$validated['reserved_for']}.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to create stock reservation: ' . $e->getMessage());
        }
    }

    public function releaseReservation(Request $request, $id)
    {
        $user = Auth::user();
        $reservation = StockReservation::where('user_id', $user->id)->where('status', 'active')->findOrFail($id);

        DB::beginTransaction();
        try {
            if ($reservation->inventory_type === 'raw_material' && $reservation->rawMaterial) {
                $raw = $reservation->rawMaterial;
                $newReserved = max(0, $raw->quantity_reserved - $reservation->reserved_quantity);
                $raw->update(['quantity_reserved' => $newReserved]);
            } elseif ($reservation->inventory_type === 'finished_batch' && $reservation->productBatch) {
                $batch = $reservation->productBatch;
                $newReserved = max(0, $batch->quantity_reserved - (int)$reservation->reserved_quantity);
                $batch->update(['quantity_reserved' => $newReserved]);
            }

            $reservation->update(['status' => 'released']);

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "STOCK RESERVATION RELEASED: #{$reservation->reservation_code} — {$reservation->reserved_quantity} {$reservation->unit} returned to free available pool",
                'category'    => 'inventory',
                'entity_type' => 'StockReservation',
                'entity_id'   => $reservation->id,
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return back()->with('success_message', "Stock Reservation #{$reservation->reservation_code} released. Stock is now available for other operations.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_message', 'Failed to release reservation: ' . $e->getMessage());
        }
    }
}
