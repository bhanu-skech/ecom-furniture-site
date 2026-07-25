<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CustomerAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'login' => ['required', 'email', 'max:120', 'unique:customers,email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'login.email' => 'Please use an email address for registration. Phone OTP is not enabled yet.',
            'login.unique' => 'An account already exists with this email address.',
        ]);

        $otp = random_int(100000, 999999);

        try {
            Mail::raw("Your OTP is {$otp}", function ($message) use ($request) {
                $message->to($request->login)->subject('OTP Verification');
            });
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to send OTP right now. Please try again later.',
            ], 500);
        }

        Customer::create([
            'name' => $request->name,
            'email' => $request->login,
            'password' => bcrypt($request->password),
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
            'is_verified' => false,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully.',
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $customer = Customer::where('email', $request->login)
            ->orWhere('phone', $request->login)
            ->first();

        if (!$customer) {
            return back()->withErrors(['login' => 'Account not found']);
        }

        if (!$customer->is_active) {
            return back()->withErrors(['login' => 'Your account is disabled. Contact support.']);
        }

        if (!$customer->is_verified) {
            return back()->withErrors(['login' => 'Please verify your account first']);
        }

        if (!$customer->password || !Hash::check($request->password, $customer->password)) {
            return back()->withErrors(['password' => 'Invalid password']);
        }

        auth('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'login' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $customer = Customer::where('email', $request->login)->first();

        if (
            !$customer ||
            $customer->otp !== $request->otp ||
            !$customer->otp_expires_at ||
            now()->gt($customer->otp_expires_at)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP',
            ]);
        }

        $customer->update([
            'otp' => null,
            'otp_expires_at' => null,
            'is_verified' => true,
        ]);

        auth('customer')->login($customer);
        $request->session()->regenerate();

        return response()->json(['success' => true]);
    }

    public function logout(Request $request)
    {
        auth('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
