<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Sekolah;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    //
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        // Cari user berdasarkan email
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Simpan hanya data yang diperlukan
            session([
                'google_user' => [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'avatar' => $googleUser->getAvatar(), // opsional
                ]
            ]);

            return redirect()->route('siswa.kodeunik');
        }

        Auth::login($user);
        return redirect()->intended('/dashboard');
    }
    public function kodeUnikStore(Request $request)
    {
        $request->validate(['kode_unik' => 'required']);

        $googleUser = session('google_user');

        if ($request->kode_unik === 'guest') {
            $user = User::create([
                'name' => $googleUser['name'],
                'email' => $googleUser['email'],
                'password' => bcrypt(str()->random(16)),
                'role' => 'siswa',
                'sekolah_id' => 1,
                'kode_unik' => 'guest',
            ]);
        } else {
            $sekolah = Sekolah::where('kode_unik', $request->kode_unik)->first();

            if (!$sekolah) {
                return back()->withErrors([
                    'kode_unik' => 'Kode unik tidak valid, silakan coba lagi.',
                ]);
            }

            $user = User::create([
                'name' => $googleUser['name'],
                'email' => $googleUser['email'],
                'password' => bcrypt(str()->random(16)),
                'role' => 'siswa',
                'sekolah_id' => $sekolah->id,
                'kode_unik' => $request->kode_unik,
            ]);
        }

        Auth::login($user);
        session()->forget('google_user');

        return redirect('/dashboard');
    }
}
