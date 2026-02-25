<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;


class CustomerAuthController extends Controller
{
    /* ================= REGISTER ================= */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'login' => 'required',
            'password' => 'required|min:6',
        ]);

        $otp = rand(100000, 999999);

        $data = [
            'name' => $request->name,
            'password' => bcrypt($request->password),
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
            'is_verified' => false,
        ];

        if (filter_var($request->login, FILTER_VALIDATE_EMAIL)) {
            $data['email'] = $request->login;

            Mail::raw("Your OTP is $otp", function ($m) use ($request) {
                $m->to($request->login)->subject('OTP Verification');
            });
        } else {
            $data['phone'] = $request->login;
        }

        Customer::create($data);

        // ✅ IMPORTANT: JSON response
        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully'
        ]);
    }



    /* ================= LOGIN (SEND OTP) ================= */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $login = $request->login;

        $customer = Customer::where('email', $login)
            ->orWhere('phone', $login)
            ->first();

        if (!$customer) {
            return back()->withErrors([
                'login' => 'Account not found'
            ]);
        }

        if (!$customer->is_verified) {
            return back()->withErrors([
                'login' => 'Please verify your account first'
            ]);
        }

        if (!Hash::check($request->password, $customer->password)) {
            return back()->withErrors([
                'password' => 'Invalid password'
            ]);
        }

        auth('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('home');
    }


    /* ================= VERIFY OTP ================= */
    public function verifyOtp(Request $request)
    {
        $customer = \App\Models\Customer::where('email', $request->login)
            ->orWhere('phone', $request->login)
            ->first();

        if (
            !$customer ||
            $customer->otp !== $request->otp ||
            now()->gt($customer->otp_expires_at)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ]);
        }

        $customer->update([
            'otp' => null,
            'otp_expires_at' => null,
            'is_verified' => true,
        ]);

        auth('customer')->login($customer);

        return response()->json([
            'success' => true
        ]);
    }

    public function logout(Request $request)
    {
        auth('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}