<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\ProductBatch;
use App\Models\RawMaterial;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AlertController extends Controller
{
    public function expiryAlerts(Request $request)
    {
        $user = Auth::user();

        // 1. Timeframe filter (e.g. 30, 60, 90, 180 days or expired)
        $timeframe = $request->get('timeframe', 'all'); // all, expired, 30_days, 60_days, 90_days, 180_days
        $type = $request->get('type', 'all'); // all, batches, raw_materials
        $search = $request->get('search');

        $now = now()->startOfDay();

        // --- Finished Product Batches Query ---
        $batchesQuery = ProductBatch::with('product')
            ->where('user_id', $user->id)
            ->where('status', '!=', 'recalled');

        if ($search) {
            $batchesQuery->where(function ($q) use ($search) {
                $q->where('batch_number', 'like', "%{$search}%")
                    ->orWhere('gtin', 'like', "%{$search}%")
                    ->orWhereHas('product', fn($pq) => $pq->where('product_name', 'like', "%{$search}%"));
            });
        }

        if ($timeframe === 'expired') {
            $batchesQuery->whereDate('expiry_date', '<', $now);
        } elseif ($timeframe === '30_days') {
            $batchesQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(30));
        } elseif ($timeframe === '60_days') {
            $batchesQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(60));
        } elseif ($timeframe === '90_days') {
            $batchesQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(90));
        } elseif ($timeframe === '180_days') {
            $batchesQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(180));
        } else {
            // Default "all alerts" shows expired + expiring within 180 days
            $batchesQuery->whereDate('expiry_date', '<=', $now->copy()->addDays(180));
        }

        $expiringBatches = ($type === 'raw_materials') ? collect() : $batchesQuery->orderBy('expiry_date', 'asc')->get();

        // --- Raw Materials Query ---
        $rawMaterialsQuery = RawMaterial::where('user_id', $user->id)
            ->where('status', '!=', 'discarded');

        if ($search) {
            $rawMaterialsQuery->where(function ($q) use ($search) {
                $q->where('material_name', 'like', "%{$search}%")
                    ->orWhere('material_code', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%");
            });
        }

        if ($timeframe === 'expired') {
            $rawMaterialsQuery->whereDate('expiry_date', '<', $now);
        } elseif ($timeframe === '30_days') {
            $rawMaterialsQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(30));
        } elseif ($timeframe === '60_days') {
            $rawMaterialsQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(60));
        } elseif ($timeframe === '90_days') {
            $rawMaterialsQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(90));
        } elseif ($timeframe === '180_days') {
            $rawMaterialsQuery->whereDate('expiry_date', '>=', $now)
                ->whereDate('expiry_date', '<=', $now->copy()->addDays(180));
        } else {
            $rawMaterialsQuery->whereDate('expiry_date', '<=', $now->copy()->addDays(180));
        }

        $expiringRawMaterials = ($type === 'batches') ? collect() : $rawMaterialsQuery->orderBy('expiry_date', 'asc')->get();

        // Statistics across all user inventory
        $allBatches = ProductBatch::where('user_id', $user->id)->where('status', '!=', 'recalled');
        $allRaw = RawMaterial::where('user_id', $user->id);

        $stats = [
            'expired_batches'      => (clone $allBatches)->whereDate('expiry_date', '<', $now)->count(),
            'expired_raw'          => (clone $allRaw)->whereDate('expiry_date', '<', $now)->count(),
            'critical_30_batches'  => (clone $allBatches)->whereDate('expiry_date', '>=', $now)->whereDate('expiry_date', '<=', $now->copy()->addDays(30))->count(),
            'critical_30_raw'      => (clone $allRaw)->whereDate('expiry_date', '>=', $now)->whereDate('expiry_date', '<=', $now->copy()->addDays(30))->count(),
            'warning_90_batches'   => (clone $allBatches)->whereDate('expiry_date', '>=', $now)->whereDate('expiry_date', '<=', $now->copy()->addDays(90))->count(),
            'warning_90_raw'       => (clone $allRaw)->whereDate('expiry_date', '>=', $now)->whereDate('expiry_date', '<=', $now->copy()->addDays(90))->count(),
        ];

        $totalAlertsCount = $expiringBatches->count() + $expiringRawMaterials->count();

        return view('manufacturer.alerts.expiry', compact(
            'expiringBatches',
            'expiringRawMaterials',
            'stats',
            'timeframe',
            'type',
            'totalAlertsCount'
        ));
    }

    public function quarantineBatch(Request $request, $id)
    {
        $user = Auth::user();
        $batch = ProductBatch::where('user_id', $user->id)->findOrFail($id);

        $reason = $request->reason ?? 'Batch quarantined due to approaching/reached expiry threshold.';
        $batch->update([
            'status'      => 'quarantined',
            'held_at'     => now(),
            'hold_reason' => $reason,
        ]);

        AuditLog::create([
            'user_id'     => $user->id,
            'action'      => "QUARANTINED EXPIRING BATCH: #{$batch->batch_number} - {$reason}",
            'category'    => 'batch',
            'entity_type' => 'ProductBatch',
            'entity_id'   => $batch->id,
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success_message', "Batch {$batch->batch_number} has been transferred to Quarantine status.");
    }
}
