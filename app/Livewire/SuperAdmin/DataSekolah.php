<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use App\Models\Sekolah;
use App\Models\User;
use App\Models\chat;
use App\Models\hasiltest;

use Livewire\Attributes\Layout;
#[Layout('layouts.SprAdmin')]
class DataSekolah extends Component
{
    public $selectedSchool;
    public $students = [];

    public function showStudents($schoolId)
    {
        $this->selectedSchool = Sekolah::find($schoolId);
        $this->students = User::where('sekolah_id', $schoolId)->get();
        $this->dispatch('openModal'); // trigger modal buka
    }


    public function render()
    {
        $schools = Sekolah::all()->map(function ($school) {
            return [
                'id' => $school->id, // tambahkan ini
                'nama_sekolah' => $school->nama_sekolah,
                'jumlah_siswa' => $school->users()->count(),
                'jumlah_chat' => $school->chats()->count(),
                'jumlah_pretest' => $school->hasilTests()->whereNotNull('nilai_pretest')->count(),
                'jumlah_posttest' => $school->hasilTests()->whereNotNull('nilai_posttest')->count(),
            ];
        });
        $data = [
            'schools' => $schools,
        ];
        return view('livewire.super-admin.data-sekolah', $data);
    }
}
