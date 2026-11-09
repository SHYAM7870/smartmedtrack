<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\ProductionPlan;
use App\Models\ProductionRecord;
use App\Models\ProductBatch;
use App\Models\RawMaterial;
use App\Models\StockReservation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Production Report Dashboard and Analytics.
     */
    public function productionReport(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();
        $productId = $request->get('product_id');
        $status = $request->get('status');

        // Production Records Query
        $recordsQuery = ProductionRecord::with(['product', 'batch', 'items.rawMaterial'])
            ->where('user_id', $user->id)
            ->whereBetween('manufacturing_date', [$startDate->toDateString(), $endDate->toDateString()]);

        if ($productId) {
            $recordsQuery->where('product_id', $productId);
        }
        if ($status) {
            $recordsQuery->where('status', $status);
        }

        $records = $recordsQuery->latest('manufacturing_date')->get();

        // Production Plans Query
        $plansQuery = ProductionPlan::with('product')
            ->where('user_id', $user->id)
            ->whereBetween('planned_start_date', [$startDate->toDateString(), $endDate->toDateString()]);

        if ($productId) {
            $plansQuery->where('product_id', $productId);
        }
        $plans = $plansQuery->latest('planned_start_date')->get();

        // High-level aggregates
        $totalPlannedUnits = $plans->sum('planned_quantity');
        $totalActualProduced = $records->sum('quantity_produced');
        $totalBatchesReleased = $records->where('status', 'completed')->count();
        $avgYieldPercentage = $records->count() > 0 ? round($records->avg('yield_percentage'), 1) : 0;

        $products = Product::where('user_id', $user->id)->orderBy('product_name')->get();

        return view('manufacturer.reports.production', compact(
            'records',
            'plans',
            'totalPlannedUnits',
            'totalActualProduced',
            'totalBatchesReleased',
            'avgYieldPercentage',
            'products',
            'startDate',
            'endDate',
            'productId',
            'status'
        ));
    }

    /**
     * Export Production Report CSV.
     */
    public function exportProductionCsv(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();

        $records = ProductionRecord::with(['product', 'batch'])
            ->where('user_id', $user->id)
            ->whereBetween('manufacturing_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->latest('manufacturing_date')
            ->get();

        $fileName = "Production_Report_" . Carbon::now()->format('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Record Code',
                'Batch Number',
                'Product Name',
                'Dosage Form',
                'Mfg Date',
                'Expiry Date',
                'Produced Quantity',
                'Rejected Quantity',
                'Yield %',
                'Operator / Supervisor',
                'Status'
            ]);

            foreach ($records as $r) {
                fputcsv($file, [
                    $r->record_code,
                    $r->batch ? $r->batch->batch_number : $r->batch_number,
                    $r->product ? $r->product->product_name : 'N/A',
                    $r->product ? $r->product->dosage_form : 'N/A',
                    $r->manufacturing_date ? $r->manufacturing_date->format('Y-m-d') : 'N/A',
                    $r->expiry_date ? $r->expiry_date->format('Y-m-d') : 'N/A',
                    $r->quantity_produced,
                    $r->quantity_rejected ?? 0,
                    $r->yield_percentage . '%',
                    $r->operator_name ?? 'N/A',
                    ucfirst($r->status),
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Inventory & Stock Valuation Report Dashboard.
     */
    public function inventoryReport(Request $request)
    {
        $user = Auth::user();

        $tab = $request->get('tab', 'finished_batches'); // finished_batches, raw_materials, reservations
        $filterStatus = $request->get('status');
        $search = $request->get('search');

        // Finished Batches
        $batchesQuery = ProductBatch::with(['product', 'reservations'])
            ->where('user_id', $user->id);

        if ($search) {
            $batchesQuery->where(function ($q) use ($search) {
                $q->where('batch_number', 'like', "%{$search}%")
                    ->orWhere('gtin', 'like', "%{$search}%")
                    ->orWhereHas('product', fn($pq) => $pq->where('product_name', 'like', "%{$search}%"));
            });
        }
        if ($filterStatus) {
            $batchesQuery->where('status', $filterStatus);
        }
        $batches = $batchesQuery->orderBy('created_at', 'desc')->get();

        // Raw Materials
        $rawQuery = RawMaterial::where('user_id', $user->id);
        if ($search) {
            $rawQuery->where(function ($q) use ($search) {
                $q->where('material_name', 'like', "%{$search}%")
                    ->orWhere('material_code', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%");
            });
        }
        if ($filterStatus) {
            $rawQuery->where('status', $filterStatus);
        }
        $rawMaterials = $rawQuery->orderBy('created_at', 'desc')->get();

        // Stock Reservations
        $reservations = StockReservation::with(['productBatch.product', 'rawMaterial'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Aggregates
        $totalFinishedUnits = $batches->sum('quantity');
        $totalReservedFinishedUnits = $batches->sum('quantity_reserved');
        $totalFreeFinishedUnits = max(0, $totalFinishedUnits - $totalReservedFinishedUnits);

        $totalRawLots = $rawMaterials->count();
        $totalAvailableRawQty = $rawMaterials->sum('quantity_available');
        $totalReservedRawQty = $rawMaterials->sum('quantity_reserved');

        return view('manufacturer.reports.inventory', compact(
            'batches',
            'rawMaterials',
            'reservations',
            'totalFinishedUnits',
            'totalReservedFinishedUnits',
            'totalFreeFinishedUnits',
            'totalRawLots',
            'totalAvailableRawQty',
            'totalReservedRawQty',
            'tab',
            'filterStatus',
            'search'
        ));
    }

    /**
     * Export Inventory Report CSV.
     */
    public function exportInventoryCsv(Request $request)
    {
        $user = Auth::user();
        $type = $request->get('type', 'batches'); // batches, raw_materials, reservations

        $fileName = "Inventory_Report_" . ucfirst($type) . "_" . Carbon::now()->format('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($user, $type) {
            $file = fopen('php://output', 'w');

            if ($type === 'raw_materials') {
                fputcsv($file, [
                    'Material Code',
                    'Material Name',
                    'Category',
                    'Lot Number',
                    'Supplier',
                    'Quantity Available',
                    'Quantity Reserved',
                    'Unit',
                    'Storage Location',
                    'Quality Status',
                    'Expiry Date'
                ]);

                $raw = RawMaterial::where('user_id', $user->id)->get();
                foreach ($raw as $m) {
                    fputcsv($file, [
                        $m->material_code,
                        $m->material_name,
                        $m->category,
                        $m->lot_number,
                        $m->supplier_name,
                        $m->quantity_available,
                        $m->quantity_reserved ?? 0,
                        $m->unit,
                        $m->storage_location ?? 'N/A',
                        ucfirst($m->quality_status ?? 'Approved'),
                        $m->expiry_date ? $m->expiry_date->format('Y-m-d') : 'N/A',
                    ]);
                }
            } elseif ($type === 'reservations') {
                fputcsv($file, [
                    'Reservation Code',
                    'Item Type',
                    'Item Description',
                    'Reserved Quantity',
                    'Purpose / Reference',
                    'Status',
                    'Reserved At'
                ]);

                $res = StockReservation::with(['productBatch.product', 'rawMaterial'])
                    ->where('user_id', $user->id)
                    ->get();

                foreach ($res as $r) {
                    $itemDesc = $r->productBatch ? ($r->productBatch->batch_number . ' - ' . ($r->productBatch->product->product_name ?? '')) : ($r->rawMaterial->material_name ?? 'N/A');
                    fputcsv($file, [
                        $r->reservation_code,
                        $r->item_type === 'product_batch' ? 'Finished Medicine' : 'Raw Material',
                        $itemDesc,
                        $r->reserved_quantity,
                        $r->purpose . ' (' . ($r->reference_id ?? 'N/A') . ')',
                        ucfirst($r->status),
                        $r->created_at->format('Y-m-d H:i'),
                    ]);
                }
            } else {
                // Batches
                fputcsv($file, [
                    'Batch Number',
                    'GTIN',
                    'Medicine Name',
                    'Dosage Form',
                    'Total Quantity',
                    'Reserved Quantity',
                    'Free Available Quantity',
                    'Unit',
                    'Mfg Date',
                    'Expiry Date',
                    'Status'
                ]);

                $batches = ProductBatch::with('product')->where('user_id', $user->id)->get();
                foreach ($batches as $b) {
                    fputcsv($file, [
                        $b->batch_number,
                        $b->gtin,
                        $b->product ? $b->product->product_name : 'N/A',
                        $b->product ? $b->product->dosage_form : 'N/A',
                        $b->quantity,
                        $b->quantity_reserved ?? 0,
                        $b->free_quantity,
                        $b->unit_of_measurement ?? 'Boxes',
                        $b->manufacturing_date ? $b->manufacturing_date->format('Y-m-d') : 'N/A',
                        $b->expiry_date ? $b->expiry_date->format('Y-m-d') : 'N/A',
                        ucfirst($b->status),
                    ]);
                }
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
