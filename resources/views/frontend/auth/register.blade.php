@extends('frontend.layouts.auth')

@section('title', 'Register | S.Kumar Furniture')

@section('content')

<section class="auth-wrapper">
    <div class="auth-bg"></div>

    <div class="auth-card">
        <div class="auth-user-icon">
            <i class="bi bi-person-plus-fill"></i>
        </div>

        <h2>Create your account</h2>
        <p class="auth-sub">Get your OTP by email and start shopping faster.</p>

        <form onsubmit="event.preventDefault(); sendRegisterOtp();">
            @csrf

            <!-- NAME -->
            <div class="auth-field">
                <label>Full Name</label>
                <input type="text" id="name" placeholder="Your name" required>
            </div>

            <div class="auth-field">
                <label>Email Address</label>
                <input type="email" id="registerLogin" placeholder="you@example.com" onkeyup="validateRegisterLogin()" required>
                <small class="error-text" id="registerLoginError"></small>
            </div>

            <!-- PASSWORD -->
            <div class="auth-field password-field">
                <label>Password</label>
                <input type="password" id="registerPassword" placeholder="Create password" onkeyup="validateRegisterPassword(); validateConfirmPassword();" required>

                <button type="button" class="toggle-password" onclick="togglePassword('registerPassword', this)">
                    <i class="bi bi-eye"></i>
                </button>

                <small class="error-text" id="registerPasswordError"></small>
            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="auth-field password-field">
                <label>Confirm Password</label>
                <input type="password" id="registerConfirmPassword" placeholder="Confirm password" onkeyup="validateConfirmPassword()" required>

                <button type="button" class="toggle-password" onclick="togglePassword('registerConfirmPassword', this)">
                    <i class="bi bi-eye"></i>
                </button>

                <small class="error-text" id="confirmPasswordError"></small>
            </div>

            <!-- SEND OTP -->
            <button type="submit" class="auth-btn">
                Send OTP
            </button>

            <div class="auth-social mt-4">
                <p class="auth-social-title">Or sign up with</p>
                <div class="auth-social-btns">
                    <a href="{{ route('social.redirect', ['provider' => 'google']) }}" class="auth-social-btn auth-social-google">
                        <i class="bi bi-google"></i> Google
                    </a>
                    <a href="{{ route('social.redirect', ['provider' => 'facebook']) }}" class="auth-social-btn auth-social-facebook">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                </div>
            </div>

            <!-- OTP BOX -->
            <div class="auth-field auth-otp-box" id="otpBox" style="display:none;">
                <label>Enter OTP</label>
                <input type="text" id="otp" placeholder="6 digit OTP">


                <button type="button" class="auth-btn" onclick="verifyRegisterOtp()">
                    Verify OTP
                </button>
                <small id="otpError" class="error-text"></small>
            </div>


            <p class="auth-switch">
                Already Have an Account?
                <a href="{{ route('login') }}"> Login</a>
            </p>
        </form>
    </div>
</section>

@endsection
