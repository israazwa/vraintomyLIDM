<?php

namespace App\Livewire\Admin;

use App\Models\setting;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


use Livewire\Attributes\Layout;
#[Layout('layouts.admin')]
class Dashboard extends Component
{
    use WithPagination;
    public function render()
    {
        $user = Auth::user();

        // Ambil nama sekolah
        $sekolah = DB::table('sekolahs')
            ->where('kode_unik', $user->kode_unik)
            ->value('nama_sekolah') ?? 'null';

        // Ambil passing score dari tabel settings
        $setting = DB::table('settings')
            ->where('sekolah_id', $user->sekolah_id)
            ->first();

        $passingPre = $setting->passing_score_pretest ?? 70;
        $passingPost = $setting->passing_score_posttest ?? 70;

        // Hitung jumlah user dengan sekolah sama
        $jumlahUser = DB::table('users')
            ->where('kode_unik', $user->kode_unik)
            ->count();

        // Ambil daftar user (nama + email)
        $users = DB::table('users')
            ->where('kode_unik', $user->kode_unik)
            ->select('name', 'email', 'created_at', 'id')
            ->get();

        $usersni = DB::table('users')
            ->where('kode_unik', $user->kode_unik)
            ->select('id', 'name', 'email', 'created_at')
            ->orderByDesc('created_at')
            ->paginate(5);

        // Hitung jumlah siswa lolos pretest/posttest sesuai passing score admin
        $jumlahLolosPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('nilai_pretest', '>=', $passingPre)
            ->count();

        $jumlahLolosPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('nilai_posttest', '>=', $passingPost)
            ->count();

        $jumlahLolosPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('nilai_pretest', '>=', $passingPre)
            ->count();

        $jumlahTidakLolosPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('nilai_pretest', '<', $passingPre)
            ->count();

        $jumlahLolosPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('nilai_posttest', '>=', $passingPost)
            ->count();

        $jumlahTidakLolosPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->where('nilai_posttest', '<', $passingPost)
            ->count();

        // Ambil rata-rata nilai pretest & posttest
        $avgPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->avg('nilai_pretest');

        $avgPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->avg('nilai_posttest');

        // Ambil nilai tertinggi & terendah pretest
        $maxPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->max('nilai_pretest');

        $minPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->min('nilai_pretest');

        // Ambil nilai tertinggi & terendah posttest
        $maxPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->max('nilai_posttest');

        $minPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->min('nilai_posttest');

        // Ambil rata-rata nilai pretest & posttest
        $avgPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->avg('nilai_pretest');

        $avgPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->avg('nilai_posttest');

        // Ambil nilai tertinggi & terendah pretest
        $maxPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->max('nilai_pretest');

        $minPretest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->min('nilai_pretest');

        // Ambil nilai tertinggi & terendah posttest
        $maxPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->max('nilai_posttest');

        $minPosttest = DB::table('hasil_tests')
            ->where('sekolah_id', $user->sekolah_id)
            ->min('nilai_posttest');


        return view('livewire.admin.dashboard', [
            'maxPosttest' => $maxPosttest,
            'minPretest' => $minPretest,
            'minPosttest' => $minPosttest,
            'maxPretest' => $maxPretest,
            'avgPretest' => $avgPretest,
            'avgPosttest' => $avgPosttest,
            'setting' => $setting,

            'nama' => $user->name,
            'sekolah' => $sekolah,
            'jumlahUser' => $jumlahUser,
            'users' => $users,
            'usersni' => $usersni,
            'passingPre' => $passingPre,
            'passingPost' => $passingPost,
            'jumlahLolosPretest' => $jumlahLolosPretest,
            'jumlahLolosPosttest' => $jumlahLolosPosttest,
            'jumlahTidakLolosPretest' => $jumlahTidakLolosPretest,
            'jumlahTidakLolosPosttest' => $jumlahTidakLolosPosttest,

        ]);
    }
}