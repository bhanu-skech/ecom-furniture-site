<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'S.Kumar Furniture')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}">

    <!-- Frontend Common CSS (single file for now) -->
    <link rel="stylesheet" href="{{ asset('assets/css/frontend/style.css') }}">



    @stack('styles')
</head>

<body>

    {{-- HEADER --}}
    @include('frontend.partials.header')

    {{-- PAGE CONTENT --}}
    @yield('content')

    {{-- FOOTER --}}
    @include('frontend.partials.footer')

    <!-- JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/frontend/main.js') }}"></script>

    @stack('scripts')
</body>

</html>