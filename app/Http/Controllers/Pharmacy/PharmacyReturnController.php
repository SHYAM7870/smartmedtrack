<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\PharmacyInventory;
use App\Models\PharmacyReturn;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PharmacyReturnController extends Controller
{
    /**
     * Display a listing of medicine returns and form to initiate return.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PharmacyReturn::where('user_id', $user->id)
            ->with(['distributor', 'inventory']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('return_number', 'like', "%{$search}%")
                  ->orWhere('item_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('reason')) {
            $query->where('return_reason', $request->input('reason'));
        }

        $returns = $query->latest()->paginate(15)->withQueryString();

        // Statistics
        $totalReturnsCount = PharmacyReturn::where('user_id', $user->id)->count();
        $pendingReturnsCount = PharmacyReturn::where('user_id', $user->id)->where('status', 'pending')->count();
        $completedReturnsCount = PharmacyReturn::where('user_id', $user->id)->whereIn('status', ['approved', 'completed'])->count();
        $totalRefundAmount = PharmacyReturn::where('user_id', $user->id)->where('status', 'completed')->sum('refund_amount');

        // Inventories available for return
        $availableInventory = PharmacyInventory::where('user_id', $user->id)
            ->where('current_stock', '>', 0)
            ->orderBy('item_name')
            ->get();

        // Distributors list for selection
        $distributors = User::where(function ($q) {
            $q->where('role', 'distributor')
              ->orWhere('role', 'distributor_pharmacy');
        })->where('id', '!=', $user->id)->get();

        return view('pharmacy.returns.index', compact(
            'returns',
            'totalReturnsCount',
            'pendingReturnsCount',
            'completedReturnsCount',
            'totalRefundAmount',
            'availableInventory',
            'distributors'
        ));
    }

    /**
     * Store a newly created return in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'pharmacy_inventory_id' => 'required|exists:pharmacy_inventories,id',
            'quantity_returned' => 'required|integer|min:1',
            'return_reason' => 'required|string|in:damaged,near_expiry,expired,recalled,overstock,wrong_item,other',
            'distributor_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $inventory = PharmacyInventory::where('id', $request->input('pharmacy_inventory_id'))
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($request->input('quantity_returned') > $inventory->current_stock) {
            return back()->with('error', "Quantity to return exceeds current stock ({$inventory->current_stock} available).")->withInput();
        }

        $distributorId = $request->input('distributor_id') ?: $inventory->distributor_id;

        DB::beginTransaction();
        try {
            // Deduct stock from pharmacy inventory
            $inventory->current_stock -= $request->input('quantity_returned');
            if ($inventory->current_stock <= 0) {
                $inventory->current_stock = 0;
                $inventory->status = 'out_of_stock';
            }
            $inventory->save();

            // Calculate estimated refund value
            $refundEstimate = $inventory->unit_price ? ($inventory->unit_price * $request->input('quantity_returned')) : null;

            // Generate unique return number
            $returnNumber = 'RET-PHARM-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $pharmacyReturn = PharmacyReturn::create([
                'return_number' => $returnNumber,
                'user_id' => $user->id,
                'distributor_id' => $distributorId,
                'pharmacy_inventory_id' => $inventory->id,
                'item_name' => $inventory->item_name,
                'batch_number' => $inventory->batch_number,
                'quantity_returned' => $request->input('quantity_returned'),
                'return_reason' => $request->input('return_reason'),
                'status' => 'pending',
                'refund_amount' => $refundEstimate,
                'notes' => $request->input('notes'),
            ]);

            DB::commit();

            return redirect()->route('pharmacy.returns.index')
                ->with('success', "Return request {$returnNumber} initiated successfully. {$request->input('quantity_returned')} units removed from inventory.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit return request: ' . $e->getMessage())->withInput();
        }
    }
}
