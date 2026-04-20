<?php

namespace App\Livewire\Siswa\Posttest;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Soal;
use App\Models\jawaban_siswa as JawabanSiswa;
use App\Models\HasilTest;
use App\Models\hasiltest as ModelsHasiltest;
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

        // cek apakah sudah ada hasil posttest
        $hasil = HasilTest::where('user_id', $user->id)
            ->where('sekolah_id', $user->sekolah_id)
            ->first();

        if ($hasil && $hasil->nilai_posttest !== null) {
            return redirect()->route('posttestchat');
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
                'tipe' => 'posttest',
            ],
            [
                'opsi_jawaban_id' => $opsiId,
            ]
        );

        // Hitung ulang nilai posttest
        $totalSoal = Soal::where('sekolah_id', $user->sekolah_id)
            ->where('tipe', 'posttest')
            ->count();

        $jawabanBenar = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'posttest')
            ->whereHas('opsiJawaban', function ($q) {
                $q->where('is_correct', true);
            })
            ->count();

        $nilaiPosttest = $totalSoal > 0 ? round(($jawabanBenar / $totalSoal) * 100) : 0;

        // Update hasil_test
        HasilTest::updateOrCreate(
            [
                'user_id' => $user->id,
                'sekolah_id' => $user->sekolah_id,
            ],
            [
                'nilai_posttest' => $nilaiPosttest,
            ]
        );
    }

    public function submit()
    {
        $user = Auth::user();

        $totalSoal = Soal::where('sekolah_id', $user->sekolah_id)
            ->where('tipe', 'posttest')
            ->count();

        $jumlahJawaban = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'posttest')
            ->count();

        if ($jumlahJawaban < $totalSoal) {
            $this->addError('incomplete', 'Masih ada soal yang belum dijawab.');
            return;
        }

        $hasil = hasiltest::where('user_id', $user->id)
            ->where('sekolah_id', $user->sekolah_id)
            ->first();

        Mail::send('email.hasilPosttest', [
            'user' => $user,
            'nilai' => $hasil->nilai_posttest ?? 0,
            'tanggal' => now()->format('d M Y H:i'),
        ], function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Hasil Posttest');
        });



        session()->flash('success', 'Jawaban posttest berhasil disimpan');
        return redirect()->route('posttestchat');
    }

    public function render()
    {
        $user = Auth::user();

        // Ambil jawaban siswa dari DB
        $this->jawaban = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'posttest')
            ->pluck('opsi_jawaban_id', 'soal_id')
            ->toArray();

        $soals = Soal::with('opsiJawaban')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('tipe', 'posttest')
            ->paginate(2);

        return view('livewire.siswa.posttest.main', [
            'soals' => $soals,
            'sekolah' => $user->sekolah->nama_sekolah ?? 'Pengunjung',
        ]);
    }
}