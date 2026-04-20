<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sekolah as School;
use App\Models\Soal;
use Illuminate\Support\Facades\Auth;

class crudPretest extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'opsi' => 'required|array|min:2',
            'jawaban_benar' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,pdf',
        ]);


        $user = Auth::user();
        $schoolId = $user->sekolah_id;

        // buat soal dulu
        $soal = Soal::create([
            'sekolah_id' => $schoolId,
            'judul' => $request->pertanyaan,
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();

            $destinationPath = public_path('soal/' . $schoolId);
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $filename);
            $soal->update([
                'image' => 'soal/' . $schoolId . '/' . $filename
            ]);
        }

        // simpan opsi jawaban
        foreach ($request->opsi as $index => $text) {
            $opsi = $soal->opsijawaban()->create([
                'teks' => $text,
                'is_correct' => ($index == $request->jawaban_benar),
            ]);

            // kalau ini jawaban benar, simpan id ke soal
            if ($index == $request->jawaban_benar) {
                $soal->update(['jawaban_benar_id' => $opsi->id]);
            }
        }

        return redirect()->route('admin.pretest', $schoolId)
            ->with('success', 'Soal berhasil ditambahkan untuk sekolah ' . $user->sekolah->nama);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
            'opsi' => 'required|array|min:2',
            'jawaban_benar' => 'required|integer',
        ]);

        $soal = Soal::findOrFail($id);

        $soal->update([
            'judul' => $request->pertanyaan,
        ]);

        $soal->opsiJawaban()->update(['is_correct' => false]);

        $jawabanBenarFound = false;

        foreach ($request->opsi as $opsiId => $text) {
            $opsi = $soal->opsiJawaban()->where('id', $opsiId)->first();
            if ($opsi) {
                $opsi->update([
                    'teks' => $text,
                    'is_correct' => ($opsiId == $request->jawaban_benar),
                ]);

                if ($opsiId == $request->jawaban_benar) {
                    $jawabanBenarFound = true;
                    $soal->update(['jawaban_benar_id' => $opsi->id]);
                }
            } else {
                return back()->withErrors(['opsi' => "Opsi dengan ID {$opsiId} tidak ditemukan."]);
            }
        }

        if (!$jawabanBenarFound) {
            return back()->withErrors(['jawaban_benar' => 'Jawaban benar tidak sesuai dengan opsi yang tersedia.']);
        }

        return back()->with('success', 'Soal pretest berhasil diupdate');
    }

    public function destroy($id)
    {
        $soal = Soal::findOrFail($id);
        $soal->opsiJawaban()->delete();
        $soal->delete();

        return back()->with('success', 'Soal berhasil dihapus');
    }
}
