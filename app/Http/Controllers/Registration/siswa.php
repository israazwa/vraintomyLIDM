<?php

namespace App\Http\Controllers\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Sekolah;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class siswa extends Controller
{
    //
    public function showForm()
    {
        return view('livewire.registration.siswa');
    }

    public function register(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'kode_unik' => 'required|string',
        ]);

        try {
            if ($validated['kode_unik'] === 'guest') {
                User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'siswa',
                    'sekolah_id' => null,
                    'kode_unik' => 'guest',
                ]);

                return redirect()->route('login')->with('success', 'Registrasi berhasil sebagai Guest, silakan login.');
            }

            $sekolah = Sekolah::where('kode_unik', $validated['kode_unik'])->first();

            if (!$sekolah) {
                return back()->with('error', 'Kode unik tidak valid.')->withInput();
            }

            // Buat user siswa dengan sekolah
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
                'sekolah_id' => $sekolah->id,
                'kode_unik' => $validated['kode_unik'],
            ]);

            return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');

        } catch (QueryException $e) {
            return back()->with('error', 'Database error: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
