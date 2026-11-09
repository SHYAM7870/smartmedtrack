<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\Recall;
use App\Models\RecallReturn;
use App\Models\ProductBatch;
use App\Models\Product;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class RecallController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Recall::with(['product', 'batch', 'returns'])
            ->where('user_id', $user->id);

        // Filter by Recall Class
        if ($request->filled('recall_class')) {
            $query->where('recall_class', $request->recall_class);
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('recall_number', 'like', "%{$s}%")
                    ->orWhere('title', 'like', "%{$s}%")
                    ->orWhereHas('product', fn($pq) => $pq->where('product_name', 'like', "%{$s}%"))
                    ->orWhereHas('batch', fn($bq) => $bq->where('batch_number', 'like', "%{$s}%"));
            });
        }

        $recalls = $query->latest('initiated_at')->paginate(15)->withQueryString();

        $allRecalls = Recall::where('user_id', $user->id);
        $stats = [
            'total'               => (clone $allRecalls)->count(),
            'active_recalls'      => (clone $allRecalls)->whereIn('status', ['initiated', 'in_progress', 'quarantine_review'])->count(),
            'class_1'             => (clone $allRecalls)->where('recall_class', 'class_1')->count(),
            'total_affected_units'=> (clone $allRecalls)->sum('affected_quantity'),
            'total_returned_units'=> (clone $allRecalls)->sum('returned_quantity'),
            'completed'           => (clone $allRecalls)->where('status', 'completed')->count(),
        ];

        $products = Product::where('user_id', $user->id)->orderBy('product_name')->get();

        return view('manufacturer.recalls.index', compact('recalls', 'stats', 'products'));
    }

    public function create()
    {
        $user = Auth::user();

        // Get batches (active, quarantined, or recalled)
        $batches = ProductBatch::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $defaultRecallNumber = 'RCL-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        return view('manufacturer.recalls.create', compact('batches', 'defaultRecallNumber'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'recall_number'          => ['required', 'string', 'max:50', 'unique:recalls,recall_number'],
            'product_batch_id'       => ['required', 'exists:product_batches,id'],
            'title'                  => ['required', 'string', 'max:255'],
            'recall_class'           => ['required', 'in:class_1,class_2,class_3'],
            'recall_reason_category' => ['required', 'string', 'max:100'],
            'reason_description'     => ['required', 'string', 'min:10'],
            'action_required'        => ['nullable', 'string'],
            'quarantine_batch'       => ['nullable', 'boolean'],
        ]);

        $batch = ProductBatch::where('user_id', $user->id)->findOrFail($validated['product_batch_id']);

        DB::beginTransaction();
        try {
            $recall = Recall::create([
                'recall_number'          => strtoupper($validated['recall_number']),
                'user_id'                => $user->id,
                'product_id'             => $batch->product_id,
                'product_batch_id'       => $batch->id,
                'title'                  => $validated['title'],
                'recall_class'           => $validated['recall_class'],
                'recall_reason_category' => $validated['recall_reason_category'],
                'reason_description'     => $validated['reason_description'],
                'action_required'        => $validated['action_required'] ?? 'Halt sales immediately, quarantine inventory at facility, and prepare for return logistics.',
                'affected_quantity'      => $batch->quantity,
                'returned_quantity'      => 0,
                'quarantined_quantity'   => $batch->quantity,
                'destroyed_quantity'     => 0,
                'status'                 => 'initiated',
                'initiated_at'           => now(),
            ]);

            // Update batch status to recalled if requested
            if ($request->has('quarantine_batch') || true) {
                $batch->update([
                    'status'        => 'recalled',
                    'recall_reason' => $validated['title'] . ' - ' . $validated['reason_description'],
                    'recalled_at'   => now(),
                ]);
            }

            $prodName = $batch->product ? $batch->product->product_name : 'Medicine';
            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "INITIATED RECALL: {$recall->recall_number} for Batch #{$batch->batch_number} ({$prodName}). Severity: " . strtoupper(str_replace('_', ' ', $recall->recall_class)),
                'category'    => 'batch',
                'entity_type' => 'Recall',
                'entity_id'   => $recall->id,
                'details'     => json_encode([
                    'recall'   => $recall->recall_number,
                    'batch'    => $batch->batch_number,
                    'class'    => $recall->recall_class,
                    'reason'   => $recall->recall_reason_category
                ]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.recalls.show', $recall->id)
                ->with('success_message', "Emergency recall {$recall->recall_number} initiated! Batch #{$batch->batch_number} has been flagged across the national network.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to initiate recall: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $recall = Recall::with(['product', 'batch', 'returns.returnedByUser'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $distributors = User::whereIn('role', ['distributor', 'distributor_pharmacy'])
            ->where('status', 'approved')
            ->get();

        $suggestedReturnRef = 'RET-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        return view('manufacturer.recalls.show', compact('recall', 'distributors', 'suggestedReturnRef'));
    }

    public function recordReturn(Request $request, $id)
    {
        $user = Auth::user();
        $recall = Recall::with('batch')->where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'return_reference'    => ['required', 'string', 'max:50', 'unique:recall_returns,return_reference'],
            'return_source_type'  => ['required', 'in:distributor,pharmacy,hospital,customer,direct'],
            'returned_by_user_id' => ['nullable', 'exists:users,id'],
            'source_name'         => ['required', 'string', 'max:255'],
            'source_location'     => ['nullable', 'string', 'max:255'],
            'quantity_returned'   => ['required', 'integer', 'min:1'],
            'disposition_status'  => ['required', 'in:received,in_quarantine,destroyed,salvaged'],
            'lot_condition'       => ['required', 'in:sealed,opened,damaged,expired'],
            'inspection_notes'    => ['nullable', 'string'],
            'received_at'         => ['required', 'date'],
            'received_by_officer' => ['required', 'string', 'max:150'],
        ]);

        DB::beginTransaction();
        try {
            $returnItem = RecallReturn::create([
                'recall_id'           => $recall->id,
                'user_id'             => $user->id,
                'return_reference'    => strtoupper($validated['return_reference']),
                'return_source_type'  => $validated['return_source_type'],
                'returned_by_user_id' => $validated['returned_by_user_id'] ?? null,
                'source_name'         => $validated['source_name'],
                'source_location'     => $validated['source_location'] ?? null,
                'quantity_returned'   => $validated['quantity_returned'],
                'disposition_status'  => $validated['disposition_status'],
                'lot_condition'       => $validated['lot_condition'],
                'inspection_notes'    => $validated['inspection_notes'] ?? null,
                'received_at'         => Carbon::parse($validated['received_at']),
                'received_by_officer' => $validated['received_by_officer'],
            ]);

            // Update cumulative counters on the recall
            $newReturned = $recall->returns()->sum('quantity_returned');
            $newDestroyed = $recall->returns()->where('disposition_status', 'destroyed')->sum('quantity_returned');
            $newQuarantined = $recall->returns()->where('disposition_status', 'in_quarantine')->sum('quantity_returned');

            $recallStatus = $recall->status;
            if ($recallStatus === 'initiated') {
                $recallStatus = 'in_progress';
            }

            $recall->update([
                'returned_quantity'    => $newReturned,
                'destroyed_quantity'   => $newDestroyed,
                'quarantined_quantity' => $newQuarantined,
                'status'               => $recallStatus,
            ]);

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "RECORDED RECALL RETURN: Received {$returnItem->quantity_returned} units under Ref #{$returnItem->return_reference} from {$returnItem->source_name} for Recall #{$recall->recall_number}",
                'category'    => 'batch',
                'entity_type' => 'RecallReturn',
                'entity_id'   => $returnItem->id,
                'details'     => json_encode([
                    'recall'    => $recall->recall_number,
                    'reference' => $returnItem->return_reference,
                    'qty'       => $returnItem->quantity_returned,
                    'source'    => $returnItem->source_name,
                    'status'    => $returnItem->disposition_status
                ]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return back()->with('success_message', "Successfully recorded returned stock of {$returnItem->quantity_returned} units under Ref #{$returnItem->return_reference}!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to record return: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        $recall = Recall::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'status'      => ['required', 'in:initiated,in_progress,quarantine_review,completed,closed'],
            'status_note' => ['nullable', 'string', 'max:255'],
        ]);

        $updateData = ['status' => $validated['status']];
        if ($validated['status'] === 'completed' || $validated['status'] === 'closed') {
            $updateData['completed_at'] = now();
        }

        $recall->update($updateData);

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "UPDATED RECALL STATUS: #{$recall->recall_number} status updated to " . strtoupper(str_replace('_', ' ', $validated['status'])),
            'category'    => 'batch',
            'entity_type' => 'Recall',
            'entity_id'   => $recall->id,
            'details'     => json_encode(['status' => $validated['status'], 'note' => $validated['status_note'] ?? null]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Recall #{$recall->recall_number} status updated to " . strtoupper(str_replace('_', ' ', $validated['status'])));
    }

    public function updateDisposition(Request $request, $returnId)
    {
        $user = Auth::user();
        $returnItem = RecallReturn::where('user_id', $user->id)->findOrFail($returnId);

        $validated = $request->validate([
            'disposition_status' => ['required', 'in:received,in_quarantine,destroyed,salvaged'],
            'inspection_notes'   => ['nullable', 'string'],
        ]);

        $returnItem->update([
            'disposition_status' => $validated['disposition_status'],
            'inspection_notes'   => $validated['inspection_notes'] ?? $returnItem->inspection_notes,
        ]);

        $recall = $returnItem->recall;
        if ($recall) {
            $recall->update([
                'destroyed_quantity'   => $recall->returns()->where('disposition_status', 'destroyed')->sum('quantity_returned'),
                'quarantined_quantity' => $recall->returns()->where('disposition_status', 'in_quarantine')->sum('quantity_returned'),
            ]);
        }

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "UPDATED RETURN DISPOSITION: Ref #{$returnItem->return_reference} disposition set to " . strtoupper(str_replace('_', ' ', $validated['disposition_status'])),
            'category'    => 'batch',
            'entity_type' => 'RecallReturn',
            'entity_id'   => $returnItem->id,
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Return Ref #{$returnItem->return_reference} disposition updated to " . strtoupper(str_replace('_', ' ', $validated['disposition_status'])));
    }
}
