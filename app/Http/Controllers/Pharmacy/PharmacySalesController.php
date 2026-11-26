<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PharmacyInventory;
use App\Models\PharmacySale;
use App\Models\PharmacySaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PharmacySalesController extends Controller
{
    /**
     * 66. Sales & Dispensing: View Sales History & Invoices
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PharmacySale::with(['items.inventory'])
            ->where('user_id', $user->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('doctor_name', 'like', "%{$search}%")
                  ->orWhereHas('items', function ($iq) use ($search) {
                      $iq->where('item_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('payment_method')) {
            $method = $request->payment_method;
            if ($method === 'online') {
                $query->whereIn('payment_method', ['online', 'upi']);
            } else {
                $query->where('payment_method', $method);
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('dispensed_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('dispensed_at', '<=', $request->date_to);
        }

        $sales = $query->orderBy('dispensed_at', 'desc')->paginate(12)->withQueryString();

        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $allSales = PharmacySale::where('user_id', $user->id)->get();
        $totalSalesRevenue = (float) $allSales->sum('total_amount');
        $todaySalesRevenue = (float) $allSales->where('dispensed_at', '>=', $today)->sum('total_amount');
        $totalTransactionsCount = $allSales->count();
        $todayTransactionsCount = $allSales->where('dispensed_at', '>=', $today)->count();

        $metrics = [
            'total_sales_count' => $totalTransactionsCount,
            'today_revenue' => $todaySalesRevenue,
            'month_revenue' => (float) $allSales->where('dispensed_at', '>=', $thisMonth)->sum('total_amount'),
            'all_time_revenue' => $totalSalesRevenue,
            'total_units_dispensed' => (int) PharmacySaleItem::whereHas('sale', function ($sq) use ($user) {
                $sq->where('user_id', $user->id);
            })->sum('quantity'),
        ];

        return view('pharmacy.sales.index', compact(
            'sales',
            'metrics',
            'totalSalesRevenue',
            'todaySalesRevenue',
            'totalTransactionsCount',
            'todayTransactionsCount'
        ));
    }

    /**
     * 66. Sales & Dispensing: Point of Sale (POS) / Dispensing Counter Screen
     */
    public function create()
    {
        $user = Auth::user();

        // Active dispensable medicines in stock (excluding recalled or out of stock)
        $availableMedicines = PharmacyInventory::where('user_id', $user->id)
            ->where('current_stock', '>', 0)
            ->whereNotIn('status', ['recalled', 'quarantined', 'out_of_stock', 'expired'])
            ->orderBy('item_name')
            ->get();

        $availableInventories = $availableMedicines;
        $profile = $user->distributorProfile;

        return view('pharmacy.sales.create', compact('availableMedicines', 'availableInventories', 'profile'));
    }

    /**
     * 66. Sales & Dispensing: Record Sale, Deduct Stock & Generate Invoice
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'prescription_number' => ['nullable', 'string', 'max:100'],
            'prescription_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'payment_method' => ['required', 'string'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.pharmacy_inventory_id' => ['nullable'],
            'items.*.inventory_id' => ['nullable'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric'],
            'items.*.dosage_instructions' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($request, $user, $validated) {
            // 1. Verify stock availability and safety for all items
            foreach ($validated['items'] as $itemData) {
                $invId = $itemData['pharmacy_inventory_id'] ?? $itemData['inventory_id'] ?? null;
                $inv = PharmacyInventory::where('user_id', $user->id)->findOrFail($invId);
                $qty = (int) $itemData['quantity'];

                if ($inv->status === 'recalled') {
                    $err = "CANNOT DISPENSE: '{$inv->item_name}' (Batch {$inv->batch_number}) has an active recall block.";
                    return back()->with('error', $err)->with('error_message', $err)->withInput();
                }

                if ($inv->is_expired || $inv->status === 'expired') {
                    $err = "CANNOT DISPENSE: '{$inv->item_name}' (Batch {$inv->batch_number}) is expired.";
                    return back()->with('error', $err)->with('error_message', $err)->withInput();
                }

                if ($inv->current_stock < $qty) {
                    $err = "Insufficient stock for '{$inv->item_name}'. In Stock: {$inv->current_stock}, Requested: {$qty}.";
                    return back()->with('error', $err)->with('error_message', $err)->withInput();
                }
            }

            // 2. Handle prescription file upload
            $rxPath = null;
            if ($request->hasFile('prescription_file')) {
                $rxPath = $request->file('prescription_file')->store('pharmacy_prescriptions', 'public');
            }

            $invoiceNumber = 'RX-INV-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 5));
            $subtotal = 0.00;

            $sale = PharmacySale::create([
                'user_id' => $user->id,
                'invoice_number' => $invoiceNumber,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'doctor_name' => $validated['doctor_name'] ?? null,
                'prescription_number' => $validated['prescription_number'] ?? null,
                'prescription_file' => $rxPath,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'completed',
                'subtotal' => 0.00,
                'discount_amount' => (float) ($validated['discount_amount'] ?? 0.00),
                'tax_amount' => (float) ($validated['tax_amount'] ?? 0.00),
                'total_amount' => 0.00,
                'notes' => $validated['notes'] ?? null,
                'dispensed_at' => now(),
            ]);

            // 3. Process items, calculate lines, and deduct stock
            foreach ($validated['items'] as $itemData) {
                $invId = $itemData['pharmacy_inventory_id'] ?? $itemData['inventory_id'] ?? null;
                $inv = PharmacyInventory::where('user_id', $user->id)->lockForUpdate()->findOrFail($invId);
                $qty = (int) $itemData['quantity'];
                $unitPrice = (float) ($itemData['unit_price'] ?? $inv->unit_price);
                $lineTotal = round($qty * $unitPrice, 2);
                $subtotal += $lineTotal;

                PharmacySaleItem::create([
                    'pharmacy_sale_id' => $sale->id,
                    'pharmacy_inventory_id' => $inv->id,
                    'item_name' => $inv->item_name,
                    'dosage_form' => $inv->dosage_form ?? 'Tablet',
                    'strength' => $inv->strength ?? 'Std',
                    'batch_number' => $inv->batch_number,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                    'dosage_instructions' => $itemData['dosage_instructions'] ?? null,
                ]);

                // Deduct stock from pharmacy inventory
                $newStock = max(0, $inv->current_stock - $qty);
                $newStatus = $newStock <= 0 ? 'out_of_stock' : ($newStock <= $inv->reorder_level ? 'low_stock' : 'active');

                $inv->update([
                    'current_stock' => $newStock,
                    'status' => $newStatus,
                ]);
            }

            $discount = (float) ($validated['discount_amount'] ?? 0.00);
            $tax = (float) ($validated['tax_amount'] ?? 0.00);
            $totalAmount = max(0, round($subtotal - $discount + $tax, 2));

            $sale->update([
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount,
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'Pharmacy Medicine Sale Dispensed',
                'category' => 'sales',
                'details' => [
                    'invoice_number' => $sale->invoice_number,
                    'customer_name' => $sale->customer_name,
                    'total_amount' => $totalAmount,
                    'items_count' => count($validated['items']),
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $msg = "Sale recorded successfully! Invoice {$sale->invoice_number} created ($" . number_format($totalAmount, 2) . ").";
            return redirect()->route('pharmacy.sales.show', $sale->id)
                ->with('success', $msg)
                ->with('success_message', $msg);
        });
    }

    /**
     * 66. Sales & Dispensing: Printable Receipt & Invoice
     */
    public function show($id)
    {
        $user = Auth::user();

        $sale = PharmacySale::with(['items.inventory', 'user.distributorProfile'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $profile = $user->distributorProfile;

        return view('pharmacy.sales.show', compact('sale', 'profile'));
    }
}
