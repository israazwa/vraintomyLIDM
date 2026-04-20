<?php

namespace App\Http\Controllers\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\requestAdmin as AdminRequest;
use App\Models\User;

class requestAdmin extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'nip_nik' => 'required|string|max:50|unique:admin_requests,nip_nik',
            'email' => 'required|email|unique:admin_requests,email',
            'sekolah' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        // Buat password random 8 karakter huruf kapital + angka
        $randomPassword = Str::upper(Str::random(8));

        // Cek apakah user sudah ada
        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            // Kalau belum ada, buat user baru
            $user = User::create([
                'name' => $validated['nama_guru'],
                'email' => $validated['email'],
                'password' => Hash::make($randomPassword),
            ]);
        }

        // Simpan permintaan admin
        $requestAdmin = AdminRequest::create([
            'nama_guru' => $validated['nama_guru'],
            'nip_nik' => $validated['nip_nik'],
            'email' => $validated['email'],
            'sekolah' => $validated['sekolah'],
            'catatan' => $randomPassword,
            'status_permintaan' => 'menunggu',
            'persetujuan_superadmin' => 'belum',
            'persetujuan_sekolah' => 'belum',
        ]);

        try {
            // Kirim email ke guru (pemohon)
            Mail::send('email.adminreq.permintaan', [
                'nama' => $requestAdmin->nama_guru,
                'email' => $requestAdmin->email,
                'sekolah' => $requestAdmin->sekolah,
            ], function ($message) use ($requestAdmin) {
                $message->to($requestAdmin->email)
                    ->subject('Permintaan Admin Baru');
            });

            // Kirim email ke Superadmin
            Mail::send('email.adminreq.notifAdmin', ['req' => $requestAdmin], function ($message) {
                $message->to(env('MAIL_TO'))->subject('Permintaan Admin Baru');
            });


            return redirect()->back()->with('success', 'Permintaan permohonan menjadi admin berhasil dikirim. Anda akan menerima email notifikasi setelah permintaan Anda ditinjau oleh tim.');
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email permintaan admin: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Permintaan admin tersimpan, tetapi email gagal dikirim. Silakan hubungi administrator.');
        }
    }
}