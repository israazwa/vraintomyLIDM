<?php

namespace App\Livewire\Registration;

use Livewire\Component;

use Livewire\Attributes\Layout;
#[Layout('layouts.guest')]
class LoginSuperadmin extends Component
{
    public function render()
    {
        return view('livewire.registration.login-superadmin');
    }
}
