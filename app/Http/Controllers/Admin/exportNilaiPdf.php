<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HasilTest;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class exportNilaiPdf extends Controller
{
    public function cetakPdf()
    {
        $user = Auth::user();

        $hasilTests = HasilTest::where('sekolah_id', $user->sekolah_id)
            ->with('user')
            ->get();

        // gunakan dompdf atau laravel-snappy untuk generate PDF
        $pdf = Pdf::loadView('email.cetakNilai', compact('hasilTests'));
        return $pdf->download('nilai-siswa.pdf');
    }

}
