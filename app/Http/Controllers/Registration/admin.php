<?php

namespace App\Http\Controllers\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class admin extends Controller
{
    //

    /**
     * Proses login admin.
     */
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
                'role' => ['admin', 'superadmin']
            ])
        ) {
            // Jika berhasil login sebagai admin
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang Admin!');
        }

        // Jika gagal login
        return back()->withErrors([
            'email' => 'Login gagal. Pastikan email, password, dan role admin benar.',
        ])->withInput();
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah logout.');
    }

}
