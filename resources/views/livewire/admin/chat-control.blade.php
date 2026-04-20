<div class="max-w-4xl mx-auto min-h-screen p-6 bg-gray-800 text-white rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold mb-4 text-center">
        Chat Siswa - {{ Auth::user()->sekolah->nama_sekolah }}
    </h2>

    <div class="flex justify-center mb-6">
        <button wire:click="toggleChat"
                class="px-4 py-2 rounded-lg font-semibold
                       {{ $chatEnabled ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700' }}">
            {{ $chatEnabled ? 'Chat Aktif (Klik untuk Nonaktifkan)' : 'Chat Nonaktif (Klik untuk Aktifkan)' }}
        </button>
    </div>

    @if(!$chatEnabled)
        <div class="p-4 bg-red-600 text-white rounded-lg mb-4 text-center">
            Chat telah dinonaktifkan oleh admin.
        </div>
    @else
        <div class="space-y-4 max-h-[500px] overflow-y-auto">
            @forelse ($messages as $message)
                <div class="flex justify-between items-start bg-gray-700 p-4 rounded-lg shadow-md">
                    <div>
                        <p class="font-semibold">{{ $message->user->name }}</p>
                        <p>{{ $message->content }}</p>
                        <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    <button wire:click="deleteMessage({{ $message->id }})"
                            class="px-3 py-1 bg-red-600 hover:bg-red-700 rounded-md text-sm font-semibold">
                        Hapus
                    </button>
                </div>
            @empty
                <div class="p-4 bg-gray-600 text-center rounded-lg">
                    <p class="text-gray-200 font-semibold">Belum ada chat yang tersedia.</p>
                </div>
            @endforelse
        </div>
    @endif
</div>