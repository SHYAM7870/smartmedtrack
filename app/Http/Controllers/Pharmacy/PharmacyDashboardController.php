<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DistributorProfile;
use App\Models\PharmacyInventory;
use App\Models\PharmacyOrder;
use App\Models\PharmacySale;
use App\Models\Recall;
use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyDashboardController extends Controller
{
    /**
     * Pharmacy Command Center & Clinical Dispensary Dashboard Overview
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Core Inventory Metrics
        $inventoryQuery = PharmacyInventory::where('user_id', $user->id);
        $allInventory = $inventoryQuery->get();

        $totalMedicines = $allInventory->count();
        $totalStockUnits = (int) $allInventory->sum('current_stock');
        $lowStockCount = $allInventory->filter->is_low_stock->count();
        $outOfStockCount = $allInventory->filter->is_out_of_stock->count();
        $expiringSoonCount = $allInventory->filter->is_near_expiry->count();
        $expiredCount = $allInventory->filter->is_expired->count();

        // 2. Orders & Shipments Metrics
        $pendingOrdersCount = PharmacyOrder::where('pharmacy_user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'processing'])
            ->count();

        $incomingShipmentsCount = Shipment::where('receiver_id', $user->id)
            ->whereIn('receiving_status', ['pending', 'verified_quantity'])
            ->count();

        // 3. Sales & Financial Metrics
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();

        $todaySalesAmount = (float) PharmacySale::where('user_id', $user->id)
            ->whereBetween('dispensed_at', [$todayStart, $todayEnd])
            ->sum('total_amount');

        $todaySalesCount = PharmacySale::where('user_id', $user->id)
            ->whereBetween('dispensed_at', [$todayStart, $todayEnd])
            ->count();

        $totalRevenueAllTime = (float) PharmacySale::where('user_id', $user->id)->sum('total_amount');

        // 4. Data Lists for Dashboard Widgets
        // Recent purchase orders placed to distributors
        $recentOrders = PharmacyOrder::with(['distributor'])
            ->where('pharmacy_user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Incoming shipments dispatched from distributors
        $incomingShipments = Shipment::with(['sender', 'batch.product'])
            ->where(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)
                  ->orWhere('pharmacy_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Expiry monitoring items (near expiry or expired)
        $nearExpiryItems = $allInventory->filter(function ($item) {
            return $item->expiry_date && ($item->is_near_expiry || $item->is_expired);
        })->sortBy('expiry_date')->take(6);

        // Recent retail sales / dispensings
        $recentSales = PharmacySale::with(['items'])
            ->where('user_id', $user->id)
            ->orderBy('dispensed_at', 'desc')
            ->take(5)
            ->get();

        // Active safety recalls affecting current stock
        $activeRecallsCount = Recall::where('status', 'active')->count();

        $kpis = [
            'total_medicines' => $totalMedicines,
            'total_stock_units' => $totalStockUnits,
            'low_stock_items' => $lowStockCount,
            'out_of_stock_items' => $outOfStockCount,
            'expiring_soon' => $expiringSoonCount,
            'expired_items' => $expiredCount,
            'pending_orders' => $pendingOrdersCount,
            'incoming_shipments' => $incomingShipmentsCount,
            'today_sales' => $todaySalesAmount,
            'today_sales_count' => $todaySalesCount,
            'total_revenue' => $totalRevenueAllTime,
            'active_recalls' => $activeRecallsCount,
        ];

        $profile = $user->distributorProfile;
        $totalMedicinesCount = $totalMedicines;
        $availableStockUnits = $totalStockUnits;
        $expiringItems = $nearExpiryItems;
        $todaySalesTotal = $todaySalesAmount;

        return view('pharmacy.dashboard', compact(
            'user',
            'profile',
            'kpis',
            'totalMedicinesCount',
            'availableStockUnits',
            'lowStockCount',
            'expiringSoonCount',
            'pendingOrdersCount',
            'todaySalesTotal',
            'recentOrders',
            'incomingShipments',
            'expiringItems',
            'nearExpiryItems',
            'recentSales'
        ));
    }

    /**
     * Pharmacy Organization & Regulatory Profile
     */
    public function profile()
    {
        $user = Auth::user();
        $profile = $user->distributorProfile ?? DistributorProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'organization_name' => $user->organization_name ?: $user->name . ' Pharmacy',
                'organization_type' => 'pharmacy',
                'license_number' => 'PHARM-' . strtoupper(substr(md5($user->id . 'lic'), 0, 8)),
                'city' => 'Metropolis',
                'state' => 'NY',
                'address' => '742 Healthcare Boulevard',
                'pin_code' => '10001',
            ]
        );

        return view('pharmacy.profile', compact('profile', 'user'));
    }

    /**
     * Update Pharmacy Profile details
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'organization_name' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'license_number' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'tax_gst_number' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'string', 'max:20'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'contact_number' => ['nullable', 'string', 'max:25'],
            'phone_number' => ['nullable', 'string', 'max:25'],
            'official_email' => ['nullable', 'email', 'max:255'],
            'authorized_person' => ['nullable', 'string', 'max:255'],
            'pharmacist_in_charge' => ['nullable', 'string', 'max:255'],
            'cold_storage_capacity' => ['nullable', 'string', 'max:100'],
            'certifications' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
        ]);

        $orgName = $request->input('organization_name') ?: $request->input('company_name') ?: $user->name;
        $licenseNum = $request->input('license_number') ?: 'PHARM-LIC-VALID';
        $contactNum = $request->input('contact_number') ?: $request->input('phone_number') ?: $user->phone;
        $pinCode = $request->input('pin_code') ?: $request->input('postal_code') ?: '10001';
        $authPerson = $request->input('authorized_person') ?: $request->input('pharmacist_in_charge') ?: $user->name;

        $data = [
            'organization_name' => $orgName,
            'organization_type' => 'pharmacy',
            'license_number' => $licenseNum,
            'registration_number' => $request->input('registration_number'),
            'tax_gst_number' => $request->input('tax_gst_number'),
            'address' => $request->input('address', '742 Healthcare Boulevard'),
            'city' => $request->input('city', 'Metropolis'),
            'state' => $request->input('state', 'NY'),
            'pin_code' => $pinCode,
            'contact_number' => $contactNum,
            'official_email' => $request->input('official_email', $user->email),
            'authorized_person' => $authPerson,
            'cold_storage_capacity' => $request->input('cold_storage_capacity', 'Standard Refrigerated (2-8 C)'),
            'certifications' => $request->input('certifications', 'Good Dispensing Practice (GDP)'),
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('pharmacy_logos', 'public');
        }

        if ($request->hasFile('document_file')) {
            $data['documents'] = $request->file('document_file')->store('pharmacy_documents', 'public');
        }

        $profile = DistributorProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Company Profile Updated',
            'category' => 'profile',
            'details' => [
                'organization_name' => $profile->organization_name,
                'license_number' => $profile->license_number,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Pharmacy profile and regulatory licensing information updated successfully.');
    }
}
