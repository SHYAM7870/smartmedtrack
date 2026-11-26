<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminAnalyticsService;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Shipment;
use App\Models\User;
use App\Models\VerificationLog;
use App\Models\OrganizationVerification;
use App\Models\Investigation;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index(Request $request, AdminAnalyticsService $analyticsService)
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($analyticsService->getFullAnalytics($request));
        }

        $analytics = $analyticsService->getFullAnalytics($request);
        $filterRange = $analytics['range'];
        $kpiCards = $analytics['kpis'];
        $graphs = $analytics['graphs'];
        $totalManufacturers = User::where(function ($q) {
            $q->where('role', 'manufacturer')
              ->orWhereHas('manufacturerProfile');
        })->where('role', '!=', 'admin')->count();
        
        $totalDistributors = User::where(function ($q) {
            $q->where('role', 'distributor')
              ->orWhere(function ($sub) {
                  $sub->where('role', 'distributor_pharmacy')
                      ->where(function ($dp) {
                          $dp->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'distributor'))
                             ->orWhereDoesntHave('distributorProfile');
                      });
              });
        })->where('role', '!=', 'admin')->count();

        $totalPharmacies = User::where(function ($q) {
            $q->where('role', 'pharmacy')
              ->orWhere(function ($sub) {
                  $sub->where('role', 'distributor_pharmacy')
                      ->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'pharmacy'));
              });
        })->where('role', '!=', 'admin')->count();

        $pendingRegistrations = User::where('status', 'pending')->where('role', '!=', 'admin')->count();
        $verifiedOrganizations = User::whereIn('status', ['approved', 'verified'])->where('role', '!=', 'admin')->count();
        $suspendedOrganizations = User::where('status', 'suspended')->where('role', '!=', 'admin')->count();
        $totalUsers = User::count();

        $totalProducts = Product::count();
        $totalBatches = ProductBatch::count();
        $activeShipments = Shipment::where('status', 'in_transit')->count();
        $recalledBatches = ProductBatch::where('status', 'recalled')->count();
        $expiredBatches = ProductBatch::where('status', 'expired')
            ->orWhere('expiry_date', '<', Carbon::now())
            ->count();

        $suspiciousVerifications = VerificationLog::whereIn('result', ['counterfeit', 'suspicious', 'recalled'])
            ->where('resolved', false)
            ->count();

        $pendingUsers = User::with(['manufacturerProfile', 'distributorProfile'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $recentBatches = ProductBatch::with(['product', 'manufacturer'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $activeShipmentsList = Shipment::with(['sender', 'receiver'])
            ->where('status', 'in_transit')
            ->orderBy('dispatched_at', 'desc')
            ->limit(5)
            ->get();

        $suspiciousLogs = VerificationLog::with('batch.product')
            ->whereIn('result', ['counterfeit', 'suspicious', 'recalled'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentActivities = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentLogs = $recentActivities;
        $recentComplaints = VerificationLog::with('batch.product')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalManufacturers',
            'totalDistributors',
            'totalPharmacies',
            'pendingRegistrations',
            'verifiedOrganizations',
            'suspendedOrganizations',
            'totalUsers',
            'totalProducts',
            'totalBatches',
            'activeShipments',
            'recalledBatches',
            'expiredBatches',
            'suspiciousVerifications',
            'pendingUsers',
            'recentBatches',
            'activeShipmentsList',
            'suspiciousLogs',
            'recentActivities',
            'recentLogs',
            'recentComplaints',
            'analytics',
            'filterRange',
            'kpiCards',
            'graphs'
        ));
    }

    /**
     * Dedicated JSON endpoint for AJAX analytics queries.
     */
    public function analyticsData(Request $request, AdminAnalyticsService $analyticsService)
    {
        return response()->json($analyticsService->getFullAnalytics($request));
    }

    /**
     * Comprehensive Organizations Management Hub.
     */
    public function organizations(Request $request)
    {
        $query = User::with(['manufacturerProfile', 'distributorProfile', 'products'])
            ->where('role', '!=', 'admin');

        if ($request->filled('type')) {
            if ($request->type === 'manufacturer') {
                $query->where(function ($q) {
                    $q->where('role', 'manufacturer')
                      ->orWhereHas('manufacturerProfile');
                });
            } elseif ($request->type === 'distributor') {
                $query->where(function ($q) {
                    $q->where('role', 'distributor')
                      ->orWhere(function ($sub) {
                          $sub->where('role', 'distributor_pharmacy')
                              ->where(function ($dp) {
                                  $dp->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'distributor'))
                                     ->orWhereDoesntHave('distributorProfile');
                              });
                      });
                });
            } elseif ($request->type === 'pharmacy') {
                $query->where(function ($q) {
                    $q->where('role', 'pharmacy')
                      ->orWhere(function ($sub) {
                          $sub->where('role', 'distributor_pharmacy')
                              ->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'pharmacy'));
                      });
                });
            }
        }

        if ($request->filled('status')) {
            if ($request->status === 'verified' || $request->status === 'approved') {
                $query->whereIn('status', ['approved', 'verified']);
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhereHas('manufacturerProfile', function ($mq) use ($s) {
                        $mq->where('company_name', 'like', "%{$s}%")
                           ->orWhere('license_number', 'like', "%{$s}%")
                           ->orWhere('registration_number', 'like', "%{$s}%");
                    })
                    ->orWhereHas('distributorProfile', function ($dq) use ($s) {
                        $dq->where('organization_name', 'like', "%{$s}%")
                           ->orWhere('license_number', 'like', "%{$s}%");
                    });
            });
        }

        $organizations = $query->orderBy('created_at', 'desc')->get();

        $mfgCount = User::where(function ($q) {
            $q->where('role', 'manufacturer')
              ->orWhereHas('manufacturerProfile');
        })->where('role', '!=', 'admin')->count();

        $distCount = User::where(function ($q) {
            $q->where('role', 'distributor')
              ->orWhere(function ($sub) {
                  $sub->where('role', 'distributor_pharmacy')
                      ->where(function ($dp) {
                          $dp->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'distributor'))
                             ->orWhereDoesntHave('distributorProfile');
                      });
              });
        })->where('role', '!=', 'admin')->count();

        $pharmCount = User::where(function ($q) {
            $q->where('role', 'pharmacy')
              ->orWhere(function ($sub) {
                  $sub->where('role', 'distributor_pharmacy')
                      ->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'pharmacy'));
              });
        })->where('role', '!=', 'admin')->count();
        
        $pendingOrgCount = User::where('role', '!=', 'admin')->where('status', 'pending')->count();
        $underReviewOrgCount = User::where('role', '!=', 'admin')->where('status', 'under_review')->count();
        $verifiedOrgCount = User::where('role', '!=', 'admin')->whereIn('status', ['approved', 'verified'])->count();
        $rejectedOrgCount = User::where('role', '!=', 'admin')->where('status', 'rejected')->count();
        $suspendedOrgCount = User::where('role', '!=', 'admin')->where('status', 'suspended')->count();
        $expiredOrgCount = User::where('role', '!=', 'admin')->where('status', 'expired')->count();

        return view('admin.organizations', compact(
            'organizations',
            'mfgCount',
            'distCount',
            'pharmCount',
            'pendingOrgCount',
            'underReviewOrgCount',
            'verifiedOrgCount',
            'rejectedOrgCount',
            'suspendedOrgCount',
            'expiredOrgCount'
        ));
    }

    /**
     * Organization Detailed Dossier & Document Inspection.
     */
    public function showOrganization($id)
    {
        $org = User::with(['manufacturerProfile', 'distributorProfile', 'products'])->findOrFail($id);

        $activityHistory = AuditLog::where('user_id', $org->id)
            ->orWhere(function ($q) use ($org) {
                $q->where('entity_type', 'User')->where('entity_id', $org->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(25)
            ->get();

        $batches = ProductBatch::with('product')->where('user_id', $org->id)->orderBy('created_at', 'desc')->get();
        $shipments = Shipment::where('sender_id', $org->id)->orWhere('receiver_id', $org->id)->orderBy('created_at', 'desc')->get();

        return view('admin.organization-details', compact('org', 'activityHistory', 'batches', 'shipments'));
    }

    public function manufacturers(Request $request)
    {
        $request->merge(['type' => 'manufacturer']);
        return $this->organizations($request);
    }

    public function distributors(Request $request)
    {
        $request->merge(['type' => 'distributor']);
        return $this->organizations($request);
    }

    public function pharmacies(Request $request)
    {
        $request->merge(['type' => 'pharmacy']);
        return $this->organizations($request);
    }

    /**
     * Manage all organizations and users.
     */
    public function users(Request $request)
    {
        $query = User::with(['manufacturerProfile', 'distributorProfile']);

        if ($request->filled('role')) {
            if ($request->role === 'manufacturer') {
                $query->where(function ($q) {
                    $q->where('role', 'manufacturer')->orWhereHas('manufacturerProfile');
                });
            } elseif ($request->role === 'distributor') {
                $query->where(function ($q) {
                    $q->where('role', 'distributor')
                      ->orWhere(function ($sub) {
                          $sub->where('role', 'distributor_pharmacy')
                              ->where(function ($dp) {
                                  $dp->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'distributor'))
                                     ->orWhereDoesntHave('distributorProfile');
                              });
                      });
                });
            } elseif ($request->role === 'pharmacy') {
                $query->where(function ($q) {
                    $q->where('role', 'pharmacy')
                      ->orWhere(function ($sub) {
                          $sub->where('role', 'distributor_pharmacy')
                              ->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'pharmacy'));
                      });
                });
            } elseif ($request->role === 'admin') {
                $query->whereIn('role', ['admin', 'authority']);
            } else {
                $query->where('role', $request->role);
            }
        }

        if ($request->filled('status')) {
            if ($request->status === 'approved' || $request->status === 'verified') {
                $query->whereIn('status', ['approved', 'verified']);
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhereHas('manufacturerProfile', function ($mq) use ($s) {
                        $mq->where('company_name', 'like', "%{$s}%")
                           ->orWhere('license_number', 'like', "%{$s}%");
                    })
                    ->orWhereHas('distributorProfile', function ($dq) use ($s) {
                        $dq->where('organization_name', 'like', "%{$s}%")
                           ->orWhere('license_number', 'like', "%{$s}%");
                    });
            });
        }

        $users = $query->orderBy('created_at', 'desc')->get();
        $pageTitle = 'Authorized Organizations & Users Registry';
        $currentFilter = $request->role ?? 'all';

        $totalUsersCount = User::count();
        $approvedCount = User::whereIn('status', ['approved', 'verified'])->count();
        $pendingCount = User::where('status', 'pending')->count();
        $suspendedCount = User::where('status', 'suspended')->count();
        $deactivatedCount = User::where('status', 'deactivated')->count();

        return view('admin.users', compact(
            'users', 
            'pageTitle', 
            'currentFilter',
            'totalUsersCount',
            'approvedCount',
            'pendingCount',
            'suspendedCount',
            'deactivatedCount'
        ));
    }

    public function showUser($id)
    {
        return $this->showOrganization($id);
    }

    public function updateOrganizationStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,under_review,verified,approved,rejected,suspended,deactivated,expired',
            'reason' => 'nullable|string|max:1000',
        ]);

        $user = User::findOrFail($id);
        $oldStatus = strtoupper(str_replace('_', ' ', $user->status));
        $newStatusKey = $request->status;
        $newStatusLabel = strtoupper(str_replace('_', ' ', $newStatusKey));

        $user->update(['status' => $newStatusKey]);

        $reasonText = $request->reason ? " Notes: {$request->reason}" : "";

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ORGANIZATION_STATUS_UPDATED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Changed status for organization {$user->organization_name} ({$user->email}) from [{$oldStatus}] to [{$newStatusLabel}].{$reasonText}",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "Organization {$user->organization_name} status updated to {$newStatusLabel}.");
    }

    public function updateUserStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,under_review,verified,approved,rejected,suspended,deactivated,expired',
            'reason' => 'nullable|string|max:1000',
        ]);

        $user = User::findOrFail($id);
        $oldStatus = strtoupper(str_replace('_', ' ', $user->status));
        $newStatusKey = $request->status;
        $newStatusLabel = strtoupper(str_replace('_', ' ', $newStatusKey));

        $user->update(['status' => $newStatusKey]);

        $reasonText = $request->reason ? " Notes: {$request->reason}" : "";

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_STATUS_UPDATED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Changed status for user account {$user->name} ({$user->email}) from [{$oldStatus}] to [{$newStatusLabel}].{$reasonText}",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "User account {$user->name} status updated to {$newStatusLabel}.");
    }

    public function activate(Request $request, $id)
    {
        return $this->approve($request, $id);
    }

    public function approve(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'approved']);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ORGANIZATION_APPROVED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Approved organization license and issued active platform credentials for {$user->name} ({$user->organization_name}).",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "Organization {$user->organization_name} has been verified and approved.");
    }

    public function reject(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'rejected']);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ORGANIZATION_REJECTED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Rejected registration application for organization {$user->organization_name}.",
            'ip_address' => $request->ip()
        ]);

        return back()->with('info_message', "Application for {$user->organization_name} has been rejected.");
    }

    public function suspend(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'suspended']);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ORGANIZATION_SUSPENDED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Suspended platform authorization and batch operations for {$user->organization_name}.",
            'ip_address' => $request->ip()
        ]);

        return back()->with('info_message', "Organization {$user->organization_name} is now suspended.");
    }

    public function reactivate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'verified']);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ORGANIZATION_REACTIVATED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Reactivated organization licensing and restored full supply chain access for {$user->organization_name}.",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "Organization {$user->organization_name} has been reactivated.");
    }

    public function deactivate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'deactivated']);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ORGANIZATION_DEACTIVATED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Deactivated organization account for {$user->organization_name}.",
            'ip_address' => $request->ip()
        ]);

        return back()->with('info_message', "Organization {$user->organization_name} has been deactivated.");
    }

    public function resetAccess(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $tempPassword = 'SMT-' . Str::upper(Str::random(4)) . '-' . rand(1000, 9999) . '!';
        
        $user->update([
            'password' => Hash::make($tempPassword)
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ACCOUNT_ACCESS_RESET',
            'category' => 'security',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Generated temporary security password for {$user->name} ({$user->email}).",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "Access reset for {$user->name}. Temporary credentials: [ Email: {$user->email} | Temp Password: {$tempPassword} ]. Please securely share this with the user.");
    }

    public function deleteUser(Request $request, $id)
    {
        if ((int)$id === (int)Auth::id()) {
            return back()->with('info_message', "Action prohibited: You cannot delete your own active administrator account.");
        }

        $user = User::findOrFail($id);
        $userName = $user->name;
        $userEmail = $user->email;
        $userRole = $user->role;

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_ACCOUNT_DELETED',
            'category' => 'organization',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Permanently deleted user account for {$userName} ({$userEmail}, Role: {$userRole}).",
            'ip_address' => $request->ip()
        ]);

        $user->delete();

        return redirect()->route('admin.users')->with('success_message', "User account for {$userName} ({$userEmail}) has been permanently deleted.");
    }

    public function medicines(Request $request)
    {
        $query = Product::with([
            'manufacturer.manufacturerProfile',
            'batches' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }
        ])
        ->withCount('batches')
        ->withSum('batches as total_produced_units', 'quantity');

        // Filter by manufacturer ID
        if ($request->filled('manufacturer_id')) {
            $query->where('user_id', $request->manufacturer_id);
        }

        // Filter by dosage form
        if ($request->filled('dosage_form')) {
            $query->where('dosage_form', $request->dosage_form);
        }

        // Filter by therapeutic category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by legal classification (Rx, OTC, Controlled)
        if ($request->filled('classification')) {
            $query->where('classification', $request->classification);
        }

        // Filter by regulatory / catalog status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by product name, generic, brand, regulatory numbers, or manufacturer
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('product_name', 'like', "%{$s}%")
                  ->orWhere('generic_name', 'like', "%{$s}%")
                  ->orWhere('brand_name', 'like', "%{$s}%")
                  ->orWhere('regulatory_approval_number', 'like', "%{$s}%")
                  ->orWhere('registration_number', 'like', "%{$s}%")
                  ->orWhere('manufacturer_name', 'like', "%{$s}%")
                  ->orWhereHas('manufacturer', function ($mq) use ($s) {
                      $mq->where('name', 'like', "%{$s}%")
                         ->orWhere('email', 'like', "%{$s}%")
                         ->orWhereHas('manufacturerProfile', function ($mpq) use ($s) {
                             $mpq->where('company_name', 'like', "%{$s}%");
                         });
                  });
            });
        }

        // Paginate products with query string preserved
        $products = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        $medicines = $products;

        // KPI Summary Counters
        $totalProducts = Product::count();
        $totalMedicines = $totalProducts;
        $activeProducts = Product::where('status', 'active')->count();
        $activeMedicines = $activeProducts;
        $totalBatches = ProductBatch::count();
        $recalledBatches = ProductBatch::where('status', 'recalled')->count();

        // Manufacturers for dropdown filter
        $manufacturers = User::where(function ($q) {
            $q->where('role', 'manufacturer')->orWhereHas('manufacturerProfile');
        })->where('role', '!=', 'admin')->with('manufacturerProfile')->orderBy('name')->get();

        $totalManufacturers = $manufacturers->count();

        // Dynamic distinct lists for dropdown filters
        $categories = Product::distinct()->pluck('category')->filter()->values();
        $dosageForms = Product::distinct()->pluck('dosage_form')->filter()->values();
        $classifications = Product::distinct()->pluck('classification')->filter()->values();

        return view('admin.medicines', compact(
            'products',
            'medicines',
            'totalProducts',
            'totalMedicines',
            'activeProducts',
            'activeMedicines',
            'totalBatches',
            'recalledBatches',
            'totalManufacturers',
            'manufacturers',
            'categories',
            'dosageForms',
            'classifications'
        ));
    }

    public function showMedicine($id)
    {
        $product = Product::with(['manufacturer.manufacturerProfile', 'batches'])->withCount('batches')->findOrFail($id);
        return redirect()->route('admin.medicines', ['search' => $product->product_name]);
    }

    public function batches(Request $request)
    {
        $query = ProductBatch::with(['product', 'manufacturer']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('batch_number', 'like', "%{$s}%")
                    ->orWhere('gtin', 'like', "%{$s}%")
                    ->orWhereHas('product', fn($pq) => $pq->where('product_name', 'like', "%{$s}%"));
            });
        }

        $batches = $query->orderBy('created_at', 'desc')->get();
        $totalActive = ProductBatch::where('status', 'active')->count();
        $totalRecalled = ProductBatch::where('status', 'recalled')->count();
        $totalExpired = ProductBatch::where('status', 'expired')->orWhere('expiry_date', '<', Carbon::now())->count();

        return view('admin.batches', compact('batches', 'totalActive', 'totalRecalled', 'totalExpired'));
    }

    public function recallBatch(Request $request, $id)
    {
        $request->validate([
            'recall_reason' => 'required|string|min:5'
        ]);

        $batch = ProductBatch::findOrFail($id);
        $batch->update([
            'status' => 'recalled',
            'recall_reason' => $request->recall_reason,
            'recalled_at' => Carbon::now()
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'BATCH_RECALL_ISSUED',
            'category' => 'batch',
            'entity_type' => 'ProductBatch',
            'entity_id' => $batch->id,
            'details' => "Regulatory recall initiated for batch {$batch->batch_number}. Reason: {$request->recall_reason}",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "Emergency regulatory recall issued for Batch {$batch->batch_number}. Downstream supply chain alert broadcasted.");
    }

    public function liftRecall(Request $request, $id)
    {
        $batch = ProductBatch::findOrFail($id);
        $batch->update([
            'status' => 'active',
            'recall_reason' => null,
            'recalled_at' => null
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'BATCH_RECALL_LIFTED',
            'category' => 'batch',
            'entity_type' => 'ProductBatch',
            'entity_id' => $batch->id,
            'details' => "Recall lifted for batch {$batch->batch_number} following re-inspection clearance.",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "Recall lifted for Batch {$batch->batch_number}. Batch returned to active circulation.");
    }

    public function shipments(Request $request)
    {
        $query = Shipment::with(['sender', 'receiver', 'batch.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->orderBy('created_at', 'desc')->get();
        $inTransitCount = Shipment::where('status', 'in_transit')->count();
        $deliveredCount = Shipment::where('status', 'delivered')->count();
        $heldCount = Shipment::where('status', 'held_customs')->count();

        return view('admin.shipments', compact('shipments', 'inTransitCount', 'deliveredCount', 'heldCount'));
    }

    public function verifications(Request $request)
    {
        $query = VerificationLog::with(['batch.product', 'resolver']);

        if ($request->filled('result')) {
            $query->where('result', $request->result);
        }

        $logs = $query->orderBy('created_at', 'desc')->get();
        $counterfeitCount = VerificationLog::where('result', 'counterfeit')->where('resolved', false)->count();
        $suspiciousCount = VerificationLog::where('result', 'suspicious')->where('resolved', false)->count();
        $genuineCount = VerificationLog::where('result', 'genuine')->count();

        return view('admin.verifications', compact('logs', 'counterfeitCount', 'suspiciousCount', 'genuineCount'));
    }

    public function resolveVerification(Request $request, $id)
    {
        $log = VerificationLog::findOrFail($id);
        $log->update([
            'resolved' => true,
            'resolved_by' => Auth::id()
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'VERIFICATION_ALERT_RESOLVED',
            'category' => 'security',
            'entity_type' => 'VerificationLog',
            'entity_id' => $log->id,
            'details' => "Marked verification alert for serial {$log->serial_number} as investigated and resolved.",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success_message', "Verification security alert for {$log->serial_number} resolved.");
    }

    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('action', 'like', "%{$s}%")
                  ->orWhere('details', 'like', "%{$s}%")
                  ->orWhere('ip_address', 'like', "%{$s}%")
                  ->orWhereHas('user', function($uq) use ($s) {
                      $uq->where('name', 'like', "%{$s}%")
                         ->orWhere('email', 'like', "%{$s}%");
                  });
            });
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.audit-logs', compact('logs'));
    }

    // ──────────────────────────────────────────────────────────────────────
    // ORGANIZATION VERIFICATION WORKFLOW
    // ──────────────────────────────────────────────────────────────────────

    /**
     * Show the Verification Checklist for an organization.
     */
    public function verifyOrganization($id)
    {
        $org = User::with(['manufacturerProfile', 'distributorProfile', 'products'])->findOrFail($id);

        // Get existing or create a fresh verification record
        $verification = OrganizationVerification::firstOrNew(['organization_id' => $org->id]);

        $auditTrail = AuditLog::where('entity_type', 'User')
            ->where('entity_id', $org->id)
            ->orderBy('created_at', 'desc')
            ->limit(15)
            ->get();

        return view('admin.verify-organization', compact('org', 'verification', 'auditTrail'));
    }

    /**
     * Save verification checklist + issue final decision.
     */
    public function submitVerification(Request $request, $id)
    {
        $org = User::findOrFail($id);

        $request->validate([
            'verification_decision' => 'required|in:approved,verified,rejected,more_docs_requested,in_review,under_review,suspended,expired',
            'notes_general'         => 'nullable|string|max:2000',
            'notes_org_info'        => 'nullable|string|max:1000',
            'notes_license'         => 'nullable|string|max:1000',
            'notes_documents'       => 'nullable|string|max:1000',
            'rejection_reason'      => 'required_if:verification_decision,rejected|nullable|string|max:2000',
            'additional_docs_required' => 'required_if:verification_decision,more_docs_requested|nullable|string|max:2000',
            'license_expiry_date'   => 'nullable|date',
            'registration_cert_expiry' => 'nullable|date',
        ]);

        // Compute risk score from missed checks
        $checks = [
            'check_org_info'          => $request->boolean('check_org_info'),
            'check_license'           => $request->boolean('check_license'),
            'check_registration_cert' => $request->boolean('check_registration_cert'),
            'check_supporting_docs'   => $request->boolean('check_supporting_docs'),
            'check_validity_expiry'   => $request->boolean('check_validity_expiry'),
            'check_submitted_info'    => $request->boolean('check_submitted_info'),
        ];
        $completedChecks = collect($checks)->filter()->count();
        $riskScore = (int) round(((6 - $completedChecks) / 6) * 100);

        $verification = OrganizationVerification::updateOrCreate(
            ['organization_id' => $org->id],
            array_merge($checks, [
                'reviewed_by'              => Auth::id(),
                'license_expiry_date'      => $request->license_expiry_date,
                'registration_cert_expiry' => $request->registration_cert_expiry,
                'documents_authentic'      => $request->boolean('documents_authentic'),
                'notes_org_info'           => $request->notes_org_info,
                'notes_license'            => $request->notes_license,
                'notes_documents'          => $request->notes_documents,
                'notes_general'            => $request->notes_general,
                'verification_status'      => $request->verification_decision,
                'rejection_reason'         => $request->rejection_reason,
                'additional_docs_required' => $request->additional_docs_required,
                'risk_score'               => $riskScore,
                'reviewed_at'              => Carbon::now(),
            ])
        );

        // Update the user's overall status based on the decision
        $newStatus = match($request->verification_decision) {
            'approved', 'verified'  => 'verified',
            'rejected'              => 'rejected',
            'under_review', 'in_review' => 'under_review',
            'suspended'             => 'suspended',
            'expired'               => 'expired',
            'more_docs_requested'   => 'pending',
            default                 => $org->status,
        };
        $org->update(['status' => $newStatus]);

        $actionMap = [
            'approved'            => 'ORG_VERIFICATION_APPROVED',
            'verified'            => 'ORG_VERIFICATION_VERIFIED',
            'rejected'            => 'ORG_VERIFICATION_REJECTED',
            'more_docs_requested' => 'ORG_DOCS_REQUESTED',
            'in_review'           => 'ORG_VERIFICATION_IN_REVIEW',
            'under_review'        => 'ORG_VERIFICATION_UNDER_REVIEW',
            'suspended'           => 'ORG_VERIFICATION_SUSPENDED',
            'expired'             => 'ORG_VERIFICATION_EXPIRED',
        ];

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => $actionMap[$request->verification_decision] ?? 'ORG_VERIFICATION_UPDATED',
            'category'    => 'organization',
            'entity_type' => 'User',
            'entity_id'   => $org->id,
            'details'     => "Verification decision [{$request->verification_decision}] recorded for {$org->organization_name}. Risk score: {$riskScore}/100. Checks completed: {$completedChecks}/6.",
            'ip_address'  => $request->ip(),
        ]);

        $messages = [
            'approved'            => "✅ Organization {$org->organization_name} has been verified and approved.",
            'verified'            => "✅ Organization {$org->organization_name} status set to Verified.",
            'rejected'            => "❌ Organization {$org->organization_name} application has been rejected.",
            'more_docs_requested' => "📋 Additional documents requested from {$org->organization_name}.",
            'in_review'           => "🔍 Verification for {$org->organization_name} marked as Under Review.",
            'under_review'        => "🔍 Verification for {$org->organization_name} marked as Under Review.",
            'suspended'           => "⚠️ Organization {$org->organization_name} has been suspended.",
            'expired'             => "⌛ Organization {$org->organization_name} marked as Expired.",
        ];

        $msg = $messages[$request->verification_decision] ?? "Verification updated.";

        return redirect()->route('admin.organizations.verify', $org->id)
            ->with('success_message', $msg);
    }

    // ──────────────────────────────────────────────────────────────────────
    // INCIDENT INVESTIGATIONS (REQ #14)
    // ──────────────────────────────────────────────────────────────────────

    public function investigations(Request $request)
    {
        $query = Investigation::with(['batch.product', 'targetUser', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $investigations = $query->orderBy('created_at', 'desc')->get();
        $openCount = Investigation::where('status', 'open')->count();
        $underWayCount = Investigation::where('status', 'under_investigation')->count();
        $criticalCount = Investigation::where('priority', 'critical')->count();

        $batches = ProductBatch::with('product')->orderBy('created_at', 'desc')->limit(20)->get();
        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();

        return view('admin.investigations', compact(
            'investigations',
            'openCount',
            'underWayCount',
            'criticalCount',
            'batches',
            'users'
        ));
    }

    public function storeInvestigation(Request $request)
    {
        $request->validate([
            'title'                 => 'required|string|max:255',
            'description'           => 'required|string',
            'incident_type'         => 'required|string',
            'priority'              => 'required|in:critical,high,medium,low',
            'assigned_investigator' => 'nullable|string|max:255',
            'target_batch_id'       => 'nullable|exists:product_batches,id',
            'target_user_id'        => 'nullable|exists:users,id',
        ]);

        $caseNumber = 'INV-' . Carbon::now()->format('Y') . '-' . rand(1000, 9999);

        $inv = Investigation::create([
            'case_number'           => $caseNumber,
            'title'                 => $request->title,
            'description'           => $request->description,
            'incident_type'         => $request->incident_type,
            'priority'              => $request->priority,
            'status'                => 'open',
            'assigned_investigator' => $request->assigned_investigator,
            'target_batch_id'       => $request->target_batch_id,
            'target_user_id'        => $request->target_user_id,
            'created_by'            => Auth::id(),
        ]);

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'INVESTIGATION_CASE_CREATED',
            'category'    => 'compliance',
            'entity_type' => 'Investigation',
            'entity_id'   => $inv->id,
            'details'     => "Opened regulatory incident investigation {$caseNumber}: {$inv->title} (Priority: {$inv->priority}).",
            'ip_address'  => $request->ip(),
        ]);

        return back()->with('success_message', "Investigation case {$caseNumber} created successfully.");
    }

    public function updateInvestigationStatus(Request $request, $id)
    {
        $request->validate([
            'status'   => 'required|in:open,under_investigation,evidence_collected,resolved_cleared,escalated_to_recall',
            'findings' => 'nullable|string',
        ]);

        $inv = Investigation::findOrFail($id);
        $inv->update([
            'status'   => $request->status,
            'findings' => $request->findings ?? $inv->findings,
        ]);

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'INVESTIGATION_STATUS_UPDATED',
            'category'    => 'compliance',
            'entity_type' => 'Investigation',
            'entity_id'   => $inv->id,
            'details'     => "Investigation {$inv->case_number} status updated to [{$request->status}].",
            'ip_address'  => $request->ip(),
        ]);

        return back()->with('success_message', "Investigation case {$inv->case_number} updated to {$request->status}.");
    }

    // ──────────────────────────────────────────────────────────────────────
    // COMPREHENSIVE DATA EXPORTER & REPORTS (REQ #16)
    // ──────────────────────────────────────────────────────────────────────

    public function exportReport(Request $request)
    {
        $type = $request->get('type', 'organizations');
        $fileName = "SmartMedTrack_Report_" . Str::studly($type) . "_" . Carbon::now()->format('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($type) {
            $file = fopen('php://output', 'w');

            if ($type === 'organizations' || $type === 'users') {
                fputcsv($file, ['ID', 'Organization Name', 'Contact Name', 'Email', 'Role', 'Status', 'Created At']);
                $users = User::with(['manufacturerProfile', 'distributorProfile'])->get();
                foreach ($users as $u) {
                    fputcsv($file, [$u->id, $u->organization_name, $u->name, $u->email, $u->role, $u->status, $u->created_at]);
                }
            } elseif ($type === 'batches' || $type === 'recalls') {
                fputcsv($file, ['ID', 'Batch Number', 'GTIN', 'Product', 'Mfg Date', 'Expiry Date', 'Quantity', 'Status', 'Recall Reason']);
                $batches = ProductBatch::with(['product', 'manufacturer'])->get();
                foreach ($batches as $b) {
                    fputcsv($file, [$b->id, $b->batch_number, $b->gtin, $b->product->product_name ?? 'N/A', $b->manufacturing_date, $b->expiry_date, $b->quantity, $b->status, $b->recall_reason]);
                }
            } elseif ($type === 'shipments') {
                fputcsv($file, ['Tracking Number', 'Product Name', 'Quantity', 'Sender', 'Receiver', 'Origin', 'Destination', 'Status', 'Dispatched At']);
                $shipments = Shipment::with(['sender', 'receiver'])->get();
                foreach ($shipments as $s) {
                    fputcsv($file, [$s->tracking_number, $s->product_name, $s->quantity, $s->sender->organization_name ?? 'N/A', $s->receiver_name, $s->origin_address, $s->destination_address, $s->status, $s->dispatched_at]);
                }
            } elseif ($type === 'verifications') {
                fputcsv($file, ['ID', 'Serial Number', 'Product Name', 'Scanned By', 'Location', 'Result', 'Risk Score', 'Resolved', 'Created At']);
                $logs = VerificationLog::all();
                foreach ($logs as $l) {
                    fputcsv($file, [$l->id, $l->serial_number, $l->product_name, $l->scanned_by_type, $l->location_city, $l->result, $l->risk_score, $l->resolved ? 'Yes' : 'No', $l->created_at]);
                }
            } else {
                fputcsv($file, ['ID', 'User', 'Action', 'Category', 'Entity Type', 'Entity ID', 'Details', 'IP Address', 'Created At']);
                $logs = AuditLog::with('user')->get();
                foreach ($logs as $a) {
                    fputcsv($file, [$a->id, $a->user->name ?? 'System', $a->action, $a->category, $a->entity_type, $a->entity_id, $a->formatted_details, $a->ip_address, $a->created_at]);
                }
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * End-to-End Medicine & Supply Chain Traceability Tracking Hub (REQ #11).
     */
    public function traceability(Request $request)
    {
        $searchQuery = trim($request->get('search', ''));
        $foundBatch = null;
        $product = null;
        $shipments = collect();
        $verificationLogs = collect();
        $auditLogs = collect();
        $rawMaterials = collect();

        if ($searchQuery) {
            $foundBatch = ProductBatch::with(['product.manufacturer.manufacturerProfile', 'manufacturer'])
                ->where('batch_number', $searchQuery)
                ->orWhere('gtin', $searchQuery)
                ->orWhereHas('product', function ($q) use ($searchQuery) {
                    $q->where('product_name', 'like', "%{$searchQuery}%")
                      ->orWhere('registration_number', $searchQuery);
                })
                ->orderBy('created_at', 'desc')
                ->first();

            if ($foundBatch) {
                $product = $foundBatch->product;
                $shipments = Shipment::with(['sender', 'receiver'])
                    ->where('batch_id', $foundBatch->id)
                    ->orWhere('product_name', 'like', "%{$product->product_name}%")
                    ->orderBy('created_at', 'desc')
                    ->get();

                $verificationLogs = VerificationLog::where('batch_id', $foundBatch->id)
                    ->orWhere('product_name', 'like', "%{$product->product_name}%")
                    ->orderBy('created_at', 'desc')
                    ->get();

                $auditLogs = AuditLog::where('entity_id', $foundBatch->id)
                    ->where('entity_type', 'ProductBatch')
                    ->orderBy('created_at', 'desc')
                    ->get();

                $rawMaterials = \App\Models\RawMaterial::where('user_id', $foundBatch->user_id)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
            }
        }

        $allBatches = ProductBatch::with('product')->orderBy('created_at', 'desc')->limit(15)->get();

        return view('admin.traceability', compact(
            'searchQuery',
            'foundBatch',
            'product',
            'shipments',
            'verificationLogs',
            'auditLogs',
            'rawMaterials',
            'allBatches'
        ));
    }
}
