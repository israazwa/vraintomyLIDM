<?php

namespace App\Livewire\Registration;

use Livewire\Component;
use App\Models\User;
use App\Models\Sekolah;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Livewire\Attributes\Layout;
#[Layout('layouts.guest')]
class Siswa extends Component
{
    public $name, $email, $password, $password_confirmation, $kode_unik;
    public function registersiswa()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $sekolah = null;

        if ($this->kode_unik === 'guest') {
            $sekolah = Sekolah::find(1);

            if (!$sekolah) {
                session()->flash('error', 'Sekolah Guest default belum tersedia.');
                return;
            }
        } else {
            $sekolah = Sekolah::where('kode_unik', $this->kode_unik)->first();

            if (!$sekolah) {
                session()->flash('error', 'Kode unik tidak valid.');
                return;
            }
        }

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'siswa',
            'sekolah_id' => $sekolah->id,
            'kode_unik' => $this->kode_unik, // simpan juga kode uniknya
        ]);

        Auth::login($user);

        return redirect()->route('/home');
    }
    public function render()
    {
        return view('livewire.registration.siswa');
    }
}
