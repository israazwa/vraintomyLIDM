<?php

namespace App\Livewire\Admin;

use App\Models\Chat;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class ChatControl extends Component
{
    public $messages;
    public $chatEnabled;

    public function mount()
    {
        $user = Auth::user();

        // Ambil semua chat dari sekolah admin
        $this->messages = Chat::with('user')
            ->where('sekolah_id', $user->sekolah_id)
            ->latest()
            ->get();

        // Ambil setting chat
        $setting = Setting::where('sekolah_id', $user->sekolah_id)->first();
        $this->chatEnabled = $setting ? $setting->chat_enabled : false;
    }

    public function deleteMessage($id)
    {
        $chat = Chat::find($id);

        if ($chat) {
            $chat->delete();
            $this->messages = Chat::with('user')
                ->where('sekolah_id', Auth::user()->sekolah_id)
                ->latest()
                ->get();
        }
    }

    public function toggleChat()
    {
        $setting = Setting::firstOrCreate(
            ['sekolah_id' => Auth::user()->sekolah_id],
            ['chat_enabled' => true]
        );

        $setting->chat_enabled = !$setting->chat_enabled;
        $setting->save();

        $this->chatEnabled = $setting->chat_enabled;
    }

    public function render()
    {
        return view('livewire.admin.chat-control', [
            'messages' => $this->messages,
            'chatEnabled' => $this->chatEnabled,
        ]);
    }
}