<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductionPlan;
use App\Models\ProductionRecord;
use App\Models\ProductionRecordItem;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductionRecordController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ProductionRecord::with(['product', 'plan', 'items.rawMaterial', 'productBatch'])
            ->where('user_id', $user->id);

        // Filter by quality status
        if ($request->filled('quality_status')) {
            $query->where('quality_status', $request->quality_status);
        }

        // Filter by record status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('record_code', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($pq) use ($search) {
                      $pq->where('product_name', 'like', "%{$search}%")
                         ->orWhere('generic_name', 'like', "%{$search}%");
                  });
            });
        }

        $records = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $allRecords = ProductionRecord::where('user_id', $user->id);
        $stats = [
            'total_records'   => (clone $allRecords)->count(),
            'total_produced'  => (clone $allRecords)->sum('quantity_produced'),
            'total_rejected'  => (clone $allRecords)->sum('quantity_rejected'),
            'passed_qc'       => (clone $allRecords)->where('quality_status', 'passed')->count(),
            'pending_qc'      => (clone $allRecords)->where('quality_status', 'pending_qa')->count(),
            'quarantine'      => (clone $allRecords)->whereIn('quality_status', ['quarantine', 'failed'])->count(),
        ];

        $products = Product::where('user_id', $user->id)->orderBy('product_name')->get();

        return view('manufacturer.production-records.index', compact('records', 'stats', 'products'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $products = Product::where('user_id', $user->id)->where('status', 'active')->orderBy('product_name')->get();
        $rawMaterials = RawMaterial::where('user_id', $user->id)
            ->whereIn('status', ['available', 'in_use'])
            ->where('quantity_available', '>', 0)
            ->orderBy('material_name')
            ->get();

        $prefilledPlan = null;
        if ($request->filled('plan_id')) {
            $prefilledPlan = ProductionPlan::with(['product', 'items.rawMaterial'])
                ->where('user_id', $user->id)
                ->find($request->plan_id);
        }

        $plans = ProductionPlan::where('user_id', $user->id)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Suggested code & batch
        $year = date('Y');
        $count = ProductionRecord::where('user_id', $user->id)->whereYear('created_at', $year)->count() + 1;
        $suggestedRecordCode = 'PR-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        $suggestedBatchNumber = $prefilledPlan && $prefilledPlan->target_batch_number
            ? $prefilledPlan->target_batch_number
            : 'BAT-' . $year . '-' . strtoupper(Str::random(5));

        return view('manufacturer.production-records.create', compact(
            'products',
            'rawMaterials',
            'plans',
            'prefilledPlan',
            'suggestedRecordCode',
            'suggestedBatchNumber'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'record_code'        => ['required', 'string', 'max:50', 'unique:production_records,record_code'],
            'production_plan_id' => ['nullable', 'exists:production_plans,id'],
            'product_id'         => ['required', 'exists:products,id'],
            'batch_number'       => ['required', 'string', 'max:100'],
            'manufacturing_date' => ['required', 'date'],
            'expiry_date'        => ['required', 'date', 'after:manufacturing_date'],
            'quantity_produced'  => ['required', 'numeric', 'min:0.01'],
            'quantity_rejected'  => ['nullable', 'numeric', 'min:0'],
            'unit_of_measurement'=> ['required', 'string', 'max:50'],
            'production_line'    => ['nullable', 'string', 'max:255'],
            'operator_name'      => ['nullable', 'string', 'max:255'],
            'supervisor_name'    => ['nullable', 'string', 'max:255'],
            'started_at'         => ['nullable', 'date'],
            'completed_at'       => ['nullable', 'date'],
            'quality_status'     => ['required', 'in:passed,pending_qa,failed,quarantine'],
            'quality_notes'      => ['nullable', 'string'],
            'remarks'            => ['nullable', 'string'],
            'raw_materials'      => ['nullable', 'array'],
            'raw_materials.*.id' => ['required_with:raw_materials', 'exists:raw_materials,id'],
            'raw_materials.*.qty'=> ['required_with:raw_materials', 'numeric', 'min:0.001'],
            'raw_materials.*.lot'=> ['nullable', 'string', 'max:100'],
            'raw_materials.*.unit'=> ['nullable', 'string', 'max:30'],
        ]);

        $product = Product::where('user_id', $user->id)->findOrFail($validated['product_id']);

        // Stock check on raw materials
        if (!empty($validated['raw_materials'])) {
            foreach ($validated['raw_materials'] as $item) {
                if (!empty($item['id']) && !empty($item['qty'])) {
                    $mat = RawMaterial::where('user_id', $user->id)->find($item['id']);
                    if (!$mat) {
                        return back()->withInput()->with('error_message', 'Selected raw material lot not found or does not belong to you.');
                    }
                    if ($item['qty'] > $mat->quantity_available) {
                        return back()->withInput()->with('error_message', "Insufficient inventory for material {$mat->material_name} (Lot #{$mat->lot_number}). Available: {$mat->quantity_available} {$mat->unit}, Requested: {$item['qty']} {$item['unit']}.");
                    }
                }
            }
        }

        DB::beginTransaction();
        try {
            // 1. Create or Find ProductBatch in National Ledger
            $batchStatus = match ($validated['quality_status']) {
                'passed'     => 'active',
                'quarantine' => 'quarantined',
                'failed'     => 'recalled',
                default      => 'active',
            };

            $productBatch = ProductBatch::firstOrCreate(
                [
                    'batch_number' => $validated['batch_number'],
                    'user_id'      => $user->id,
                ],
                [
                    'product_id'          => $product->id,
                    'gtin'                => '010' . rand(1000000000, 9999999999) . rand(100, 999),
                    'manufacturing_date'  => $validated['manufacturing_date'],
                    'expiry_date'         => $validated['expiry_date'],
                    'quantity'            => (int)$validated['quantity_produced'],
                    'unit_of_measurement' => $validated['unit_of_measurement'],
                    'status'              => $batchStatus,
                    'qr_code_secret'      => Str::random(32),
                ]
            );

            // 2. Create Production Record
            $record = ProductionRecord::create([
                'user_id'             => $user->id,
                'production_plan_id'  => $validated['production_plan_id'] ?? null,
                'product_id'          => $product->id,
                'product_batch_id'    => $productBatch->id,
                'record_code'         => $validated['record_code'],
                'batch_number'        => $validated['batch_number'],
                'manufacturing_date'  => $validated['manufacturing_date'],
                'expiry_date'         => $validated['expiry_date'],
                'quantity_produced'   => $validated['quantity_produced'],
                'quantity_rejected'   => $validated['quantity_rejected'] ?? 0,
                'unit_of_measurement' => $validated['unit_of_measurement'],
                'production_line'     => $validated['production_line'] ?? null,
                'operator_name'       => $validated['operator_name'] ?? null,
                'supervisor_name'     => $validated['supervisor_name'] ?? null,
                'started_at'          => $validated['started_at'] ?? null,
                'completed_at'        => $validated['completed_at'] ?? null,
                'quality_status'      => $validated['quality_status'],
                'quality_notes'       => $validated['quality_notes'] ?? null,
                'status'              => 'completed',
                'remarks'             => $validated['remarks'] ?? null,
            ]);

            // 3. Deduct consumed raw materials inventory & create record items
            if (!empty($validated['raw_materials'])) {
                foreach ($validated['raw_materials'] as $item) {
                    if (!empty($item['id']) && !empty($item['qty'])) {
                        $mat = RawMaterial::where('user_id', $user->id)->lockForUpdate()->find($item['id']);
                        if ($mat) {
                            $consumeQty = (float)$item['qty'];
                            $newAvail = max(0, $mat->quantity_available - $consumeQty);
                            $newConsumed = $mat->quantity_consumed + $consumeQty;
                            $newStatus = ($newAvail <= 0) ? 'depleted' : 'in_use';

                            $mat->update([
                                'quantity_available' => $newAvail,
                                'quantity_consumed'  => $newConsumed,
                                'status'             => $newStatus,
                            ]);

                            ProductionRecordItem::create([
                                'production_record_id' => $record->id,
                                'raw_material_id'      => $mat->id,
                                'lot_number'           => $mat->lot_number ?? ($item['lot'] ?? null),
                                'quantity_consumed'    => $consumeQty,
                                'unit'                 => $item['unit'] ?? $mat->unit,
                            ]);
                        }
                    }
                }
            }

            // 4. Update linked Production Plan status if applicable
            if (!empty($validated['production_plan_id'])) {
                $plan = ProductionPlan::where('user_id', $user->id)->find($validated['production_plan_id']);
                if ($plan) {
                    $totalProduced = $plan->records()->sum('quantity_produced') + $record->quantity_produced;
                    if ($totalProduced >= $plan->planned_quantity) {
                        $plan->update(['status' => 'completed']);
                    } else {
                        $plan->update(['status' => 'in_progress']);
                    }
                }
            }

            // 5. System Audit Log
            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "Completed Production Record #{$record->record_code} - Batch #{$record->batch_number} ({$record->quantity_produced} {$record->unit_of_measurement})",
                'category'    => 'production',
                'entity_type' => 'ProductionRecord',
                'entity_id'   => $record->id,
                'details'     => json_encode([
                    'product' => $product->product_name,
                    'batch'   => $record->batch_number,
                    'output'  => $record->quantity_produced,
                    'qc'      => $record->quality_status,
                ]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.production-records.show', $record->id)
                ->with('success_message', "Production Record {$record->record_code} registered and batch #{$record->batch_number} added to National Ledger!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to save production record: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $record = ProductionRecord::with(['product', 'plan', 'items.rawMaterial', 'productBatch.shipments'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('manufacturer.production-records.show', compact('record'));
    }

    public function updateQuality(Request $request, $id)
    {
        $user = Auth::user();
        $record = ProductionRecord::with('productBatch')->where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'quality_status' => ['required', 'in:passed,pending_qa,failed,quarantine'],
            'quality_notes'  => ['nullable', 'string'],
        ]);

        $oldStatus = $record->quality_status;
        $record->update([
            'quality_status' => $request->quality_status,
            'quality_notes'  => $request->quality_notes,
        ]);

        // Sync with productBatch
        if ($record->productBatch) {
            $batchStatus = match ($request->quality_status) {
                'passed'     => 'active',
                'quarantine' => 'quarantined',
                'failed'     => 'recalled',
                default      => 'active',
            };
            $record->productBatch->update(['status' => $batchStatus]);
        }

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "QA Status updated for Batch #{$record->batch_number} ({$record->record_code}) from {$oldStatus} to {$request->quality_status}",
            'category'    => 'quality',
            'entity_type' => 'ProductionRecord',
            'entity_id'   => $record->id,
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', 'Quality inspection status updated successfully.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $record = ProductionRecord::where('user_id', $user->id)->findOrFail($id);

        $code = $record->record_code;
        $record->delete();

        return redirect()->route('manufacturer.production-records.index')
            ->with('success_message', "Production Record {$code} deleted.");
    }
}
