<?php

namespace App\Livewire\Siswa\PreTest;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\HasilTest;
use App\Models\Chat;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Chatr extends Component
{
    public $user;
    public $nilai;
    public $messages;
    public $newMessage = '';
    public $created_at;

    public function mount()
    {
        $this->user = Auth::user();

        // Ambil hasil pretest siswa
        $hasil = HasilTest::where('user_id', $this->user->id)
            ->where('sekolah_id', $this->user->sekolah_id)
            ->first();

        if (!$hasil || $hasil->nilai_pretest === null) {
            return redirect()->route('pretest.main')
                ->with('error', 'Anda belum mengerjakan pretest.');
        }

        $this->nilai = $hasil->nilai_pretest;
        $this->created_at = $hasil->created_at;

        // Ambil setting sekolah
        $setting = \App\Models\Setting::where('sekolah_id', $this->user->sekolah_id)->first();

        if (!$setting || !$setting->chat_enabled) {
            // Jika chat dinonaktifkan, jangan load pesan
            $this->messages = collect(); // kosongkan
            session()->flash('error', 'Chat telah dinonaktifkan oleh admin.');
            return;
        }

        // Ambil pesan chat terbaru jika chat aktif
        $this->messages = Chat::with('user')
            ->where('sekolah_id', $this->user->sekolah_id)
            ->latest()
            ->take(20)
            ->get()
            ->reverse();
    }

    public function sendMessage()
    {
        if (trim($this->newMessage) === '') {
            return;
        }

        Chat::create([
            'user_id' => $this->user->id,
            'sekolah_id' => $this->user->sekolah_id,
            'content' => $this->newMessage,
        ]);

        $this->newMessage = '';

        // refresh messages
        $this->messages = Chat::with('user')
            ->where('sekolah_id', $this->user->sekolah_id)
            ->latest()
            ->take(20)
            ->get()
            ->reverse();

        $this->dispatch('messageSent');

    }


    public function render()
    {
        $setting = \App\Models\Setting::where('sekolah_id', $this->user->sekolah_id)->first();
        $chatEnabled = $setting ? $setting->chat_enabled : false;

        return view('livewire.siswa.pre-test.chatr', [
            'user' => $this->user,
            'nilai' => $this->nilai,
            'messages' => $this->messages,
            'created' => $this->created_at,
            'chatEnabled' => $chatEnabled, // kirim ke view
        ]);
    }
}