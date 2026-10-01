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

        // Operational Metrics for Manufacturer Dashboard
        $metrics = [
            'total_medicines' => $dbProductCount > 0 ? $dbProductCount : 24,
            'active_batches' => 18,
            'batches_in_production' => 7,
            'completed_batches' => 45,
            'pending_quality_checks' => 3,
            'approved_batches' => 42,
            'rejected_batches' => 1,
            'current_inventory' => '128,450 units',
            'low_stock_products' => 2,
            'near_expiry_batches' => 4,
            'expired_batches' => 0,
            'pending_distributor_orders' => 6,
            'shipments_in_transit' => 5,
            'delivered_shipments' => 68,
            'recall_alerts' => 0,
            'verification_requests' => 342,
        ];

        // Low stock products alert list
        $lowStockItems = [
            ['name' => 'Amoxicillin 500mg (Capsules)', 'sku' => 'MED-AMX-500', 'current_stock' => 320, 'min_threshold' => 1000, 'status' => 'Critical Low'],
            ['name' => 'Paracetamol 650mg (Oral Suspension)', 'sku' => 'MED-PCM-650', 'current_stock' => 480, 'min_threshold' => 1200, 'status' => 'Reorder Soon'],
        ];

        // Near-expiry batches
        $nearExpiryBatches = [
            ['batch_no' => 'BAT-2025-089A', 'product' => 'Azithromycin 250mg', 'quantity' => '2,500 units', 'expiry_date' => '2026-10-15', 'days_left' => 37],
            ['batch_no' => 'BAT-2025-112B', 'product' => 'Cefixime 200mg', 'quantity' => '1,800 units', 'expiry_date' => '2026-10-30', 'days_left' => 52],
            ['batch_no' => 'BAT-2025-144C', 'product' => 'Metformin 500mg', 'quantity' => '4,000 units', 'expiry_date' => '2026-11-12', 'days_left' => 65],
            ['batch_no' => 'BAT-2025-190A', 'product' => 'Pantoprazole 40mg', 'quantity' => '3,200 units', 'expiry_date' => '2026-11-28', 'days_left' => 81],
        ];

        // Recent operational activities
        $recentActivities = [
            [
                'type' => 'batch_produced',
                'title' => 'Batch Production Completed',
                'description' => 'Batch #BAT-2026-044 (Paracetamol 500mg, 10,000 units) moved to QA Inspection.',
                'time' => '15 mins ago',
                'badge' => 'Production',
                'badge_color' => 'primary',
                'icon' => 'bi-gear-wide-connected'
            ],
            [
                'type' => 'qc_approved',
                'title' => 'Quality Control Certificate Approved',
                'description' => 'Batch #BAT-2026-041 passed HPLC Assay & Dissolution QA standards.',
                'time' => '1 hour ago',
                'badge' => 'Quality Pass',
                'badge_color' => 'success',
                'icon' => 'bi-check-circle-fill'
            ],
            [
                'type' => 'order_received',
                'title' => 'New Distributor Order Received',
                'description' => 'Global Med Logistics requested 5,000 units of Amoxicillin 500mg.',
                'time' => '3 hours ago',
                'badge' => 'Order #ORD-9821',
                'badge_color' => 'warning',
                'icon' => 'bi-bag-check-fill'
            ],
            [
                'type' => 'shipment_dispatched',
                'title' => 'Shipment Dispatched & In Transit',
                'description' => 'Consignment #TRK-88190 departed facility bound for Apex Distribution Hub.',
                'time' => '6 hours ago',
                'badge' => 'In Transit',
                'badge_color' => 'info',
                'icon' => 'bi-truck'
            ],
            [
                'type' => 'verification_check',
                'title' => 'Barcode / Verification Spike Logged',
                'description' => '42 retail pharmacy verifications logged with 100% genuine validation.',
                'time' => 'Yesterday',
                'badge' => 'Verification',
                'badge_color' => 'teal',
                'icon' => 'bi-qr-code-scan'
            ],
        ];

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
