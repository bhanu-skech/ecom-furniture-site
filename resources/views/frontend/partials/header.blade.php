<!-- ================= HEADER ================= -->
<header class="site-header">
    <div class="container header-wrap">

        <div class="logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="S.Kumar Furniture">
        </div>

        <form class="header-search" action="{{ route('search') }}" method="get" role="search">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="e.g. bed under 10000, sofa, dining…" autocomplete="off">
            <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
        </form>

        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') && !request()->routeIs('search') ? 'active' : '' }}">
                Shop
            </a>
            <a href="{{ route('categories') }}" class="{{ request()->routeIs('categories') ? 'active' : '' }}">Categories</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>

            <!-- indicator line -->
            <span class="nav-indicator"></span>
        </nav>
        <div class="d-flex align-items-center">
            {{-- USER ICON --}}
            <div class="header-user">
                <button class="user-btn" id="userToggle">
                    <i class="bi bi-person-circle"></i>
                </button>

                <div class="user-dropdown" id="userDropdown">

                    @auth('customer')
                    <a href="{{ route('customer.profile') }}">
                        <i class="bi bi-person"></i> View Profile
                    </a>
                    <a href="{{ route('customer.orders.index') }}">
                        <i class="bi bi-bag"></i> My Orders
                    </a>

                    <form method="POST" action="{{ route('customer.logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>

                    <a href="{{ route('register') }}">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                    @endauth

                </div>
            </div>


            <div class="header-cart">
                @php
                $cartCount = collect(session('cart', []))->sum('quantity');
                @endphp
                <a href="{{ route('cart.index') }}">
                    <i class="bi bi-cart3"></i>
                    <span class="cart-count">{{ $cartCount }}</span>
                </a>
            </div>

        </div>



    </div>
</header>