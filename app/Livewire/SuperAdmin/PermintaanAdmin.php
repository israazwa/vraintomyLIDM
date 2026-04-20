<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\RequestAdmin;
use App\Models\Sekolah;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.SprAdmin')]
class PermintaanAdmin extends Component
{
    use WithPagination;

    public function approve($id)
    {
        $req = RequestAdmin::find($id);
        if ($req) {
            $req->status = 'disetujui';
            $req->save();
        }
    }

    public function reject($id)
    {
        $req = RequestAdmin::find($id);
        if ($req) {
            $req->status = 'ditolak';
            $req->save();
        }
    }

    public function render()
    {
        $requests = DB::table('admin_requests')
            ->leftJoin('sekolahs', 'admin_requests.sekolah', '=', 'sekolahs.nama_sekolah')
            ->select('admin_requests.*', 'sekolahs.kode_unik')
            ->latest('admin_requests.created_at')
            ->paginate(10);

        return view('livewire.super-admin.permintaan-admin', [
            'requests' => $requests,
        ]);
    }

}