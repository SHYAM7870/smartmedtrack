<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductBatch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BatchController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ProductBatch::with(['product', 'productionRecord'])
            ->where('user_id', $user->id);

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'expired') {
                $query->where(function ($q) {
                    $q->where('status', 'expired')
                      ->orWhereDate('expiry_date', '<', now());
                });
            } elseif ($request->status === 'near_expiry') {
                $query->whereDate('expiry_date', '>=', now())
                      ->whereDate('expiry_date', '<=', now()->addDays(90));
            } else {
                $query->where('status', $request->status);
            }
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('batch_number', 'like', "%{$search}%")
                  ->orWhere('gtin', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($pq) use ($search) {
                      $pq->where('product_name', 'like', "%{$search}%")
                         ->orWhere('generic_name', 'like', "%{$search}%");
                  });
            });
        }

        $batches = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $allBatches = ProductBatch::where('user_id', $user->id);
        $stats = [
            'total'       => (clone $allBatches)->count(),
            'active'      => (clone $allBatches)->where('status', 'active')->whereDate('expiry_date', '>=', now())->count(),
            'near_expiry' => (clone $allBatches)->whereDate('expiry_date', '>=', now())->whereDate('expiry_date', '<=', now()->addDays(90))->count(),
            'expired'     => (clone $allBatches)->where(function($q) {
                $q->where('status', 'expired')->orWhereDate('expiry_date', '<', now());
            })->count(),
            'quarantine'  => (clone $allBatches)->where('status', 'quarantined')->count(),
            'recalled'    => (clone $allBatches)->where('status', 'recalled')->count(),
        ];

        $products = Product::where('user_id', $user->id)->orderBy('product_name')->get();

        return view('manufacturer.batches.index', compact('batches', 'stats', 'products'));
    }

    public function create()
    {
        $user = Auth::user();
        $products = Product::where('user_id', $user->id)->where('status', 'active')->orderBy('product_name')->get();

        $year = date('Y');
        $suggestedBatchNumber = 'BAT-' . $year . '-' . strtoupper(Str::random(5));
        $suggestedGtin = '010' . rand(1000000000, 9999999999) . rand(100, 999);

        return view('manufacturer.batches.create', compact('products', 'suggestedBatchNumber', 'suggestedGtin'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'product_id'          => ['required', 'exists:products,id'],
            'batch_number'        => ['required', 'string', 'max:100', 'unique:product_batches,batch_number'],
            'gtin'                => ['nullable', 'string', 'max:50'],
            'manufacturing_date'  => ['required', 'date'],
            'expiry_date'         => ['required', 'date', 'after:manufacturing_date'],
            'quantity'            => ['required', 'integer', 'min:1'],
            'unit_of_measurement'=> ['required', 'string', 'max:50'],
            'status'              => ['required', 'in:active,quarantined'],
        ]);

        $product = Product::where('user_id', $user->id)->findOrFail($validated['product_id']);

        $batch = ProductBatch::create([
            'user_id'             => $user->id,
            'product_id'          => $product->id,
            'batch_number'        => $validated['batch_number'],
            'gtin'                => $validated['gtin'] ?? ('010' . rand(1000000000, 9999999999) . rand(100, 999)),
            'manufacturing_date'  => $validated['manufacturing_date'],
            'expiry_date'         => $validated['expiry_date'],
            'quantity'            => $validated['quantity'],
            'unit_of_measurement' => $validated['unit_of_measurement'],
            'status'              => $validated['status'],
            'qr_code_secret'      => Str::random(32),
        ]);

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "Registered Finished Medicine Batch #{$batch->batch_number} ({$product->product_name}, Expiry: {$batch->expiry_date->format('d M, Y')})",
            'category'    => 'batch',
            'entity_type' => 'ProductBatch',
            'entity_id'   => $batch->id,
            'details'     => json_encode(['batch' => $batch->batch_number, 'quantity' => $batch->quantity, 'expiry' => $batch->expiry_date->toDateString()]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return redirect()->route('manufacturer.batches.show', $batch->id)
            ->with('success_message', "Batch {$batch->batch_number} registered successfully in the National Traceability Ledger!");
    }

    public function show($id)
    {
        $user = Auth::user();
        $batch = ProductBatch::with(['product', 'productionRecord.items.rawMaterial', 'shipments', 'verificationLogs'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('manufacturer.batches.show', compact('batch'));
    }

    public function setExpiry(Request $request, $id)
    {
        $user = Auth::user();
        $batch = ProductBatch::with('productionRecord')->where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'expiry_date'   => ['required', 'date', 'after:' . $batch->manufacturing_date->format('Y-m-d')],
            'expiry_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $oldExpiry = $batch->expiry_date->format('d M, Y');
        $newExpiry = Carbon::parse($request->expiry_date);

        $batch->update([
            'expiry_date' => $newExpiry,
        ]);

        // Sync with production record if linked
        if ($batch->productionRecord) {
            $batch->productionRecord->update([
                'expiry_date' => $newExpiry,
            ]);
        }

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "Updated Expiry Date for Batch #{$batch->batch_number} from {$oldExpiry} to {$newExpiry->format('d M, Y')}" . ($request->expiry_reason ? " (Reason: {$request->expiry_reason})" : ""),
            'category'    => 'batch',
            'entity_type' => 'ProductBatch',
            'entity_id'   => $batch->id,
            'details'     => json_encode(['old_expiry' => $oldExpiry, 'new_expiry' => $newExpiry->toDateString(), 'reason' => $request->expiry_reason]),
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Batch {$batch->batch_number} expiry date updated to {$newExpiry->format('d M, Y')} successfully.");
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        $batch = ProductBatch::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:active,quarantined'],
        ]);

        $oldStatus = $batch->status;
        $batch->update(['status' => $request->status]);

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "Changed status of Batch #{$batch->batch_number} from {$oldStatus} to {$request->status}",
            'category'    => 'batch',
            'entity_type' => 'ProductBatch',
            'entity_id'   => $batch->id,
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Batch status updated to " . ucfirst($request->status) . ".");
    }
}
