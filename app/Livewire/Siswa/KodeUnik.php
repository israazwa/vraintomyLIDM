<?php

namespace App\Livewire\Siswa;

use Livewire\Component;

use Livewire\Attributes\Layout;
#[Layout('layouts.guest')]
class KodeUnik extends Component
{
    public function render()
    {
        return view('livewire.siswa.kode-unik');
    }
}
