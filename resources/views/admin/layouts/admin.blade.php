<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}">
    <title>@yield('title', 'Admin Panel') | S.Kumar Furniture</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>

<body class="theme-{{ $globalSettings->theme ?? 'light' }}">

    <div class="admin-wrapper">
        @include('components.admin.sidebar')

        <div class="admin-right">
            @include('components.admin.topbar')

            <div class="admin-content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/order-search.js') }}"></script>
    <script src="{{ asset('assets/js/table-live-search.js') }}"></script>
    <script src="{{ asset('assets/js/report-chart.js') }}"></script>
    @stack('scripts')
</body>

</html>
