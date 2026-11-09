<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\DistributorInventory;
use App\Models\InventoryAdjustment;
use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DistributorReportController extends Controller
{
    /**
     * 56. Reports: Stock report
     */
    public function stockReport(Request $request)
    {
        $user = Auth::user();

        $category = $request->get('category');
        $status = $request->get('status');
        $search = $request->get('search');

        $query = DistributorInventory::where('user_id', $user->id);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('generic_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhere('storage_location', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $items = $query->orderBy('item_name', 'asc')->paginate(15)->withQueryString();

        // Metrics across total warehouse holding
        $allInventory = DistributorInventory::where('user_id', $user->id)->get();
        $categories = DistributorInventory::where('user_id', $user->id)->distinct()->pluck('category')->filter();

        $totalUnits = $allInventory->sum('current_stock');
        $totalValuation = $allInventory->sum(function ($item) {
            return $item->current_stock * ($item->unit_price ?? 0);
        });

        $stats = [
            'total_skus' => $allInventory->count(),
            'total_units' => $totalUnits,
            'total_valuation' => $totalValuation,
            'healthy_skus' => $allInventory->where('status', 'in_stock')->count(),
            'low_stock_skus' => $allInventory->filter(fn($i) => $i->current_stock <= $i->reorder_level && $i->current_stock > 0)->count(),
            'out_of_stock_skus' => $allInventory->where('current_stock', '<=', 0)->count(),
            'quarantined_units' => $allInventory->where('status', 'recalled_quarantine')->sum('current_stock'),
        ];

        // Recent audit adjustments
        $recentAdjustments = InventoryAdjustment::with('inventory')
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('distributor.reports.stock', compact('items', 'stats', 'categories', 'recentAdjustments'));
    }

    /**
     * 56. Reports: Export Stock Report CSV
     */
    public function exportStockCsv(Request $request)
    {
        $user = Auth::user();

        $query = DistributorInventory::where('user_id', $user->id);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $items = $query->orderBy('item_name', 'asc')->get();

        $fileName = "Warehouse_Stock_Report_" . Carbon::now()->format('Y-m-d') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Item Name', 'Generic Name', 'Category', 'Dosage Form', 'Strength', 'Batch Number', 'Stock Units', 'Reorder Level', 'Unit Price ($)', 'Total Value ($)', 'Storage Location', 'Expiry Date', 'Status'];

        $callback = function () use ($items, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($items as $item) {
                $totalVal = $item->current_stock * ($item->unit_price ?? 0);
                fputcsv($file, [
                    $item->item_name,
                    $item->generic_name,
                    $item->category,
                    $item->dosage_form,
                    $item->strength,
                    $item->batch_number,
                    $item->current_stock,
                    $item->reorder_level,
                    number_format($item->unit_price ?? 0, 2),
                    number_format($totalVal, 2),
                    $item->storage_location,
                    optional($item->expiry_date)->format('Y-m-d'),
                    ucwords(str_replace('_', ' ', $item->status)),
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * 57. Reports: Shipment report
     */
    public function shipmentReport(Request $request)
    {
        $user = Auth::user();

        $direction = $request->get('direction', 'all'); // all, outbound, inbound
        $status = $request->get('status');
        $search = $request->get('search');
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();

        $query = Shipment::with(['sender', 'receiver', 'batch']);

        if ($direction === 'outbound') {
            $query->where('sender_id', $user->id);
        } elseif ($direction === 'inbound') {
            $query->where('receiver_id', $user->id);
        } else {
            $query->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%")
                  ->orWhere('carrier_name', 'like', "%{$search}%")
                  ->orWhere('receiver_name', 'like', "%{$search}%");
            });
        }

        $query->whereBetween('created_at', [$startDate, $endDate]);

        $shipments = $query->latest('created_at')->paginate(15)->withQueryString();

        // High-level aggregates
        $allUserShipments = Shipment::where(function ($q) use ($user) {
            $q->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
        })->whereBetween('created_at', [$startDate, $endDate])->get();

        $deliveredCount = $allUserShipments->where('status', 'delivered')->count();
        $totalShipmentCount = $allUserShipments->count();
        $deliveryRate = $totalShipmentCount > 0 ? round(($deliveredCount / $totalShipmentCount) * 100, 1) : 100;

        $stats = [
            'total_shipments' => $totalShipmentCount,
            'outbound_count' => $allUserShipments->where('sender_id', $user->id)->count(),
            'inbound_count' => $allUserShipments->where('receiver_id', $user->id)->count(),
            'delivered_count' => $deliveredCount,
            'in_transit_count' => $allUserShipments->where('status', 'in_transit')->count(),
            'temperature_alarms' => $allUserShipments->where('temperature_alert', true)->count(),
            'delivery_rate' => $deliveryRate,
            'total_units_moved' => $allUserShipments->sum('quantity'),
        ];

        return view('distributor.reports.shipments', compact('shipments', 'stats', 'startDate', 'endDate', 'direction', 'status'));
    }

    /**
     * 57. Reports: Export Shipment Report CSV
     */
    public function exportShipmentCsv(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();

        $query = Shipment::with(['sender', 'receiver', 'batch'])
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
            })
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($request->filled('direction')) {
            if ($request->direction === 'outbound') {
                $query->where('sender_id', $user->id);
            } elseif ($request->direction === 'inbound') {
                $query->where('receiver_id', $user->id);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest('created_at')->get();

        $fileName = "Shipment_Logistics_Report_" . Carbon::now()->format('Y-m-d') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Tracking #', 'Direction', 'Product / Item', 'Batch #', 'Quantity', 'Carrier', 'Origin', 'Destination', 'Status', 'Temperature Alarm', 'Dispatched At', 'Delivered At'];

        $callback = function () use ($shipments, $columns, $user) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($shipments as $s) {
                $dir = $s->sender_id == $user->id ? 'Outbound' : 'Inbound';
                fputcsv($file, [
                    $s->tracking_number,
                    $dir,
                    $s->product_name,
                    $s->batch->batch_number ?? 'N/A',
                    $s->quantity,
                    $s->carrier_name,
                    $s->origin_address,
                    $s->destination_address,
                    ucwords(str_replace('_', ' ', $s->status)),
                    $s->temperature_alert ? 'YES (Violation)' : 'Normal',
                    optional($s->dispatched_at)->format('Y-m-d H:i') ?? optional($s->created_at)->format('Y-m-d H:i'),
                    optional($s->delivered_at)->format('Y-m-d H:i') ?? 'In Transit',
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
