<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\DistributorProfile;
use App\Models\PharmacyOrder;
use App\Models\Recall;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('distributorProfile');

        $metrics = [
            'incoming_shipments' => Shipment::where('receiver_id', $user->id)->where('receiving_status', 'pending')->count(),
            'warehouse_stock_units' => DistributorInventory::where('user_id', $user->id)->sum('current_stock'),
            'total_skus' => DistributorInventory::where('user_id', $user->id)->count(),
            'pending_orders' => PharmacyOrder::where('distributor_id', $user->id)->where('status', 'pending')->count(),
            'outbound_in_transit' => Shipment::where('sender_id', $user->id)->where('status', 'in_transit')->count(),
            'active_recalls' => Recall::whereIn('status', ['initiated', 'in_progress', 'quarantine_review'])->count(),
            'low_stock_count' => DistributorInventory::where('user_id', $user->id)->whereRaw('current_stock <= reorder_level')->count(),
        ];

        $recentIncoming = Shipment::where('receiver_id', $user->id)->latest()->take(5)->get();
        $recentOrders = PharmacyOrder::where('distributor_id', $user->id)->latest()->take(5)->get();
        $recentAuditLogs = AuditLog::where('user_id', $user->id)->latest()->take(5)->get();

        return view('distributor.dashboard', compact('user', 'metrics', 'recentIncoming', 'recentOrders', 'recentAuditLogs'));
    }


    public function companyProfile()
    {
        $user = Auth::user()->load('distributorProfile');
        $profile = $user->distributorProfile;

        if (!$profile) {
            $profile = DistributorProfile::create([
                'user_id' => $user->id,
                'organization_name' => $user->name,
                'organization_type' => 'distributor',
                'license_number' => 'DIST-' . strtoupper(substr(md5($user->id . time()), 0, 6)),
                'registration_number' => 'REG-' . rand(10000, 99999),
                'address' => 'Not Provided',
                'city' => 'Not Provided',
                'state' => 'Not Provided',
                'pin_code' => '000000',
                'official_email' => $user->email,
                'contact_number' => $user->phone ?? 'Not Provided',
            ]);
        }

        return view('distributor.profile', compact('user', 'profile'));
    }

    public function updateCompanyProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'organization_type' => ['required', 'in:distributor,pharmacy'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'license_number' => ['required', 'string', 'max:255'],
            'gdp_license' => ['nullable', 'string', 'max:255'],
            'tax_gst_number' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'warehouse_location' => ['nullable', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'max:20'],
            'contact_number' => ['nullable', 'string', 'max:25'],
            'official_email' => ['nullable', 'email', 'max:255'],
            'authorized_person' => ['nullable', 'string', 'max:255'],
            'cold_storage_capacity' => ['nullable', 'string', 'max:100'],
            'certifications' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
        ]);

        $data = [
            'organization_name' => $validated['organization_name'],
            'organization_type' => $validated['organization_type'],
            'registration_number' => $validated['registration_number'] ?? null,
            'license_number' => $validated['license_number'],
            'gdp_license' => $validated['gdp_license'] ?? null,
            'tax_gst_number' => $validated['tax_gst_number'] ?? null,
            'address' => $validated['address'],
            'warehouse_location' => $validated['warehouse_location'] ?? null,
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pin_code' => $validated['pin_code'],
            'contact_number' => $validated['contact_number'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'authorized_person' => $validated['authorized_person'] ?? null,
            'cold_storage_capacity' => $validated['cold_storage_capacity'] ?? null,
            'certifications' => $validated['certifications'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('distributor_logos', 'public');
        }

        if ($request->hasFile('document_file')) {
            $data['documents'] = $request->file('document_file')->store('distributor_documents', 'public');
        }

        $profile = DistributorProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Distributor Company Profile Updated',
            'category' => 'profile',
            'details' => [
                'organization_name' => $profile->organization_name,
                'license_number' => $profile->license_number,
                'organization_type' => $profile->organization_type,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success_message', 'Organization company profile updated successfully.');
    }
}
