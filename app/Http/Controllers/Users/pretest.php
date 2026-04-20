<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Soal;
use App\Models\jawaban_siswa as JawabanSiswa;
use App\Models\hasiltest as HasilTest;


class pretest extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|array',
        ], [
            'jawaban.required' => 'Masih ada soal yang belum dijawab.',
            'jawaban.array' => 'Format jawaban tidak sesuai.',
        ]);

        $user = Auth::user();

        // Simpan jawaban siswa
        foreach ($request->jawaban as $soalId => $opsiId) {
            $soal = Soal::find($soalId);

            if ($soal) {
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
            }
        }

        // Hitung total soal pretest
        $totalSoal = Soal::where('sekolah_id', $user->sekolah_id)
            ->where('tipe', 'pretest')
            ->count();

        // Hitung jumlah soal yang sudah dijawab
        $jumlahJawaban = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'pretest')
            ->count();

        // Jika ada soal belum dijawab, return dengan error
        if ($jumlahJawaban < $totalSoal) {
            return redirect()->back()->withErrors(['msg' => 'Masih ada soal yang belum dijawab.']);
        }

        // Hitung jawaban benar
        $jawabanBenar = JawabanSiswa::where('user_id', $user->id)
            ->where('tipe', 'pretest')
            ->whereHas('opsiJawaban', function ($q) {
                $q->where('is_correct', true);
            })
            ->count();

        $nilaiPretest = $totalSoal > 0 ? round(($jawabanBenar / $totalSoal) * 100) : 0;

        // Update hasil test
        HasilTest::updateOrCreate(
            [
                'user_id' => $user->id,
                'sekolah_id' => $user->sekolah_id,
            ],
            [
                'nilai_pretest' => $nilaiPretest,
            ]
        );

        return redirect()->route('pretestchat')->with('success', 'Jawaban pretest berhasil disimpan');
    }
}

