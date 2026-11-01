<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController
{
    // 1. Tampilan Login Web Laravel (biar /login di browser tidak error)
    public function login()
    {
        return view('auth.login'); // atau sesuaikan view login bawaan kamu
    }

    // 2. Tampilan Register Web Laravel
    public function register()
    {
        return view('auth.register');
    }

    // 3. API Login untuk Next.js (Imah Wangi)
    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Email atau password salah.'
            ], 401);
        }

        $user = User::where('email', $request->email)->first();
        $token = base64_encode($user->email . '_' . time());

        return response()->json([
            'message' => 'Login berhasil',
            'token'   => $token,
            'user'    => $user
        ], 200);
    }

    // 4. API Register untuk Next.js (Imah Wangi)
    public function apiRegister(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'phone'    => 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone'    => $request->phone ?? null,
        ]);

        $token = base64_encode($user->email . '_' . time());

        return response()->json([
            'message' => 'Registrasi akun Imah Wangi berhasil',
            'token'   => $token,
            'user'    => $user
        ], 201);
    }
}