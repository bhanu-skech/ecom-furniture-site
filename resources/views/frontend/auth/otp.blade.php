@extends('frontend.layouts.auth')

@section('title', 'Verify OTP | S.Kumar Furniture')

@section('content')
<div class="auth-card">
    <h4 class="mb-3 text-center">Verify your account</h4>
    <p class="text-muted text-center small mb-4">Enter the 6-digit code sent to your email or phone.</p>

    <div id="otpError" class="alert alert-danger d-none"></div>

    <div class="mb-3">
        <label class="form-label">OTP Code</label>
        <input type="text" id="otp" class="form-control text-center" maxlength="6" placeholder="000000" inputmode="numeric">
    </div>

    <button type="button" class="btn theme-btn w-100" onclick="verifyRegisterOtp()">Verify & Continue</button>

    <p class="text-center mt-3 small">
        <a href="{{ route('login') }}">Back to login</a>
    </p>
</div>
@endsection
