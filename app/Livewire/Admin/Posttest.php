<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Sekolah as School;
use App\Models\Soal;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Posttest extends Component
{
    public function render()
    {
        $school = School::find(Auth::user()->sekolah_id);

        $user = Auth::user();
        $sekolah = DB::table('sekolahs')
            ->where('kode_unik', $user->kode_unik)
            ->value('nama_sekolah') ?? 'null';

        $soals = Soal::with(['opsiJawaban', 'jawabanBenar'])
            ->where('sekolah_id', $school->id)
            ->where('tipe', 'posttest') // hanya ambil soal posttest
            ->paginate(6);

        $data = [
            'nama' => $user->name,
            'sekolah' => $sekolah,
            'school' => $school,
            'soals' => $soals,
        ];
        return view('livewire.admin.posttest', $data);
    }
}
