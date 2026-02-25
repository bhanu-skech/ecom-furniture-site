<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Auth | S.Kumar Furniture')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}">

    <!-- Frontend Common CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/frontend/style.css') }}">
</head>

<body>

    @yield('content')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/frontend/main.js') }}"></script>
</body>

</html>