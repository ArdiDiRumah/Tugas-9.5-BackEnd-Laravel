<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __invoke(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!auth()->attempt($credentials)) {
            return response()->json([
                'status' => 'Login failed',
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = auth()->user();

        // 🔴 HAPUS TOKEN LAMA
        $user->tokens()->delete();

        // 🟢 BUAT TOKEN BARU
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'status' => 'Login success',
            'user' => $user,
            'token' => $token,
        ]);
    }
}

