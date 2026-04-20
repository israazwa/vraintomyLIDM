<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class Aaside extends Component
{
    public function render()
    {
        $user = Auth::user();

        $sekolah = DB::table('sekolahs')
            ->where('kode_unik', $user->kode_unik)
            ->value('nama_sekolah');

        if (!$sekolah) {
            $sekolah = null;
        }

        $data = [
            'nama' => Auth::user()->name,
            'sekolah' => $sekolah,
        ];
        return view('livewire.admin.aaside');
    }
}
