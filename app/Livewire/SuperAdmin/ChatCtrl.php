<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Chat;


use Livewire\Attributes\Layout;
#[Layout('layouts.SprAdmin')]
class ChatCtrl extends Component
{
    use WithPagination;

    public $confirmingDelete = false;
    public $chatIdBeingDeleted;

    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function render()
    {
        $chats = Chat::with(['user', 'sekolah'])->latest()->paginate(10);
        $data = [
            'chats' => $chats,
        ];
        return view('livewire.super-admin.chat-ctrl', $data);
    }
    public function confirmDelete($id)
    {
        $this->confirmingDelete = true;
        $this->chatIdBeingDeleted = $id;
    }

    public function delete()
    {
        Chat::findOrFail($this->chatIdBeingDeleted)->delete();
        $this->confirmingDelete = false;
        $this->chatIdBeingDeleted = null;
        session()->flash('success', 'Chat berhasil dihapus');
    }

}
