<!-- COMMON SIDEBAR COMPONENT -->
<aside class="sidebar" id="sidebar">
    <!-- BRAND HEADER -->
    <div class="sidebar-brand d-flex align-items-center gap-3">
        <div class="brand-logo-icon">
            <i class="bi bi-shield-check fs-4"></i>
        </div>
        <div>
            <h5 class="fw-800 text-white mb-0" style="letter-spacing: -0.4px;">SmartMedTrack</h5>
            <div class="d-flex align-items-center gap-1 mt-0.5">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: #0F9D92; display: inline-block;"></span>
                <small class="text-uppercase fw-800" style="font-size: 9px; letter-spacing: 0.9px; color: #0F9D92;">
                    @if (Auth::check() && Auth::user()->role === 'manufacturer')
                        GMP Manufacturing
                    @elseif (Auth::check() && in_array(Auth::user()->role, ['distributor', 'distributor_pharmacy']))
                        Distribution Hub
                    @elseif (Auth::check() && Auth::user()->role === 'pharmacy')
                        Dispensary Hub
                    @else
                        National Regulator
                    @endif
                </small>
            </div>
        </div>
    </div>

    <!-- NAVIGATION MENU -->
    <div class="sidebar-menu">
        @if (Auth::check() && Auth::user()->role === 'manufacturer')
            <!-- COMMON MANUFACTURER MENU -->
            <div class="menu-category"><i class="bi bi-gear-wide-connected me-1"></i> Manufacturer Console</div>
            
            <a href="{{ route('manufacturer.dashboard') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.dashboard') ? 'active' : '' }}" title="Dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('manufacturer.products.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.products.*') ? 'active' : '' }}" title="Medicines & Products">
                <i class="bi bi-capsule"></i>
                <span>Medicines & Products</span>
            </a>
            <a href="{{ route('manufacturer.rawmaterials.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.rawmaterials.*') ? 'active' : '' }}" title="Raw Materials">
                <i class="bi bi-layers-half"></i>
                <span>Raw Materials</span>
            </a>
            <a href="{{ route('manufacturer.inventory.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.inventory.*') ? 'active' : '' }}" title="Inventory & Stock">
                <i class="bi bi-box-seam"></i>
                <span>Inventory & Stock</span>
            </a>
            <a href="{{ route('manufacturer.production-plans.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.production-plans.*') ? 'active' : '' }}" title="Production Plans">
                <i class="bi bi-calendar2-range"></i>
                <span>Production Plans</span>
            </a>
            <a href="{{ route('manufacturer.production-records.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.production-records.*') ? 'active' : '' }}" title="Production Records">
                <i class="bi bi-clipboard2-pulse"></i>
                <span>Production Records</span>
            </a>
            <a href="{{ route('manufacturer.batches.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.batches.*') ? 'active' : '' }}" title="Batches & Expiry">
                <i class="bi bi-boxes"></i>
                <span>Batches & Expiry</span>
            </a>
            <a href="{{ route('manufacturer.quality.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.quality.*') ? 'active' : '' }}" title="Quality Control & QA">
                <i class="bi bi-shield-check"></i>
                <span>Quality Control (QA)</span>
            </a>
            <a href="{{ route('manufacturer.orders.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.orders.*') ? 'active' : '' }}" title="Distributor Orders">
                <i class="bi bi-bag-check"></i>
                <span>Distributor Orders</span>
            </a>
            <a href="{{ route('manufacturer.shipments.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.shipments.*') ? 'active' : '' }}" title="Shipments & Tracking">
                <i class="bi bi-truck-front-fill"></i>
                <span>Shipments & Tracking</span>
            </a>
            <a href="{{ route('manufacturer.recalls.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.recalls.*') ? 'active' : '' }}" title="Recalls & Returns">
                <i class="bi bi-arrow-return-left text-danger"></i>
                <span>Recalls & Returns</span>
            </a>
            <a href="{{ route('manufacturer.alerts.expiry') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.alerts.expiry*') ? 'active' : '' }}" title="Expiry Alerts & Surveillance">
                <i class="bi bi-bell-fill text-warning"></i>
                <span>Expiry Alerts</span>
            </a>
            <div class="menu-category mt-3"><i class="bi bi-file-earmark-bar-graph me-1"></i> GMP Reports & Ledger</div>
            <a href="{{ route('manufacturer.reports.production') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.reports.production*') ? 'active' : '' }}" title="Production Reports">
                <i class="bi bi-clipboard2-data"></i>
                <span>Production Report</span>
            </a>
            <a href="{{ route('manufacturer.reports.inventory') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.reports.inventory*') ? 'active' : '' }}" title="Inventory Reports">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Inventory Report</span>
            </a>
            <a href="{{ route('manufacturer.profile') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.profile') ? 'active' : '' }}" title="Company Profile">
                <i class="bi bi-building"></i>
                <span>Company Profile</span>
            </a>
        @elseif (Auth::check() && Auth::user()->role === 'distributor')
                <!-- COMMON DISTRIBUTOR MENU -->
                <div class="menu-category"><i class="bi bi-truck me-1"></i> Supply & Distribution</div>

                <a href="{{ route('distributor.dashboard') }}" class="nav-link-custom {{ request()->routeIs('distributor.dashboard') ? 'active' : '' }}" title="Dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('distributor.receiving.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.receiving*') ? 'active' : '' }}" title="Inbound Receiving">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Inbound Receiving</span>
                </a>
                <a href="{{ route('distributor.inventory.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.inventory*') ? 'active' : '' }}" title="Warehouse Inventory">
                    <i class="bi bi-boxes"></i>
                    <span>Warehouse Inventory</span>
                </a>
                <a href="{{ route('distributor.orders.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.orders*') ? 'active' : '' }}" title="Pharmacy Orders">
                    <i class="bi bi-bag-check-fill"></i>
                    <span>Pharmacy Orders</span>
                </a>
                <a href="{{ route('distributor.shipments.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.shipments*') ? 'active' : '' }}" title="Outbound Shipments">
                    <i class="bi bi-truck-front-fill"></i>
                    <span>Outbound Shipments</span>
                </a>
                <a href="{{ route('distributor.returns.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.returns*') ? 'active' : '' }}" title="Handle Returns">
                    <i class="bi bi-arrow-return-left"></i>
                    <span>Handle Returns</span>
                </a>
                <a href="{{ route('distributor.recalls.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.recalls*') ? 'active' : '' }}" title="Recalls & Safety">
                    <i class="bi bi-shield-exclamation text-danger"></i>
                    <span>Recalls & Safety</span>
                </a>
                <a href="{{ route('distributor.alerts.low-stock') }}" class="nav-link-custom {{ request()->routeIs('distributor.alerts.low-stock*') ? 'active' : '' }}" title="Low Stock Alerts">
                    <i class="bi bi-layer-backward text-warning"></i>
                    <span>Low Stock Alerts</span>
                </a>
                <a href="{{ route('distributor.alerts.expiry') }}" class="nav-link-custom {{ request()->routeIs('distributor.alerts.expiry*') ? 'active' : '' }}" title="Expiry Alerts">
                    <i class="bi bi-hourglass-bottom text-danger"></i>
                    <span>Expiry Alerts</span>
                </a>
                <a href="{{ route('distributor.reports.stock') }}" class="nav-link-custom {{ request()->routeIs('distributor.reports.stock*') ? 'active' : '' }}" title="Stock Reports">
                    <i class="bi bi-file-earmark-bar-graph text-primary"></i>
                    <span>Stock Reports</span>
                </a>
                <a href="{{ route('distributor.reports.shipments') }}" class="nav-link-custom {{ request()->routeIs('distributor.reports.shipments*') ? 'active' : '' }}" title="Shipment Reports">
                    <i class="bi bi-truck-flatbed text-success"></i>
                    <span>Shipment Reports</span>
                </a>
                <a href="{{ route('distributor.verification.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.verification*') ? 'active' : '' }}" title="Verify Medicine">
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Verify Medicine</span>
                </a>
                <a href="{{ route('distributor.profile') }}" class="nav-link-custom {{ request()->routeIs('distributor.profile') ? 'active' : '' }}" title="Company Profile">
                    <i class="bi bi-building"></i>
                    <span>Company Profile</span>
                </a>


            @else
                <!-- COMMON ADMIN & DEFAULT GOVERNANCE MENU -->
                <div class="menu-category"><i class="bi bi-grid-fill me-1"></i> Governance Command</div>

                <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard Overview">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.organizations') }}" class="nav-link-custom {{ request()->routeIs('admin.organizations*') || request()->routeIs('admin.manufacturers') || request()->routeIs('admin.distributors') || request()->routeIs('admin.pharmacies') ? 'active' : '' }}" title="Organizations Registry">
                    <i class="bi bi-building-gear"></i>
                    <span>Organizations Registry</span>
                </a>
                <a href="{{ route('admin.users') }}" class="nav-link-custom {{ request()->routeIs('admin.users*') ? 'active' : '' }}" title="User Accounts">
                    <i class="bi bi-people-fill"></i>
                    <span>User Accounts</span>
                </a>
                <a href="{{ route('admin.medicines') }}" class="nav-link-custom {{ request()->routeIs('admin.medicines*') || request()->routeIs('admin.products*') ? 'active' : '' }}" title="Medicines Catalog">
                    <i class="bi bi-capsule"></i>
                    <span>Medicines Catalog</span>
                </a>
                <a href="{{ route('admin.batches') }}" class="nav-link-custom {{ request()->routeIs('admin.batches*') ? 'active' : '' }}" title="Batches & Recalls">
                    <i class="bi bi-boxes"></i>
                    <span>Batches & Recalls</span>
                </a>
                <a href="{{ route('admin.traceability') }}" class="nav-link-custom {{ request()->routeIs('admin.traceability*') ? 'active' : '' }}" title="Traceability Hub">
                    <i class="bi bi-diagram-3"></i>
                    <span>Traceability Hub</span>
                </a>
                <a href="{{ route('admin.shipments') }}" class="nav-link-custom {{ request()->routeIs('admin.shipments*') ? 'active' : '' }}" title="Shipments Surveillance">
                    <i class="bi bi-truck-front-fill"></i>
                    <span>Shipments Tracking</span>
                </a>
                <a href="{{ route('admin.verifications') }}" class="nav-link-custom {{ request()->routeIs('admin.verifications*') ? 'active' : '' }}" title="Counterfeit Scans">
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Counterfeit & Scans</span>
                </a>
                <a href="{{ route('admin.investigations') }}" class="nav-link-custom {{ request()->routeIs('admin.investigations*') ? 'active' : '' }}" title="Regulatory Investigations">
                    <i class="bi bi-search text-warning"></i>
                    <span>Investigations</span>
                </a>
                <a href="{{ route('admin.audit-logs') }}" class="nav-link-custom {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}" title="System Audit Logs">
                    <i class="bi bi-journal-text"></i>
                    <span>Audit Logs</span>
                </a>
            @endif

        <div class="menu-category mt-4"><i class="bi bi-person-badge-fill me-1"></i> Session & Profile</div>

        <a href="{{ route('profile') }}" class="nav-link-custom {{ request()->routeIs('profile') ? 'active' : '' }}" title="Account Settings">
            <i class="bi bi-person-gear"></i>
            <span>Account Profile</span>
        </a>

        <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();" class="nav-link-custom text-danger opacity-75 hover-opacity-100 mt-2" title="Sign Out">
            <i class="bi bi-box-arrow-right"></i>
            <span>Sign Out</span>
        </a>
        <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</aside>
