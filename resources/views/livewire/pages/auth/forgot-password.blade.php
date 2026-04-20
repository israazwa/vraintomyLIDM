<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div>
    @include('livewire.welcome.navigation')
    <div class="min-h-screen bg-gray-800 flex items-center justify-center">
        <div class="w-full max-w-md bg-gray-900 rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-white mb-4">Reset Password</h2>

            <div class="mb-4 text-sm text-gray-400">
                {{ __('Lupa password? Tidak masalah. Masukkan email Anda dan kami akan mengirimkan link reset password.') }}
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form wire:submit="sendPasswordResetLink" class="space-y-4">
                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
                    <x-text-input 
                        wire:model="email" 
                        id="email" 
                        class="block mt-1 w-full bg-gray-700 text-white border border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        type="email" 
                        name="email" 
                        required 
                        autofocus 
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                        {{ __('Kirim Link Reset Password') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
@include('livewire.layout.footer')
</div>
