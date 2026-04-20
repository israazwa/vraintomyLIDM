<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use App\Models\hasiltest;
use App\Models\User;
use App\Models\Sekolah;
use App\Models\chat;

use Livewire\Attributes\Layout;
#[Layout('layouts.SprAdmin')]
class DetailSekolah extends Component
{
    public $school;
    public $students;
    public $chats;
    public $pretests;
    public $posttests;

    public function kickUser($userId)
    {
        $user = User::findOrFail($userId);
        // misalnya kita hapus relasi sekolah
        $user->sekolah_id = null;
        $user->save();

        // refresh daftar siswa
        $this->students = User::where('sekolah_id', $this->school->id)->get();
    }
    public function mount($id)
    {
        $this->school = Sekolah::findOrFail($id);
        $this->students = User::where('sekolah_id', $id)->get();
        $this->chats = Chat::where('sekolah_id', $id)->get();
        $this->pretests = HasilTest::where('sekolah_id', $id)->whereNotNull('nilai_pretest')->get();
        $this->posttests = HasilTest::where('sekolah_id', $id)->whereNotNull('nilai_posttest')->get();
    }

    public function render()
    {
        return view('livewire.super-admin.detail-sekolah');
    }
}
