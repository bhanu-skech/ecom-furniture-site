<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>

<body>

    <div class="login-wrapper">
        <div class="login-card">

            {{-- LOGO --}}
            <div class="login-logo">
                <img src="{{ asset('storage/'.$globalSettings->logo) }}" alt="Logo">
                <h4>S. Kumar Furniture</h4>
                <p>Admin Panel</p>
            </div>

            {{-- ERROR --}}
            @if ($errors->any())
            <div class="alert alert-danger small">
                {{ $errors->first() }}
            </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf

                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@email.com" required>
                </div>

                <div class="form-group mb-4">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn login-btn w-100">
                    Login
                </button>
            </form>

            <div class="login-footer">
                © {{ date('Y') }} S. Kumar Furniture
            </div>

        </div>
    </div>

</body>

</html>