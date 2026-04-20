<?php

namespace App\Http\Controllers\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SAdmin extends Controller
{
    //
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Coba autentikasi
        if (
            Auth::attempt([
                'email' => $request->email,
                'password' => $request->password,
                'role' => ['superadmin']
            ])
        ) {
            return redirect()->route('superadmin.dashboard')
                ->with('success', 'Selamat datang!');
        }

        // Jika gagal login
        return back()->withErrors([
            'email' => 'Login gagal. Pastikan email, password, dan role benar.',
        ])->withInput();
    }
}
