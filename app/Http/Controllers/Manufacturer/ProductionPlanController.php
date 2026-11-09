<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductionPlan;
use App\Models\ProductionPlanItem;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductionPlanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ProductionPlan::with(['product', 'items.rawMaterial', 'records'])
            ->where('user_id', $user->id);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Search by plan code or batch
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('plan_code', 'like', "%{$search}%")
                  ->orWhere('target_batch_number', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($pq) use ($search) {
                      $pq->where('product_name', 'like', "%{$search}%")
                         ->orWhere('generic_name', 'like', "%{$search}%");
                  });
            });
        }

        $plans = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $allPlans = ProductionPlan::where('user_id', $user->id);
        $stats = [
            'total'       => (clone $allPlans)->count(),
            'scheduled'   => (clone $allPlans)->where('status', 'scheduled')->count(),
            'in_progress' => (clone $allPlans)->where('status', 'in_progress')->count(),
            'completed'   => (clone $allPlans)->where('status', 'completed')->count(),
            'draft'       => (clone $allPlans)->where('status', 'draft')->count(),
            'urgent'      => (clone $allPlans)->where('priority', 'urgent')->whereNotIn('status', ['completed', 'cancelled'])->count(),
        ];

        $products = Product::where('user_id', $user->id)->orderBy('product_name')->get();

        return view('manufacturer.production-plans.index', compact('plans', 'stats', 'products'));
    }

    public function create()
    {
        $user = Auth::user();
        $products = Product::where('user_id', $user->id)->where('status', 'active')->orderBy('product_name')->get();
        $rawMaterials = RawMaterial::where('user_id', $user->id)
            ->whereIn('status', ['available', 'in_use'])
            ->where('quantity_available', '>', 0)
            ->orderBy('material_name')
            ->get();

        // Generate auto plan code
        $year = date('Y');
        $count = ProductionPlan::where('user_id', $user->id)->whereYear('created_at', $year)->count() + 1;
        $suggestedCode = 'PP-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('manufacturer.production-plans.create', compact('products', 'rawMaterials', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'plan_code'            => ['required', 'string', 'max:50', 'unique:production_plans,plan_code'],
            'product_id'           => ['required', 'exists:products,id'],
            'target_batch_number'  => ['nullable', 'string', 'max:100'],
            'planned_quantity'     => ['required', 'numeric', 'min:0.01'],
            'unit_of_measurement'  => ['required', 'string', 'max:50'],
            'planned_start_date'   => ['required', 'date'],
            'planned_end_date'     => ['required', 'date', 'after_or_equal:planned_start_date'],
            'priority'             => ['required', 'in:low,medium,high,urgent'],
            'status'               => ['required', 'in:draft,scheduled,in_progress,completed,cancelled'],
            'assigned_line'        => ['nullable', 'string', 'max:255'],
            'supervisor_name'      => ['nullable', 'string', 'max:255'],
            'notes'                => ['nullable', 'string'],
            'raw_materials'        => ['nullable', 'array'],
            'raw_materials.*.id'   => ['required_with:raw_materials', 'exists:raw_materials,id'],
            'raw_materials.*.qty'  => ['required_with:raw_materials', 'numeric', 'min:0.001'],
            'raw_materials.*.unit' => ['required_with:raw_materials', 'string', 'max:30'],
            'raw_materials.*.note' => ['nullable', 'string', 'max:255'],
        ]);

        // Ensure product belongs to user
        $product = Product::where('user_id', $user->id)->findOrFail($validated['product_id']);

        DB::beginTransaction();
        try {
            $plan = ProductionPlan::create([
                'user_id'             => $user->id,
                'plan_code'           => $validated['plan_code'],
                'product_id'          => $product->id,
                'target_batch_number' => $validated['target_batch_number'] ?? null,
                'planned_quantity'    => $validated['planned_quantity'],
                'unit_of_measurement' => $validated['unit_of_measurement'],
                'planned_start_date'  => $validated['planned_start_date'],
                'planned_end_date'    => $validated['planned_end_date'],
                'priority'            => $validated['priority'],
                'status'              => $validated['status'],
                'assigned_line'       => $validated['assigned_line'] ?? null,
                'supervisor_name'     => $validated['supervisor_name'] ?? null,
                'notes'               => $validated['notes'] ?? null,
            ]);

            if (!empty($validated['raw_materials'])) {
                foreach ($validated['raw_materials'] as $item) {
                    if (!empty($item['id']) && !empty($item['qty'])) {
                        ProductionPlanItem::create([
                            'production_plan_id' => $plan->id,
                            'raw_material_id'    => $item['id'],
                            'planned_quantity'   => $item['qty'],
                            'unit'               => $item['unit'] ?? 'kg',
                            'notes'              => $item['note'] ?? null,
                        ]);
                    }
                }
            }

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => 'Created Production Plan #' . $plan->plan_code . ' for ' . $product->product_name,
                'category'    => 'production',
                'entity_type' => 'ProductionPlan',
                'entity_id'   => $plan->id,
                'details'     => json_encode(['planned_quantity' => $plan->planned_quantity, 'status' => $plan->status]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.production-plans.show', $plan->id)
                ->with('success_message', 'Production Plan ' . $plan->plan_code . ' created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to create Production Plan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $plan = ProductionPlan::with(['product', 'items.rawMaterial', 'records.items.rawMaterial', 'records.productBatch'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('manufacturer.production-plans.show', compact('plan'));
    }

    public function edit($id)
    {
        $user = Auth::user();
        $plan = ProductionPlan::with('items')->where('user_id', $user->id)->findOrFail($id);
        $products = Product::where('user_id', $user->id)->where('status', 'active')->orderBy('product_name')->get();
        $rawMaterials = RawMaterial::where('user_id', $user->id)
            ->whereIn('status', ['available', 'in_use'])
            ->where('quantity_available', '>', 0)
            ->orderBy('material_name')
            ->get();

        return view('manufacturer.production-plans.edit', compact('plan', 'products', 'rawMaterials'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $plan = ProductionPlan::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'plan_code'            => ['required', 'string', 'max:50', 'unique:production_plans,plan_code,' . $plan->id],
            'product_id'           => ['required', 'exists:products,id'],
            'target_batch_number'  => ['nullable', 'string', 'max:100'],
            'planned_quantity'     => ['required', 'numeric', 'min:0.01'],
            'unit_of_measurement'  => ['required', 'string', 'max:50'],
            'planned_start_date'   => ['required', 'date'],
            'planned_end_date'     => ['required', 'date', 'after_or_equal:planned_start_date'],
            'priority'             => ['required', 'in:low,medium,high,urgent'],
            'status'               => ['required', 'in:draft,scheduled,in_progress,completed,cancelled'],
            'assigned_line'        => ['nullable', 'string', 'max:255'],
            'supervisor_name'      => ['nullable', 'string', 'max:255'],
            'notes'                => ['nullable', 'string'],
            'raw_materials'        => ['nullable', 'array'],
            'raw_materials.*.id'   => ['required_with:raw_materials', 'exists:raw_materials,id'],
            'raw_materials.*.qty'  => ['required_with:raw_materials', 'numeric', 'min:0.001'],
            'raw_materials.*.unit' => ['required_with:raw_materials', 'string', 'max:30'],
            'raw_materials.*.note' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::where('user_id', $user->id)->findOrFail($validated['product_id']);

        DB::beginTransaction();
        try {
            $plan->update([
                'plan_code'           => $validated['plan_code'],
                'product_id'          => $product->id,
                'target_batch_number' => $validated['target_batch_number'] ?? null,
                'planned_quantity'    => $validated['planned_quantity'],
                'unit_of_measurement' => $validated['unit_of_measurement'],
                'planned_start_date'  => $validated['planned_start_date'],
                'planned_end_date'    => $validated['planned_end_date'],
                'priority'            => $validated['priority'],
                'status'              => $validated['status'],
                'assigned_line'       => $validated['assigned_line'] ?? null,
                'supervisor_name'     => $validated['supervisor_name'] ?? null,
                'notes'               => $validated['notes'] ?? null,
            ]);

            // Re-sync BOM items
            $plan->items()->delete();
            if (!empty($validated['raw_materials'])) {
                foreach ($validated['raw_materials'] as $item) {
                    if (!empty($item['id']) && !empty($item['qty'])) {
                        ProductionPlanItem::create([
                            'production_plan_id' => $plan->id,
                            'raw_material_id'    => $item['id'],
                            'planned_quantity'   => $item['qty'],
                            'unit'               => $item['unit'] ?? 'kg',
                            'notes'              => $item['note'] ?? null,
                        ]);
                    }
                }
            }

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => 'Updated Production Plan #' . $plan->plan_code,
                'category'    => 'production',
                'entity_type' => 'ProductionPlan',
                'entity_id'   => $plan->id,
                'details'     => json_encode(['status' => $plan->status]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.production-plans.show', $plan->id)
                ->with('success_message', 'Production Plan updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to update plan: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        $plan = ProductionPlan::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:draft,scheduled,in_progress,completed,cancelled'],
        ]);

        $oldStatus = $plan->status;
        $plan->update(['status' => $request->status]);

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "Changed status of Plan #{$plan->plan_code} from {$oldStatus} to {$request->status}",
            'category'    => 'production',
            'entity_type' => 'ProductionPlan',
            'entity_id'   => $plan->id,
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Plan status updated to " . ucfirst(str_replace('_', ' ', $request->status)) . ".");
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $plan = ProductionPlan::where('user_id', $user->id)->findOrFail($id);

        if ($plan->records()->count() > 0) {
            return back()->with('error_message', 'Cannot delete plan because production records are already linked to it.');
        }

        $code = $plan->plan_code;
        $plan->delete();

        return redirect()->route('manufacturer.production-plans.index')
            ->with('success_message', "Production Plan {$code} deleted successfully.");
    }
}
