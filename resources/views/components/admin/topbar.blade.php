<header class="admin-topbar">

    <!-- LEFT -->
    <div class="topbar-left">
        <h4 class="page-title">Dashboard</h4>
    </div>

    <!-- RIGHT -->
    <div class="topbar-right">

        <!-- SEARCH -->
        <div class="topbar-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search...">
        </div>

        <!-- NOTIFICATION -->
        <div class="topbar-icon">
            <i class="bi bi-bell"></i>
            <span class="dot"></span>
        </div>

        <!-- PROFILE -->
        <div class="topbar-profile">
            <div class="profile-img">A</div>
            <div class="profile-info">
                <span class="name">{{ auth()->user()->name }}</span>
                <small>{{ ucfirst(auth()->user()->role->name) }}</small>
            </div>
            <i class="bi bi-chevron-down"></i>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="topbar-icon" title="Logout">
                <i class="bi bi-power"></i>
            </button>
        </form>

    </div>

</header>