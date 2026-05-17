<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $req)
    {
        $user = User::where('email', '=', $req->email, 'and')->first();

        if (!$user || !Hash::check($req->password, $user->password)) {
            return response()->json([
                "status" => false,
                "message" => "Invalid credentials"
            ]);
        }

        return response()->json([
            "status" => true,
            "user" => $user
        ]);
    }
}