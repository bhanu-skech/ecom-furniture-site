<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}">

    <title>@yield('title', 'Admin Panel')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">

</head>

<body class="theme-{{ $globalSettings->theme ?? 'light' }}">



    <div class="admin-wrapper">

        {{-- SIDEBAR --}}
        @include('components.admin.sidebar')

        {{-- RIGHT SIDE --}}
        <div class="admin-right">

            {{-- TOPBAR --}}
            @include('components.admin.topbar')

            {{-- SCROLLABLE CONTENT --}}
            <div class="admin-content">
                @yield('content')
            </div>

        </div>

    </div>

</body>


</html>


<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('assets/js/order-search.js') }}"></script>

<script src="{{ asset('assets/js/report-chart.js') }}"></script>