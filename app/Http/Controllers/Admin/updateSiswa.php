<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class updateSiswa extends Controller
{
    //
    public function resetPretest($userId)
    {
        try {
            DB::table('hasil_tests')
                ->where('user_id', $userId)
                ->update([
                    'nilai_pretest' => null,
                    'updated_at' => now(),
                ]);

            DB::table('jawaban_siswa')
                ->where('user_id', $userId)
                ->where('tipe', 'pretest')
                ->delete();

            return redirect()->back()->with('success', 'Pretest siswa berhasil direset.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mereset pretest.');
        }
    }

    public function resetPosttest($userId)
    {
        try {
            DB::table('hasil_tests')
                ->where('user_id', $userId)
                ->update([
                    'nilai_posttest' => null,
                    'updated_at' => now(),
                ]);

            DB::table('jawaban_siswa')
                ->where('user_id', $userId)
                ->where('tipe', 'posttest')
                ->delete();

            return redirect()->back()->with('success', 'Posttest siswa berhasil direset.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mereset posttest.');
        }
    }
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return redirect()->back()->with('success', 'User berhasil ditendang dari sistem.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menendang user.');
        }
    }
    public function updateKKM(Request $request)
    {
        $request->validate([
            'passing_score_pretest' => 'nullable|integer|min:0|max:100',
            'passing_score_posttest' => 'nullable|integer|min:0|max:100',
        ]);
        $user = Auth::user();
        $ids = $user->sekolah_id;

        try {
            DB::table('settings')->updateOrInsert(
                ['sekolah_id' => $ids],
                [
                    'passing_score_pretest' => $request->passing_score_pretest,
                    'passing_score_posttest' => $request->passing_score_posttest,
                    'updated_at' => now(),
                ]
            );

            return redirect()->back()->with('success', 'Passing score berhasil diperbarui.');
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Gagal update passing score: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui passing score.');
        }
    }
}
