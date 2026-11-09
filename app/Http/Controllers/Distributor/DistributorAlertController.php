<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\InventoryAdjustment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributorAlertController extends Controller
{
    /**
     * 54. Alerts: Low stock alert
     */
    public function lowStockAlerts(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        $severity = $request->get('severity', 'all'); // all, out_of_stock, critical, reorder_needed
        $category = $request->get('category');

        $query = DistributorInventory::where('user_id', $user->id);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('generic_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        // Apply low stock filter logic
        if ($severity === 'out_of_stock') {
            $query->where('current_stock', '<=', 0);
        } elseif ($severity === 'critical') {
            $query->where('current_stock', '>', 0)
                  ->whereRaw('current_stock <= (reorder_level * 0.5)');
        } elseif ($severity === 'reorder_needed') {
            $query->whereRaw('current_stock <= reorder_level')
                  ->where('current_stock', '>', 0);
        } else {
            // Default: all items at or below reorder level OR out of stock
            $query->where(function ($q) {
                $q->whereRaw('current_stock <= reorder_level')
                  ->orWhere('current_stock', '<=', 0);
            });
        }

        $lowStockItems = $query->orderBy('current_stock', 'asc')->paginate(15)->withQueryString();

        // Metrics
        $allInventory = DistributorInventory::where('user_id', $user->id)->get();
        $categories = DistributorInventory::where('user_id', $user->id)->distinct()->pluck('category')->filter();

        $stats = [
            'total_items' => $allInventory->count(),
            'total_low_stock' => $allInventory->filter(fn($i) => $i->current_stock <= $i->reorder_level)->count(),
            'out_of_stock' => $allInventory->filter(fn($i) => $i->current_stock <= 0)->count(),
            'critical_low' => $allInventory->filter(fn($i) => $i->current_stock > 0 && $i->current_stock <= ($i->reorder_level * 0.5))->count(),
        ];

        return view('distributor.alerts.low-stock', compact('lowStockItems', 'stats', 'categories'));
    }

    /**
     * 54. Alerts: Update reorder threshold for an inventory item
     */
    public function updateReorderLevel(Request $request, $id)
    {
        $user = Auth::user();

        $inventory = DistributorInventory::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'reorder_level' => ['required', 'integer', 'min:0'],
        ]);

        $oldLevel = $inventory->reorder_level;
        $inventory->update([
            'reorder_level' => $validated['reorder_level'],
            'status' => $inventory->current_stock <= 0 ? 'out_of_stock' : ($inventory->current_stock <= $validated['reorder_level'] ? 'low_stock' : 'in_stock'),
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Inventory Reorder Level Updated',
            'category' => 'inventory',
            'details' => [
                'item_name' => $inventory->item_name,
                'batch_number' => $inventory->batch_number,
                'old_level' => $oldLevel,
                'new_level' => $validated['reorder_level'],
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Reorder threshold for {$inventory->item_name} updated to {$validated['reorder_level']} units.");
    }

    /**
     * 55. Alerts: Expiry alerts
     */
    public function expiryAlerts(Request $request)
    {
        $user = Auth::user();
        $timeframe = $request->get('timeframe', 'all'); // all, expired, 30_days, 60_days, 90_days, 180_days
        $search = $request->get('search');

        $now = now()->startOfDay();

        $query = DistributorInventory::where('user_id', $user->id)
            ->whereNotNull('expiry_date');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('generic_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
            });
        }

        if ($timeframe === 'expired') {
            $query->whereDate('expiry_date', '<', $now);
        } elseif ($timeframe === '30_days') {
            $query->whereDate('expiry_date', '>=', $now)
                  ->whereDate('expiry_date', '<=', $now->copy()->addDays(30));
        } elseif ($timeframe === '60_days') {
            $query->whereDate('expiry_date', '>=', $now)
                  ->whereDate('expiry_date', '<=', $now->copy()->addDays(60));
        } elseif ($timeframe === '90_days') {
            $query->whereDate('expiry_date', '>=', $now)
                  ->whereDate('expiry_date', '<=', $now->copy()->addDays(90));
        } elseif ($timeframe === '180_days') {
            $query->whereDate('expiry_date', '>=', $now)
                  ->whereDate('expiry_date', '<=', $now->copy()->addDays(180));
        } else {
            // Default "all" includes expired + near expiry (<= 180 days)
            $query->whereDate('expiry_date', '<=', $now->copy()->addDays(180));
        }

        $expiringItems = $query->orderBy('expiry_date', 'asc')->paginate(15)->withQueryString();

        // Metrics
        $allInventory = DistributorInventory::where('user_id', $user->id)->whereNotNull('expiry_date')->get();

        $stats = [
            'expired' => $allInventory->filter(fn($i) => $i->expiry_date < $now)->count(),
            'critical_30' => $allInventory->filter(fn($i) => $i->expiry_date >= $now && $i->expiry_date <= $now->copy()->addDays(30))->count(),
            'warning_60' => $allInventory->filter(fn($i) => $i->expiry_date > $now->copy()->addDays(30) && $i->expiry_date <= $now->copy()->addDays(60))->count(),
            'notice_90' => $allInventory->filter(fn($i) => $i->expiry_date > $now->copy()->addDays(60) && $i->expiry_date <= $now->copy()->addDays(90))->count(),
            'total_risk_stock' => $allInventory->filter(fn($i) => $i->expiry_date <= $now->copy()->addDays(90))->sum('current_stock'),
        ];

        return view('distributor.alerts.expiry', compact('expiringItems', 'stats'));
    }

    /**
     * 55. Alerts: Quarantine expired or near-expiry batch inventory
     */
    public function quarantineExpiry(Request $request, $id)
    {
        $user = Auth::user();

        $inventory = DistributorInventory::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'quarantine_location' => ['nullable', 'string', 'max:255'],
            'quarantine_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $qty = $inventory->current_stock;
        $isExpired = $inventory->expiry_date && $inventory->expiry_date < now();

        $inventory->update([
            'status' => 'recalled_quarantine',
            'storage_location' => $validated['quarantine_location'] ?? ($inventory->storage_location . ' [EXPIRED/NEAR-EXPIRY QUARANTINE]'),
        ]);

        InventoryAdjustment::create([
            'inventory_id' => $inventory->id,
            'user_id' => $user->id,
            'adjustment_type' => 'expiry_quarantine',
            'quantity_before' => $qty,
            'quantity_change' => 0,
            'quantity_after' => $qty,
            'reason' => ($isExpired ? 'Expired Stock Quarantine: ' : 'Near-Expiry Stock Quarantine: ') . ($validated['quarantine_reason'] ?? 'Locked from pharmacy order fulfillment.'),
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Warehouse Stock Quarantined on Expiry Alert',
            'category' => 'inventory',
            'details' => [
                'item_name' => $inventory->item_name,
                'batch_number' => $inventory->batch_number,
                'expiry_date' => optional($inventory->expiry_date)->format('Y-m-d'),
                'quarantined_units' => $qty,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success_message', "Batch {$inventory->batch_number} ({$qty} units) has been quarantined.");
    }
}
