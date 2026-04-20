<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class ManagemetUsers extends Component
{
    public function render()
    {
        $user = Auth::user();
        $kode = $user->kode_unik;

        // Ambil data user + nilai pretest/posttest
        $usersni = DB::table('users')
            ->leftJoin('hasil_tests', 'users.id', '=', 'hasil_tests.user_id')
            ->where('users.kode_unik', $kode)
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.created_at',
                'role',
                'hasil_tests.nilai_pretest',
                'hasil_tests.nilai_posttest'
            )
            ->orderByDesc('users.created_at')
            ->paginate(10);

        return view('livewire.admin.managemet-users', [
            'usersni' => $usersni,
        ]);
    }
} ?>