<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\PharmacyInventory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyAlertController extends Controller
{
    /**
     * Display low stock alerts and reorder suggestions.
     */
    public function lowStock(Request $request)
    {
        $user = Auth::user();

        $query = PharmacyInventory::where('user_id', $user->id)
            ->where(function ($q) {
                $q->whereColumn('current_stock', '<=', 'reorder_level')
                  ->orWhere('current_stock', '<=', 10)
                  ->orWhere('status', 'low_stock')
                  ->orWhere('status', 'out_of_stock');
            });

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $lowStockItems = $query->orderBy('current_stock', 'asc')->paginate(15)->withQueryString();

        // Categorized summary
        $allUserInventory = PharmacyInventory::where('user_id', $user->id)->get();
        $outOfStockCount = $allUserInventory->where('current_stock', '<=', 0)->count();
        $criticalLowCount = $allUserInventory->filter(function ($item) {
            return $item->current_stock > 0 && $item->current_stock <= ($item->reorder_level / 2);
        })->count();
        $warningLowCount = $allUserInventory->filter(function ($item) {
            return $item->current_stock > ($item->reorder_level / 2) && $item->current_stock <= $item->reorder_level;
        })->count();

        return view('pharmacy.alerts.low-stock', compact(
            'lowStockItems',
            'outOfStockCount',
            'criticalLowCount',
            'warningLowCount'
        ));
    }

    /**
     * Display expiry alerts bucketed by expiry timeframe.
     */
    public function expiry(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $in30Days = Carbon::today()->addDays(30);
        $in60Days = Carbon::today()->addDays(60);
        $in90Days = Carbon::today()->addDays(90);

        $query = PharmacyInventory::where('user_id', $user->id)
            ->whereNotNull('expiry_date')
            ->where('current_stock', '>', 0);

        $timeframe = $request->input('timeframe', 'all');

        if ($timeframe === 'expired') {
            $query->where('expiry_date', '<', $today);
        } elseif ($timeframe === '30') {
            $query->whereBetween('expiry_date', [$today, $in30Days]);
        } elseif ($timeframe === '60') {
            $query->whereBetween('expiry_date', [$today, $in60Days]);
        } elseif ($timeframe === '90') {
            $query->whereBetween('expiry_date', [$today, $in90Days]);
        } else {
            // All at-risk
            $query->where('expiry_date', '<=', $in90Days);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
            });
        }

        $expiringItems = $query->orderBy('expiry_date', 'asc')->paginate(15)->withQueryString();

        // Categorized counts
        $allActive = PharmacyInventory::where('user_id', $user->id)->where('current_stock', '>', 0)->get();
        $expiredCount = $allActive->filter(fn($i) => $i->expiry_date && Carbon::parse($i->expiry_date)->isPast())->count();
        $within30Count = $allActive->filter(fn($i) => $i->expiry_date && Carbon::parse($i->expiry_date)->between($today, $in30Days))->count();
        $within60Count = $allActive->filter(fn($i) => $i->expiry_date && Carbon::parse($i->expiry_date)->between($today, $in60Days))->count();
        $within90Count = $allActive->filter(fn($i) => $i->expiry_date && Carbon::parse($i->expiry_date)->between($today, $in90Days))->count();

        return view('pharmacy.alerts.expiry', compact(
            'expiringItems',
            'expiredCount',
            'within30Count',
            'within60Count',
            'within90Count',
            'timeframe'
        ));
    }
}
