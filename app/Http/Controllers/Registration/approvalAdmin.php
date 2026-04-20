<?php

namespace App\Http\Controllers\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\requestAdmin;
use App\Models\Sekolah;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class approvalAdmin extends Controller
{
    //
    public function approve($id)
    {
        $req = requestAdmin::findOrFail($id);

        // Update status permintaan & persetujuan superadmin
        $req->status_permintaan = 'disetujui';
        $req->persetujuan_superadmin = 'disetujui';
        $req->save();

        // Cari user berdasarkan email
        $user = user::where('email', $req->email)->first();
        if ($user) {
            // Jika bukan superadmin, ubah role jadi admin
            if ($user->role !== 'superadmin') {
                $user->role = 'admin';
                $user->save();
            }
        }

        // Buat sekolah baru
        $kodeUnik = Str::upper(Str::random(7));
        $sekolah = Sekolah::create([
            'nama_sekolah' => $req->sekolah,
            'alamat' => $req->keterangan ?? '-',
            'admin_id' => $user ? $user->id : null,
            'kode_unik' => $kodeUnik,
            'password' => $req->catatan,
        ]);

        // Update sekolah_id user admin
        if ($user) {
            $user->sekolah_id = $sekolah->id;
            $user->kode_unik = $sekolah->kode_unik;
            $user->save();
        }

        $data = [
            'req' => $req,
            'kode_unik' => $kodeUnik
        ];

        // Kirim email notifikasi
        Mail::send('email.adminreq.diterima', $data, function ($message) use ($req) {
            $message->to($req->email)
                ->subject('Permintaan Admin Disetujui');
        });

        return redirect()->back()->with('success', 'Permintaan admin disetujui oleh superadmin, role user diperbarui, sekolah dibuat, dan email dikirim.');
    }

    public function reject($id)
    {
        $req = requestAdmin::findOrFail($id);
        $req->status_permintaan = 'ditolak';
        $req->persetujuan_superadmin = 'ditolak';
        $req->save();

        // Kirim email notifikasi
        Mail::send('email.adminreq.ditolak', ['req' => $req], function ($message) use ($req) {
            $message->to($req->email)
                ->subject('Permintaan Admin Ditolak');
        });

        return redirect()->back()->with('success', 'Permintaan admin ditolak oleh superadmin dan email dikirim.');
    }
    public function kick($id)
    {
        $req = requestAdmin::findOrFail($id);
        $user = User::where('email', $req->email)->first();

        if ($user) {
            if (method_exists($user, 'students')) {
                foreach ($user->students as $student) {
                    $student->delete();
                }
            }
            if (method_exists($user, 'sekolah')) {
                $user->sekolah()->delete();
            }
            $user->delete();
        }

        $req->status_permintaan = 'ditolak';
        $req->save();

        // Kirim email notifikasi
        Mail::send('email.adminreq.ditendang', ['req' => $req], function ($message) use ($req) {
            $message->to($req->email)
                ->subject('Akun Admin Ditendang');
        });

        return redirect()->back()->with('success', 'Admin beserta semua data terkait berhasil ditendang dan email notifikasi dikirim.');
    }
}
