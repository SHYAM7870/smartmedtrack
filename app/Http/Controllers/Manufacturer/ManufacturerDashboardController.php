<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ManufacturerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('manufacturerProfile');
        $dbProductCount = \App\Models\Product::where('user_id', $user->id)->count();
        $dbBatchCount = \App\Models\ProductBatch::where('user_id', $user->id)->count();
        $dbPlanCount = \App\Models\ProductionPlan::where('user_id', $user->id)->count();
        $dbInProduction = \App\Models\ProductionPlan::where('user_id', $user->id)->where('status', 'in_progress')->count();
        $dbRecordCount = \App\Models\ProductionRecord::where('user_id', $user->id)->count();
        $dbTotalProduced = \App\Models\ProductionRecord::where('user_id', $user->id)->sum('quantity_produced');
        $dbPassedQC = \App\Models\ProductionRecord::where('user_id', $user->id)->where('quality_status', 'passed')->count();
        $dbPendingQC = \App\Models\ProductionRecord::where('user_id', $user->id)->where('quality_status', 'pending_qa')->count();

        // Operational Metrics for Manufacturer Dashboard
        $metrics = [
            'total_medicines' => $dbProductCount,
            'active_batches' => $dbBatchCount,
            'batches_in_production' => $dbInProduction,
            'completed_batches' => $dbRecordCount,
            'pending_quality_checks' => $dbPendingQC,
            'approved_batches' => $dbPassedQC,
            'rejected_batches' => \App\Models\ProductionRecord::where('user_id', $user->id)->where('quality_status', 'failed')->count(),
            'current_inventory' => number_format($dbTotalProduced) . ' units',
            'low_stock_products' => 0,
            'near_expiry_batches' => \App\Models\ProductBatch::where('user_id', $user->id)
                ->whereDate('expiry_date', '>=', now())
                ->whereDate('expiry_date', '<=', now()->addDays(90))
                ->count(),
            'expired_batches' => \App\Models\ProductBatch::where('user_id', $user->id)
                ->whereDate('expiry_date', '<', now())
                ->count(),
            'pending_distributor_orders' => \App\Models\Order::where('manufacturer_id', $user->id)->where('status', 'pending')->count(),
            'shipments_in_transit' => \App\Models\Shipment::where('sender_id', $user->id)->where('status', 'in_transit')->count(),
            'delivered_shipments' => \App\Models\Shipment::where('sender_id', $user->id)->where('status', 'delivered')->count(),
            'recall_alerts' => \App\Models\ProductBatch::where('user_id', $user->id)->where('status', 'recalled')->count(),
            'verification_requests' => \App\Models\VerificationLog::whereHas('batch', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),
        ];

        // Low stock products alert list
        $lowStockItems = [];

        // Near-expiry batches
        $nearExpiryBatches = \App\Models\ProductBatch::with('product')
            ->where('user_id', $user->id)
            ->whereDate('expiry_date', '>=', now())
            ->whereDate('expiry_date', '<=', now()->addDays(90))
            ->take(5)
            ->get()
            ->map(function ($b) {
                return [
                    'batch_no' => $b->batch_number,
                    'product' => $b->product->product_name ?? 'Unknown',
                    'quantity' => $b->quantity,
                    'unit' => $b->unit_of_measurement,
                    'expiry_date' => $b->expiry_date->format('Y-m-d'),
                    'days_left' => now()->startOfDay()->diffInDays($b->expiry_date, false),
                ];
            })->toArray();

        // Recent operational activities from AuditLog or production records
        $recentActivities = \App\Models\AuditLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get()
            ->map(function ($log) {
                return [
                    'type' => $log->category,
                    'title' => $log->action,
                    'description' => $log->details ? (is_string($log->details) ? $log->details : json_encode($log->details)) : 'Logged by ' . $log->category,
                    'time' => $log->created_at ? $log->created_at->diffForHumans() : 'Just now',
                    'badge' => ucfirst($log->category),
                    'badge_color' => match($log->category) {
                        'production' => 'primary',
                        'quality'    => 'success',
                        'shipment'   => 'info',
                        default      => 'secondary'
                    },
                    'icon' => match($log->category) {
                        'production' => 'bi-gear-wide-connected',
                        'quality'    => 'bi-check-circle-fill',
                        'shipment'   => 'bi-truck',
                        default      => 'bi-activity'
                    }
                ];
            })->toArray();

        // Fallback default activities if no logs yet
        if (empty($recentActivities)) {
            $recentActivities = [
                [
                    'type' => 'production',
                    'title' => 'System Ready for Production',
                    'description' => 'Create a Production Plan or record a Batch Run to start tracing.',
                    'time' => 'Now',
                    'badge' => 'Ready',
                    'badge_color' => 'teal',
                    'icon' => 'bi-check2-circle'
                ]
            ];
        }

        return view('manufacturer.dashboard', compact('user', 'metrics', 'lowStockItems', 'nearExpiryBatches', 'recentActivities'));
    }

    public function companyProfile()
    {
        $user = Auth::user()->load('manufacturerProfile');
        $profile = $user->manufacturerProfile;

        if (!$profile) {
            $profile = \App\Models\ManufacturerProfile::create([
                'user_id' => $user->id,
                'company_name' => $user->name,
                'license_number' => 'MFG-' . strtoupper(substr(md5($user->id . time()), 0, 6)),
                'registration_number' => 'REG-' . rand(10000, 99999),
                'address' => 'Not Provided',
                'official_email' => $user->email,
                'contact_number' => $user->phone ?? 'Not Provided',
            ]);
        }

        return view('manufacturer.profile', compact('user', 'profile'));
    }

    public function updateCompanyProfile(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'registration_number' => ['required', 'string', 'max:255'],
            'pharma_license' => ['nullable', 'string', 'max:255'],
            'license_number' => ['required', 'string', 'max:255'],
            'tax_gst_number' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'factory_location' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'string', 'max:20'],
            'contact_number' => ['nullable', 'string', 'max:25'],
            'official_email' => ['nullable', 'email', 'max:255'],
            'authorized_person' => ['nullable', 'string', 'max:255'],
            'certifications' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_account_number' => ['nullable', 'string', 'max:255'],
            'bank_ifsc_swift' => ['nullable', 'string', 'max:255'],
        ]);

        $data = [
            'company_name' => $validated['company_name'],
            'registration_number' => $validated['registration_number'],
            'pharma_license' => $validated['pharma_license'] ?? null,
            'license_number' => $validated['license_number'],
            'tax_gst_number' => $validated['tax_gst_number'] ?? null,
            'address' => $validated['address'],
            'factory_location' => $validated['factory_location'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'pin_code' => $validated['pin_code'] ?? null,
            'contact_number' => $validated['contact_number'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'authorized_person' => $validated['authorized_person'] ?? null,
            'certifications' => $validated['certifications'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_account_number' => $validated['bank_account_number'] ?? null,
            'bank_ifsc_swift' => $validated['bank_ifsc_swift'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company_logos', 'public');
        }

        if ($request->hasFile('document_file')) {
            $data['documents'] = $request->file('document_file')->store('company_documents', 'public');
        }

        \App\Models\ManufacturerProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('success_message', 'Manufacturer company profile updated successfully.');
    }
}
