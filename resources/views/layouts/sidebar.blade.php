<!-- COMMON SIDEBAR COMPONENT -->
<aside class="sidebar" id="sidebar">
    <!-- BRAND HEADER -->
    <div class="sidebar-brand d-flex align-items-center gap-3">
        <div class="brand-logo-icon">
            <i class="bi bi-shield-check fs-4"></i>
        </div>
        <div>
            <h5 class="fw-800 text-white mb-0" style="letter-spacing: -0.5px;">SmartMedTrack</h5>
            <div class="d-flex align-items-center gap-1 mt-0.5">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: #00BFA6; display: inline-block;"></span>
                <small class="text-uppercase fw-700" style="font-size: 9px; letter-spacing: 0.8px; color: #00BFA6;">National Ledger</small>
            </div>
        </div>
    </div>

    <!-- NAVIGATION MENU -->
    <div class="sidebar-menu">
        @hasSection('sidebar-menu')
            <div class="menu-category"><i class="bi bi-grid-fill me-1"></i> Navigation</div>
            @yield('sidebar-menu')
        @else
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
                <a href="{{ route('profile') }}" class="nav-link-custom {{ request()->routeIs('profile') ? 'active' : '' }}" title="My Organization">
                    <i class="bi bi-shop"></i>
                    <span>My Organization</span>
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
