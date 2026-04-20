<?php

namespace App\Livewire\Siswa\Posttest;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app')]
class Stage extends Component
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
        return view('livewire.siswa.posttest.stage', $data);
    }
}
