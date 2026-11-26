<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\PharmacyInventory;
use App\Models\PharmacySale;
use App\Models\PharmacySaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PharmacyReportController extends Controller
{
    /**
     * Display Pharmacy Inventory Valuation & Stock Report.
     */
    public function inventoryReport(Request $request)
    {
        $user = Auth::user();

        $query = PharmacyInventory::where('user_id', $user->id);

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->whereIn('status', ['active', 'in_stock']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
            });
        }

        $inventories = $query->orderBy('item_name', 'asc')->paginate(20)->withQueryString();

        // Aggregates across entire inventory for this pharmacy
        $allInventory = PharmacyInventory::where('user_id', $user->id)->get();
        $totalItems = $allInventory->count();
        $totalUnits = $allInventory->sum('current_stock');
        $totalValuation = $allInventory->sum(function ($item) {
            return ($item->current_stock ?? 0) * ($item->unit_price ?? 0);
        });

        $activeItems = $allInventory->whereIn('status', ['active', 'in_stock'])->count();
        $lowStockItems = $allInventory->where('status', 'low_stock')->count();
        $outOfStockItems = $allInventory->where('current_stock', '<=', 0)->count();
        $recalledOrQuarantined = $allInventory->whereIn('status', ['recalled', 'quarantined'])->count();

        // Categories breakdown
        $categories = PharmacyInventory::where('user_id', $user->id)
            ->whereNotNull('category')
            ->select('category', DB::raw('count(*) as count'), DB::raw('sum(current_stock) as units'))
            ->groupBy('category')
            ->get();

        return view('pharmacy.reports.inventory', compact(
            'inventories',
            'totalItems',
            'totalUnits',
            'totalValuation',
            'activeItems',
            'lowStockItems',
            'outOfStockItems',
            'recalledOrQuarantined',
            'categories'
        ));
    }

    /**
     * Export Inventory Report as CSV.
     */
    public function exportInventoryCsv(Request $request): StreamedResponse
    {
        $user = Auth::user();
        $fileName = 'pharmacy_inventory_report_' . date('Y-m-d_His') . '.csv';

        $query = PharmacyInventory::where('user_id', $user->id)->orderBy('item_name');

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Item Name',
                'Batch Number',
                'Dosage Form',
                'Category',
                'Current Stock',
                'Reorder Level',
                'Unit Price ($)',
                'Total Valuation ($)',
                'Status',
                'Manufacture Date',
                'Expiry Date',
            ]);

            $query->chunk(100, function ($items) use ($handle) {
                foreach ($items as $item) {
                    $val = ($item->current_stock ?? 0) * ($item->unit_price ?? 0);
                    fputcsv($handle, [
                        $item->item_name,
                        $item->batch_number,
                        $item->dosage_form ?? 'N/A',
                        $item->category ?? 'General',
                        $item->current_stock,
                        $item->reorder_level,
                        number_format($item->unit_price, 2),
                        number_format($val, 2),
                        ucfirst(str_replace('_', ' ', $item->status)),
                        $item->created_at ? Carbon::parse($item->created_at)->format('Y-m-d') : 'N/A',
                        $item->expiry_date ? Carbon::parse($item->expiry_date)->format('Y-m-d') : 'N/A',
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    /**
     * Display Sales & Dispensing Analytics Report.
     */
    public function salesReport(Request $request)
    {
        $user = Auth::user();

        $range = $request->input('range', '30days');
        $query = PharmacySale::where('user_id', $user->id)->with('items');

        if ($range === 'today') {
            $query->whereDate('dispensed_at', Carbon::today());
        } elseif ($range === '7days') {
            $query->where('dispensed_at', '>=', Carbon::today()->subDays(7));
        } elseif ($range === '30days') {
            $query->where('dispensed_at', '>=', Carbon::today()->subDays(30));
        } elseif ($range === 'this_month') {
            $query->whereMonth('dispensed_at', Carbon::today()->month)
                  ->whereYear('dispensed_at', Carbon::today()->year);
        } elseif ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('dispensed_at', [
                Carbon::parse($request->input('start_date'))->startOfDay(),
                Carbon::parse($request->input('end_date'))->endOfDay(),
            ]);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        $sales = (clone $query)->latest('dispensed_at')->paginate(15)->withQueryString();

        // Aggregates for selected range
        $filteredSales = (clone $query)->get();
        $totalSalesCount = $filteredSales->count();
        $totalRevenue = $filteredSales->sum('total_amount');
        $totalDiscount = $filteredSales->sum('discount_amount');
        $avgTicket = $totalSalesCount > 0 ? ($totalRevenue / $totalSalesCount) : 0;

        // Payment method breakdown
        $paymentBreakdown = $filteredSales->groupBy('payment_method')->map(function ($rows) {
            return [
                'count' => $rows->count(),
                'total' => $rows->sum('total_amount'),
            ];
        });

        // Top 5 selling items
        $topSellingItems = PharmacySaleItem::whereHas('sale', function ($q) use ($user, $range) {
            $q->where('user_id', $user->id);
            if ($range === 'today') {
                $q->whereDate('dispensed_at', Carbon::today());
            } elseif ($range === '7days') {
                $q->where('dispensed_at', '>=', Carbon::today()->subDays(7));
            } elseif ($range === '30days') {
                $q->where('dispensed_at', '>=', Carbon::today()->subDays(30));
            }
        })
        ->select('item_name', DB::raw('sum(quantity) as total_units'), DB::raw('sum(total_price) as total_sales'))
        ->groupBy('item_name')
        ->orderByDesc('total_units')
        ->limit(5)
        ->get();

        return view('pharmacy.reports.sales', compact(
            'sales',
            'range',
            'totalSalesCount',
            'totalRevenue',
            'totalDiscount',
            'avgTicket',
            'paymentBreakdown',
            'topSellingItems'
        ));
    }

    /**
     * Export Sales Report as CSV.
     */
    public function exportSalesCsv(Request $request): StreamedResponse
    {
        $user = Auth::user();
        $fileName = 'pharmacy_sales_report_' . date('Y-m-d_His') . '.csv';

        $query = PharmacySale::where('user_id', $user->id)->with('items')->latest('dispensed_at');

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Receipt Number',
                'Sale Date',
                'Customer Name',
                'Customer Phone',
                'Prescription Ref',
                'Items Count',
                'Subtotal ($)',
                'Discount ($)',
                'Tax ($)',
                'Total Amount ($)',
                'Payment Method',
                'Status',
            ]);

            $query->chunk(100, function ($sales) use ($handle) {
                foreach ($sales as $sale) {
                    fputcsv($handle, [
                        $sale->invoice_number,
                        $sale->dispensed_at ? Carbon::parse($sale->dispensed_at)->format('Y-m-d H:i') : 'N/A',
                        $sale->customer_name ?? 'Walk-in Customer',
                        $sale->customer_phone ?? 'N/A',
                        $sale->prescription_number ?? 'N/A',
                        $sale->items->count(),
                        number_format($sale->subtotal, 2),
                        number_format($sale->discount_amount, 2),
                        number_format($sale->tax_amount, 2),
                        number_format($sale->total_amount, 2),
                        strtoupper($sale->payment_method),
                        ucfirst($sale->payment_status ?? 'completed'),
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
