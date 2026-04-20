<?php

namespace App\Livewire\Siswa\Posttest;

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

        // Ambil hasil posttest siswa
        $hasil = HasilTest::where('user_id', $this->user->id)
            ->where('sekolah_id', $this->user->sekolah_id)
            ->first();

        // Kalau belum ada hasil, redirect balik ke posttest
        if (!$hasil || $hasil->nilai_posttest === null) {
            return redirect()->route('posttest.main')
                ->with('error', 'Anda belum mengerjakan posttest.');
        }

        $this->nilai = $hasil->nilai_posttest;
        $this->created_at = $hasil->created_at;

        // Ambil pesan chat terbaru (global, tanpa filter sekolah)
        $this->messages = Chat::with('user')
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
            // sekolah_id boleh tetap disimpan, tapi tidak dipakai filter
            'sekolah_id' => $this->user->sekolah_id,
            'content' => $this->newMessage,
        ]);

        $this->newMessage = '';

        // refresh messages (global)
        $this->messages = Chat::with('user')
            ->latest()
            ->take(20)
            ->get()
            ->reverse();

        $this->dispatch('messageSent');
    }

    public function render()
    {
        return view('livewire.siswa.posttest.chatr', [
            'user' => $this->user,
            'nilai' => $this->nilai,
            'messages' => $this->messages,
            'created' => $this->created_at,
        ]);
    }
}