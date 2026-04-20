<?php

namespace App\Livewire\Siswa;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

use Livewire\Attributes\Layout;
#[Layout('layouts.app')]
class Home extends Component
{
    public function render()
    {
        $data = [
            'nama' => Auth::user()->name,
        ];
        return view('livewire.siswa.home', $data);
    }
}
