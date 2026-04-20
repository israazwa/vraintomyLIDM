<section class="bg-gray-800 min-h-screen p-6 text-gray-200">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold mb-6 text-white">Manajemen Chat Seluruh Sekolah</h2>

        @if(session()->has('success'))
            <div class="bg-green-600 text-white p-3 rounded mb-4 shadow">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg shadow">
            <table class="table-auto w-full border-collapse">
                <thead>
                    <tr class="bg-gray-700 text-gray-300">
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Sekolah</th>
                        <th class="px-4 py-2 text-left">User</th>
                        <th class="px-4 py-2 text-left">Isi Chat</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($chats as $chat)
                    <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                        <td class="px-4 py-2">{{ $chat->id }}</td>
                        <td class="px-4 py-2">{{ $chat->sekolah?->nama_sekolah }}</td>
                        <td class="px-4 py-2">{{ $chat->user?->name }}</td>
                        <td class="px-4 py-2">{{ $chat->content }}</td>
                        <td class="px-4 py-2">
                            <button wire:click="confirmDelete({{ $chat->id }})"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $chats->links() }}
        </div>

        @if($confirmingDelete)
            <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-60">
                <div class="bg-gray-900 p-6 rounded-lg shadow-lg w-96">
                    <p class="text-gray-200 mb-4">Yakin hapus chat ini?</p>
                    <div class="flex justify-end gap-3">
         <button wire:click="delete"
        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
    Ya
</button>
                        <button wire:click="$set('confirmingDelete', false)"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>