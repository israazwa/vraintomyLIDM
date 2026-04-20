<?php

namespace App\Livewire\Siswa\PreTest;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Soal;
use App\Models\jawaban_siswa as JawabanSiswa;
use App\Models\HasilTest;

use Livewire\Attributes\Layout;
#[Layout('layouts.app')]
class Main extends Component
{
    use WithPagination;

    public $jawaban = [];

    protected $listeners = ['jawabanUpdated' => 'saveJawaban'];
    public function mount()
    {
        $user = Auth::user();

        // cek apakah sudah ada hasil pretest
        $hasil = HasilTest::where('user_id', $user->id)
            ->where('sekolah_id', $user->sekolah_id)
            ->first();

        if ($hasil && $hasil->nilai_pretest !== null) {
            return redirect()->route('pretestchat');
        }
    }
    public function saveJawaban($soalId, $opsiId)
    {
        $user = Auth::user();

        // Simpan jawaban siswa
        JawabanSiswa::updateOrCreate(
            [
                'user_id' => $user->id,
                'soal_id' => $soalId,
                'tipe' => 'pretest',
            ],
            [
                'opsi_jawaban_id' => $opsiId,
            ]
        );

        // Hitung ulang nilai pretest
        $totalSoal = Soal::where('sekolah_id', $user->sekolah_id)
            ->where('tipe', 'pretest')
            ->count();

        $jawabanBenar = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'pretest')
            ->whereHas('opsiJawaban', function ($q) {
                $q->where('is_correct', true);
            })
            ->count();

        $nilaiPretest = $totalSoal > 0 ? round(($jawabanBenar / $totalSoal) * 100) : 0;

        // Update hasil_test
        HasilTest::updateOrCreate(
            [
                'user_id' => $user->id,
                'sekolah_id' => $user->sekolah_id,
            ],
            [
                'nilai_pretest' => $nilaiPretest,
            ]
        );
    }

    public function submit()
    {
        $user = Auth::user();

        $totalSoal = Soal::where('sekolah_id', $user->sekolah_id)
            ->where('tipe', 'pretest')
            ->count();

        $jumlahJawaban = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'pretest')
            ->count();

        if ($jumlahJawaban < $totalSoal) {
            $this->addError('incomplete', 'Masih ada soal yang belum dijawab.');
            return;
        }

        session()->flash('success', 'Jawaban pretest berhasil disimpan');
        return redirect()->route('pretestchat');
    }

    public function render()
    {
        $user = Auth::user();

        // Ambil jawaban siswa dari DB
        $this->jawaban = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'pretest')
            ->pluck('opsi_jawaban_id', 'soal_id')
            ->toArray();

        $soals = Soal::with('opsiJawaban')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('tipe', 'pretest')
            ->paginate(2);

        return view('livewire.siswa.pre-test.main', [
            'soals' => $soals,
            'sekolah' => $user->sekolah->nama_sekolah ?? 'Pengunjung',
        ]);
    }
}