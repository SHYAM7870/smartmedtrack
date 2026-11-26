<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\PharmacyInventory;
use App\Models\Recall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PharmacyRecallController extends Controller
{
    /**
     * Display recalled medicines, affected batch alerts, and blocked inventory.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. All active / published recalls from manufacturers or regulators
        $recallQuery = Recall::with(['product', 'batch', 'manufacturer'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $recallQuery->where(function ($q) use ($search) {
                $q->where('recall_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($pq) use ($search) {
                      $pq->where('product_name', 'like', "%{$search}%")
                         ->orWhere('generic_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('class')) {
            $recallQuery->where('recall_class', $request->input('class'));
        }

        $allRecalls = $recallQuery->paginate(10, ['*'], 'recalls_page')->withQueryString();

        // 2. Pharmacy's own blocked or recalled inventory
        $blockedInventory = PharmacyInventory::where('user_id', $user->id)
            ->whereIn('status', ['recalled', 'quarantined'])
            ->with(['product', 'batch'])
            ->latest()
            ->get();

        // 3. Check for any current pharmacy inventory that matches an active recall batch but hasn't been blocked yet!
        $recalledBatchNumbers = Recall::whereIn('status', ['active', 'in_progress', 'published'])
            ->whereNotNull('product_batch_id')
            ->with('batch')
            ->get()
            ->pluck('batch.batch_number')
            ->filter()
            ->unique()
            ->toArray();

        $atRiskInventory = PharmacyInventory::where('user_id', $user->id)
            ->whereIn('batch_number', $recalledBatchNumbers)
            ->whereNotIn('status', ['recalled', 'quarantined'])
            ->get();

        // Stats
        $activeRecallsCount = Recall::whereIn('status', ['active', 'in_progress', 'published'])->count();
        $totalBlockedUnits = $blockedInventory->sum('current_stock');
        $atRiskCount = $atRiskInventory->count();

        return view('pharmacy.recalls.index', compact(
            'allRecalls',
            'blockedInventory',
            'atRiskInventory',
            'activeRecallsCount',
            'totalBlockedUnits',
            'atRiskCount'
        ));
    }

    /**
     * Block/quarantine an inventory item from dispensing due to safety recall.
     */
    public function blockStock(Request $request, $id)
    {
        $user = Auth::user();

        $inventory = PharmacyInventory::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $request->validate([
            'reason' => 'nullable|string|max:255',
            'action' => 'required|in:recalled,quarantined',
        ]);

        $action = $request->input('action', 'recalled');
        $oldStatus = $inventory->status;
        $inventory->status = $action;
        $inventory->save();

        return redirect()->back()->with('success', "Batch #{$inventory->batch_number} ({$inventory->item_name}) has been marked as {$action} and immediately BLOCKED from POS dispensing.");
    }

    /**
     * Release quarantine if authorized or verified safe.
     */
    public function unblockStock(Request $request, $id)
    {
        $user = Auth::user();

        $inventory = PharmacyInventory::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($inventory->current_stock <= 0) {
            $inventory->status = 'out_of_stock';
        } elseif ($inventory->is_expired) {
            $inventory->status = 'expired';
        } elseif ($inventory->is_low_stock) {
            $inventory->status = 'low_stock';
        } else {
            $inventory->status = 'active';
        }

        $inventory->save();

        return redirect()->back()->with('success', "Stock for {$inventory->item_name} (Batch #{$inventory->batch_number}) has been unblocked and restored to {$inventory->status}.");
    }
}
