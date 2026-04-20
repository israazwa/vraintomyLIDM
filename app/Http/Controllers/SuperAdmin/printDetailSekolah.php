<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\hasiltest as HasilTest;
use App\Models\Sekolah;
use App\Models\User;
use App\Models\chat;
use Barryvdh\DomPDF\Facade\Pdf;

class printDetailSekolah extends Controller
{
    public function printPdf($id)
    {
        $school = Sekolah::with('admin')->findOrFail($id);
        $students = User::where('sekolah_id', $id)->get();
        $chatsCount = Chat::where('sekolah_id', $id)->count();
        $tests = HasilTest::where('sekolah_id', $id)->get();

        $pdf = Pdf::loadView('email.superAdmin.detailSekolah', compact('school', 'students', 'tests', 'chatsCount'));
        return $pdf->stream('detail_sekolah_' . $school->nama_sekolah . '.pdf');
    }
}

