<!-- ================= HEADER ================= -->
<header class="site-header">
    <div class="container header-wrap">

        <div class="logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="S.Kumar Furniture">
        </div>

        <div class="header-search">
            <input type="text" placeholder="Search furniture...">
            <button><i class="bi bi-search"></i></button>
        </div>

        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop', 'shop.*') ? 'active' : '' }}">
                Shop
            </a>
            <a href="#">Categories</a>
            <a href="#">About Us</a>
            <a href="#">Contact</a>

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
                <a href="#">
                    <i class="bi bi-cart3"></i>
                    <span class="cart-count">2</span>
                </a>
            </div>

        </div>



    </div>
</header>