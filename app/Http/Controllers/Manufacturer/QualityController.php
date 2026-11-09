<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProductBatch;
use App\Models\ProductionRecord;
use App\Models\QualityTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QualityController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = QualityTest::with(['batch.product', 'user'])
            ->where('user_id', $user->id);

        if ($request->filled('test_result')) {
            $query->where('test_result', $request->test_result);
        }

        if ($request->filled('test_type')) {
            $query->where('test_type', $request->test_type);
        }

        if ($request->filled('batch_id')) {
            $query->where('product_batch_id', $request->batch_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('test_code', 'like', "%{$search}%")
                  ->orWhere('testing_laboratory', 'like', "%{$search}%")
                  ->orWhere('analyst_name', 'like', "%{$search}%")
                  ->orWhereHas('batch', function ($bq) use ($search) {
                      $bq->where('batch_number', 'like', "%{$search}%")
                         ->orWhereHas('product', function ($pq) use ($search) {
                             $pq->where('product_name', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $tests = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $allTests = QualityTest::where('user_id', $user->id);
        $userBatches = ProductBatch::where('user_id', $user->id);

        $stats = [
            'total_tests'      => (clone $allTests)->count(),
            'passed_tests'     => (clone $allTests)->where('test_result', 'passed')->count(),
            'failed_tests'     => (clone $allTests)->where('test_result', 'failed')->count(),
            'batches_released' => (clone $userBatches)->whereNotNull('released_at')->count(),
            'batches_on_hold'  => (clone $userBatches)->where('status', 'quarantined')->count(),
            'batches_pending'  => (clone $userBatches)->whereNull('released_at')->where('status', 'active')->count(),
        ];

        $batches = ProductBatch::with('product')->where('user_id', $user->id)->orderBy('created_at', 'desc')->get();

        return view('manufacturer.quality.index', compact('tests', 'stats', 'batches'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $batches = ProductBatch::with('product')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $selectedBatch = null;
        if ($request->filled('batch_id')) {
            $selectedBatch = ProductBatch::with('product')
                ->where('user_id', $user->id)
                ->find($request->batch_id);
        }

        $year = date('Y');
        $count = QualityTest::where('user_id', $user->id)->whereYear('created_at', $year)->count() + 1;
        $suggestedCode = 'QC-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('manufacturer.quality.create', compact('batches', 'selectedBatch', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'test_code'           => ['required', 'string', 'max:50', 'unique:quality_tests,test_code'],
            'product_batch_id'    => ['required', 'exists:product_batches,id'],
            'test_type'           => ['required', 'string', 'max:100'],
            'sample_size'         => ['nullable', 'string', 'max:100'],
            'tested_at'           => ['required', 'date'],
            'testing_laboratory'  => ['nullable', 'string', 'max:255'],
            'analyst_name'        => ['required', 'string', 'max:255'],
            'reviewer_name'       => ['nullable', 'string', 'max:255'],
            'test_result'         => ['required', 'in:passed,failed,inconclusive,pending_review'],
            'coa_file'            => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'remarks'             => ['nullable', 'string'],
            'parameters'          => ['nullable', 'array'],
            'parameters.*.name'   => ['required_with:parameters', 'string'],
            'parameters.*.spec'   => ['nullable', 'string'],
            'parameters.*.val'    => ['nullable', 'string'],
            'parameters.*.status' => ['nullable', 'in:pass,fail,info'],
        ]);

        $batch = ProductBatch::where('user_id', $user->id)->findOrFail($validated['product_batch_id']);

        $coaPath = null;
        if ($request->hasFile('coa_file')) {
            $coaPath = $request->file('coa_file')->store('quality_certificates', 'public');
        }

        DB::beginTransaction();
        try {
            $qualityTest = QualityTest::create([
                'user_id'            => $user->id,
                'product_batch_id'   => $batch->id,
                'test_code'          => $validated['test_code'],
                'test_type'          => $validated['test_type'],
                'sample_size'        => $validated['sample_size'] ?? null,
                'tested_at'          => $validated['tested_at'],
                'testing_laboratory' => $validated['testing_laboratory'] ?? 'In-House Quality Control Lab',
                'analyst_name'       => $validated['analyst_name'],
                'reviewer_name'      => $validated['reviewer_name'] ?? null,
                'parameters'         => $validated['parameters'] ?? null,
                'test_result'        => $validated['test_result'],
                'coa_file'           => $coaPath,
                'remarks'            => $validated['remarks'] ?? null,
            ]);

            // If test failed, place batch on hold automatically
            if ($validated['test_result'] === 'failed') {
                $batch->update([
                    'status'      => 'quarantined',
                    'held_at'     => now(),
                    'hold_reason' => "Automatic hold placed due to failed QC test #{$qualityTest->test_code} ({$qualityTest->test_type})",
                ]);
            }

            AuditLog::create([
                'user_id'     => $user->id,
                'action'      => "Recorded Quality Test #{$qualityTest->test_code} ({$qualityTest->test_type}) for Batch #{$batch->batch_number} - Result: " . strtoupper($qualityTest->test_result),
                'category'    => 'quality',
                'entity_type' => 'QualityTest',
                'entity_id'   => $qualityTest->id,
                'details'     => json_encode(['batch' => $batch->batch_number, 'test' => $qualityTest->test_type, 'result' => $qualityTest->test_result]),
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();

            return redirect()->route('manufacturer.quality.show', $qualityTest->id)
                ->with('success_message', "Quality Test {$qualityTest->test_code} recorded successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error_message', 'Failed to record quality test: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $test = QualityTest::with(['batch.product', 'batch.productionRecord', 'user'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('manufacturer.quality.show', compact('test'));
    }

    public function releaseBatch(Request $request, $id)
    {
        $user = Auth::user();
        $batch = ProductBatch::with(['product', 'productionRecord'])->where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'release_notes' => ['nullable', 'string', 'max:500'],
            'qa_officer'    => ['required', 'string', 'max:255'],
        ]);

        $batch->update([
            'status'        => 'active',
            'released_at'   => now(),
            'released_by'   => $user->id,
            'release_notes' => $request->release_notes ?? ("Authorized for commercial release by " . $request->qa_officer),
            'held_at'       => null,
            'hold_reason'   => null,
        ]);

        // Sync linked production record if present
        if ($batch->productionRecord) {
            $batch->productionRecord->update([
                'quality_status' => 'passed',
                'supervisor_name'=> $request->qa_officer,
            ]);
        }

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "QUALITY RELEASE APPROVED: Batch #{$batch->batch_number} ({$batch->product->product_name}) released to National Distribution by {$request->qa_officer}",
            'category'    => 'quality',
            'entity_type' => 'ProductBatch',
            'entity_id'   => $batch->id,
            'details'     => json_encode(['batch' => $batch->batch_number, 'released_by' => $request->qa_officer, 'notes' => $request->release_notes]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Batch {$batch->batch_number} has been officially Released for National Distribution!");
    }

    public function holdBatch(Request $request, $id)
    {
        $user = Auth::user();
        $batch = ProductBatch::with(['product', 'productionRecord'])->where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'hold_reason' => ['required', 'string', 'min:5', 'max:500'],
            'qa_officer'  => ['required', 'string', 'max:255'],
        ]);

        $batch->update([
            'status'      => 'quarantined',
            'held_at'     => now(),
            'hold_reason' => $request->hold_reason . " (Placed on Hold by {$request->qa_officer})",
        ]);

        if ($batch->productionRecord) {
            $batch->productionRecord->update([
                'quality_status' => 'quarantine',
                'quality_notes'  => 'Quality Hold: ' . $request->hold_reason,
            ]);
        }

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "QUALITY HOLD ISSUED: Batch #{$batch->batch_number} ({$batch->product->product_name}) quarantined by {$request->qa_officer}. Reason: {$request->hold_reason}",
            'category'    => 'quality',
            'entity_type' => 'ProductBatch',
            'entity_id'   => $batch->id,
            'details'     => json_encode(['batch' => $batch->batch_number, 'officer' => $request->qa_officer, 'reason' => $request->hold_reason]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('error_message', "Quality Hold placed on Batch {$batch->batch_number}. Distribution & shipments are blocked.");
    }

    public function liftHold(Request $request, $id)
    {
        $user = Auth::user();
        $batch = ProductBatch::with(['product', 'productionRecord'])->where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'clearance_notes' => ['required', 'string', 'min:5'],
            'qa_officer'      => ['required', 'string', 'max:255'],
        ]);

        $batch->update([
            'status'        => 'active',
            'held_at'       => null,
            'hold_reason'   => null,
            'release_notes' => "Hold lifted after re-inspection: " . $request->clearance_notes . " (Cleared by {$request->qa_officer})",
        ]);

        if ($batch->productionRecord) {
            $batch->productionRecord->update([
                'quality_status' => 'passed',
            ]);
        }

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "QUALITY HOLD LIFTED: Batch #{$batch->batch_number} cleared by {$request->qa_officer}. Clearance: {$request->clearance_notes}",
            'category'    => 'quality',
            'entity_type' => 'ProductBatch',
            'entity_id'   => $batch->id,
            'details'     => json_encode(['batch' => $batch->batch_number, 'cleared_by' => $request->qa_officer, 'notes' => $request->clearance_notes]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Quality Hold lifted for Batch {$batch->batch_number}. Returned to active circulation.");
    }
}
