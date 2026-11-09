<!-- TOP NAVBAR COMPONENT -->
<header class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <button class="nav-icon-btn d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show'); document.getElementById('sidebarBackdrop').classList.toggle('show');" title="Toggle Sidebar Navigation">
            <i class="bi bi-list fs-4"></i>
        </button>
        <div>
            <div class="d-flex align-items-center gap-2">
                <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">@yield('page-title', 'Authority Overview')</h6>
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle fw-bold" style="font-size: 10px; padding: 3px 8px;">
                    <i class="bi bi-shield-fill-check me-1"></i> Live Ledger
                </span>
            </div>
            <small class="text-muted" style="font-size: 11px;">@yield('page-subtitle', 'Real-time Pharmaceutical Surveillance & Verification')</small>
        </div>
    </div>

    <!-- NAVBAR RIGHT ITEMS -->
    <div class="d-flex align-items-center gap-2.5">
        <!-- QUICK LIVE SEARCH FORM -->
        <form action="{{ route('admin.organizations') }}" method="GET" class="d-none d-md-flex navbar-search-bar" id="navGlobalSearchForm">
            <i class="bi bi-search text-muted me-2" style="font-size: 0.88rem; flex-shrink: 0;"></i>
            <input type="text" name="search" id="globalNavSearchInput" class="border-0 bg-transparent p-0 small text-dark w-100" placeholder="Search orgs, products, licenses..." value="{{ request('search') }}" style="font-size: 0.83rem; outline: none; shadow: none;">
            <button type="submit" class="badge bg-secondary-subtle text-muted border-0 ms-auto flex-shrink-0 cursor-pointer" style="font-size: 9px; border: 1px solid rgba(148, 163, 184, 0.2) !important;" title="Press Enter or Ctrl+K to Search">Ctrl + K</button>
        </form>

        <!-- THEME TOGGLE BUTTON -->
        <button class="nav-icon-btn" type="button" id="themeToggleBtn" title="Toggle Light/Dark Mode" onclick="toggleThemeMode()">
            <i class="bi bi-sun-fill fs-6 text-warning" id="themeToggleIcon"></i>
        </button>

        <!-- NOTIFICATIONS BELL -->
        <button class="nav-icon-btn position-relative" type="button" title="Regulatory Notifications" onclick="window.location.href='{{ route('admin.verifications') }}'">
            <i class="bi bi-bell-fill fs-6 text-teal" style="color: #00BFA6;"></i>
            <span class="position-absolute top-2 end-2 p-1 bg-danger rounded-circle"></span>
        </button>

        <div class="vr mx-1.5 d-none d-sm-block" style="height: 26px; opacity: 0.18;"></div>

        <!-- USER AVATAR & DROPDOWN -->
        <div class="dropdown">
            <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2.5 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                @if (Auth::check() && Auth::user()->profile_image)
                    <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Avatar" class="rounded-3 object-fit-cover" style="width: 42px; height: 42px; border: 2px solid #00BFA6; box-shadow: 0 0 12px rgba(0, 191, 166, 0.3);">
                @else
                    <div style="width: 42px; height: 42px; background: linear-gradient(135deg, #00BFA6 0%, #008f7a 100%); color: #050E1E; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; box-shadow: 0 4px 14px rgba(0, 191, 166, 0.35);">
                        {{ Auth::check() ? strtoupper(substr(Auth::user()->first_name, 0, 1)) : 'U' }}
                    </div>
                @endif
                <div class="text-start d-none d-sm-block">
                    <div class="fw-bold text-dark small" style="line-height: 1.25;">{{ Auth::check() ? Auth::user()->first_name : 'Guest User' }}</div>
                    <small class="text-muted fw-semibold" style="font-size: 10px;">
                        @if (Auth::check())
                            @if (Auth::user()->role === 'admin')
                                Authority Administrator
                            @elseif (Auth::user()->role === 'manufacturer')
                                Manufacturer Entity
                            @else
                                Distributor / Pharmacy
                            @endif
                        @else
                            Guest
                        @endif
                    </small>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2" style="min-width: 220px;">
                @if (Auth::check())
                <li>
                    <div class="px-3 py-2.5 bg-light rounded-3 mb-1">
                        <span class="d-block fw-bold small text-dark">{{ Auth::user()->first_name }}</span>
                        <span class="d-block text-muted" style="font-size: 11px;">{{ Auth::user()->email }}</span>
                    </div>
                </li>
                <li>
                    <a class="dropdown-item small py-2 rounded-2 fw-semibold" href="{{ route('profile') }}">
                        <i class="bi bi-person-gear me-2 text-primary"></i> Account Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item small py-2 rounded-2 fw-bold text-danger" href="#" onclick="event.preventDefault(); document.getElementById('navbar-logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                    </a>
                    <form id="navbar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
                @else
                <li>
                    <a class="dropdown-item small py-2 rounded-2 fw-bold text-primary" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</header>
