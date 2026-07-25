<aside class="admin-sidebar">
    <div class="sidebar-card">

        <!-- LOGO -->
        <div class="sidebar-logo">
            @if($globalSettings && $globalSettings->logo)
            <img src="{{ asset('storage/'.$globalSettings->logo) }}" alt="Logo">
            @else
            <div class="logo-box">SK</div>
            @endif

            <div class="logo-text">
                <strong>S. Kumar</strong>
                <span>Furniture</span>
            </div>
        </div>

        <!-- MENU -->
        <ul class="sidebar-menu flex-grow-1">

            {{-- Dashboard (ALL ROLES) --}}
            <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <span class="icon-box"><i class="bi bi-speedometer2"></i></span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>

            {{-- Users (ADMIN ONLY) --}}
            @if(auth()->user()->hasRole('admin'))
            <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <a href="{{ route('admin.users.index') }}">
                    <span class="icon-box"><i class="bi bi-people"></i></span>
                    <span class="menu-text">Users</span>
                </a>
            </li>
            @endif

            {{-- Orders (ALL ROLES) --}}
            <li class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <a href="{{ route('admin.orders.index') }}">
                    <span class="icon-box"><i class="bi bi-cart"></i></span>
                    <span class="menu-text">Orders</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                <a href="{{ route('admin.contact-messages.index') }}">
                    <span class="icon-box">
                        <svg class="sidebar-svg-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 6h16v12H4V6Z" />
                            <path d="m4 7 8 6 8-6" />
                        </svg>
                    </span>
                    <span class="menu-text">Messages</span>
                    @if(($unreadContactCount ?? 0) > 0)
                    <span class="badge bg-danger ms-1">{{ $unreadContactCount }}</span>
                    @endif
                </a>
            </li>

            {{-- Products & Categories (ADMIN + SUBADMIN) --}}
            @if(auth()->user()->hasAnyRole(['admin','sub_admin']))
            <li class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <a href="{{ route('admin.products.index') }}">
                    <span class="icon-box"><i class="bi bi-box-seam"></i></span>
                    <span class="menu-text">Products</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.furniture-categories.*') ? 'active' : '' }}">
                <a href="{{ route('admin.furniture-categories.index') }}">
                    <span class="icon-box"><i class="bi bi-diagram-3"></i></span>
                    <span class="menu-text">Main Categories</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <a href="{{ route('admin.categories.index') }}">
                    <span class="icon-box"><i class="bi bi-tags"></i></span>
                    <span class="menu-text">Subcategories</span>
                </a>
            </li>
            @endif

            {{-- Customers (ADMIN + SUBADMIN) --}}
            @if(auth()->user()->hasAnyRole(['admin','sub_admin']))
            <li class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <a href="{{ route('admin.customers.index') }}">
                    <span class="icon-box"><i class="bi bi-people"></i></span>
                    <span class="menu-text">Customers</span>
                </a>
            </li>
            @endif

            {{-- Reports (ADMIN + SUBADMIN) --}}
            @if(auth()->user()->hasAnyRole(['admin','sub_admin']))
            <li class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <a href="{{ route('admin.reports') }}">
                    <span class="icon-box"><i class="bi bi-bar-chart"></i></span>
                    <span class="menu-text">Reports</span>
                </a>
            </li>
            @endif

            {{-- Settings (ADMIN ONLY) --}}
            @if(auth()->user()->hasRole('admin'))
            <li class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <a href="{{ route('admin.settings') }}">
                    <span class="icon-box"><i class="bi bi-gear"></i></span>
                    <span class="menu-text">Settings</span>
                </a>
            </li>
            @endif

            {{-- Logout (ALL ROLES) --}}
            <li class="p-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf


                    <button type="submit" class="w-100 sidebar-logout-btn">
                        <span class="icon-box ">
                            <i class="bi bi-box-arrow-right"></i>
                        </span>
                        <span class="menu-text">Logout</span>
                    </button>

                </form>
            </li>

        </ul>
    </div>
</aside>
