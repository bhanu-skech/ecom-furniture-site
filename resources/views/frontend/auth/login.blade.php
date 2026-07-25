@extends('frontend.layouts.auth')

@section('title', 'Login | S.Kumar Furniture')

@section('content')

<section class="auth-wrapper">
    <div class="auth-bg"></div>

    <div class="auth-card">
        <div class="auth-user-icon">
            <i class="bi bi-people"></i>
        </div>


        <h2>Welcome back</h2>
        <p class="auth-sub">Sign in to continue shopping with S.Kumar Furniture.</p>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form id="loginForm" method="POST" action="{{ route('customer.login') }}">
            @csrf

            <!-- EMAIL OR PHONE -->
            <div class="auth-field">
                <label>Email or Phone</label>
                <input type="text" name="login" id="loginInput" placeholder="Enter email or phone"
                    onkeyup="validateLogin()">
                <small class="error-text" id="loginError"></small>
            </div>

            <!-- PASSWORD -->
            <div class="auth-field password-field">
                <label>Password</label>

                <input type="password" id="loginPassword" name="password" placeholder="Enter password"
                    onkeyup="validateLoginPassword()">

                <span class="toggle-password" onclick="togglePassword('loginPassword',this)">
                    <i class="bi bi-eye"></i>
                </span>

                <small class="error-text" id="loginPasswordError"></small>
            </div>


            <div class="auth-extra">
                <a href="{{ route('contact') }}?subject=Password%20help">Need help?</a>
            </div>

            <button type="submit" class="auth-btn">Login</button>

            <div class="auth-social mt-4">
                <p class="auth-social-title">Or continue with</p>
                <div class="auth-social-btns">
                    <a href="{{ route('social.redirect', ['provider' => 'google']) }}" class="auth-social-btn auth-social-google">
                        <i class="bi bi-google"></i> Google
                    </a>
                    <a href="{{ route('social.redirect', ['provider' => 'facebook']) }}" class="auth-social-btn auth-social-facebook">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                </div>
            </div>

            <p class="auth-switch">
                Not a member? |
                <a href="{{ route('register') }}"> Please Register</a>
            </p>

        </form>

    </div>
</section>

@endsection
