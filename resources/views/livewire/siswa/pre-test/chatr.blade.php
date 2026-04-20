<main class="max-w-6xl mx-auto p-8 mt-7">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Kolom kiri: Hasil Pretest -->
        <div class=" py-2 rounded-md items-center align-middle">
            <h2 class="text-3xl font-bold text-center text-white mb-6">Hasil Pretest</h2>

            <div class="bg-gray-700 text-white p-6 rounded-xl shadow-2xl max-w-xl mx-auto">

                <!-- Body -->
                <p class="text-xl mb-2">Halo, <span class="font-semibold">{{ $user->name }}</span></p>
                <p class="text-white mb-5 font-semibold">
                    Anda telah mengerjakan pretest pada 
                    <span class="text-orange-300">{{ $created->format('d M Y H:i') }}</span>
                </p>

                <div class="bg-gray-900 border-dashed border-white px-6 py-4 rounded-lg inline-block shadow-lg mb-4">
                    <p class="text-xl font-extrabold text-pink-400 tracking-wide">
                        Nilai Pretest Anda: {{ $nilai }}
                    </p>
                </div>

                <!-- Feedback -->
                @if ($nilai < 25)
                    <p class="mt-4 text-red-400 font-semibold">
                        Nilai Anda masih sangat rendah. Jangan berkecil hati, ini kesempatan untuk mulai belajar lebih tekun.
                    </p>
                @elseif ($nilai < 50)
                    <p class="mt-4 text-orange-400 font-semibold">
                        Nilai Anda belum memuaskan. Tetap semangat, terus berusaha dan tingkatkan pemahaman Anda.
                    </p>
                @elseif ($nilai < 75)
                    <p class="mt-4 text-yellow-400 font-semibold">
                        Nilai Anda cukup baik. Pertahankan usaha yang sudah dilakukan dan jangan ragu untuk memperdalam materi.
                    </p>
                @else
                    <p class="mt-4 text-green-400 font-semibold">
                        Selamat atas pencapaian ini, jangan lupa untuk terus belajar!
                    </p>
                @endif
                    
                <!-- Footer -->
                <div class="mt-6 text-sm text-gray-300 border-t border-gray-500 pt-3">
                    <p class="text-sm text-gray-400 text-justify mb-1">Nilai Anda telah terekam, bila Anda ingin mengulang atau terjadi kesalahan dalam pengerjaan silahkan menguhungi admin <span class="uppercase">{{ $user->sekolah->nama_sekolah }}</span></p>
                    <p class="text-right">VRaintomy Team</p>
                </div>
            </div>
           <div class="mt-6 py-3 rounded-md flex justify-center gap-4">
                <a href="{{ route('home') }}"
                class="px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-lg hover:from-orange-600 hover:to-orange-700 transition">
                    Kembali ke Halaman Utama
                </a>
                <a href="{{ route('otak3d') }}"
                class="px-6 py-3 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-semibold rounded-lg hover:from-orange-600 hover:to-orange-700 transition">
                    Pergi ke Materi
                </a>
            </div>
        </div>

        <!-- Kolom kanan: Chat antar siswa -->
        <div>
            <h2 class="text-3xl font-bold text-center text-white">
                Chat Siswa
            </h2>
            <p class="text-md text-center text-white font-semibold uppercase">{{ $user->sekolah->nama_sekolah ?? '' }}</p>

            <div class="bg-gray-800 text-white p-6 rounded-xl h-[500px] flex flex-col">
            @if(!$chatEnabled)
                <div class="p-4 bg-red-600 text-white rounded-lg mb-4 text-center">
                    Chat telah dinonaktifkan oleh admin.
                </div>
            @else
                <div id="chat-container" class="flex-1 overflow-y-auto space-y-4 mb-4">
                    @forelse ($messages as $message)
                        <div class="flex {{ $message->user_id == $user->id ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs p-3 rounded-lg
                                {{ $message->user_id == $user->id ? 'bg-pink-600 text-right' : 'bg-orange-700 text-left' }}">
                                <p class="text-sm font-semibold">{{ $message->user->name }}</p>
                                <p>{{ $message->content }}</p>
                                <span class="text-xs text-gray-300 block">
                                    {{ $message->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 bg-gray-700 text-center rounded-lg">
                            <p class="text-gray-300 font-semibold">Belum ada chat...</p>
                        </div>
                    @endforelse
                </div>
            @endif

                <!-- Form kirim pesan -->
                <form wire:submit.prevent="sendMessage" class="flex space-x-2">
                    <input type="text" wire:model="newMessage"
                           class="flex-1 px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Tulis pesan...">
                    <button type="submit"
                            class="px-4 py-2 bg-pink-600 rounded-lg text-white font-semibold hover:bg-pink-700 transition">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script>
    // fungsi untuk scroll ke bawah
    function scrollToBottom() {
        const chatContainer = document.getElementById('chat-container');
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    }
    document.addEventListener('DOMContentLoaded', scrollToBottom);
    document.addEventListener("livewire:update", scrollToBottom);
</script>

@include('livewire.layout.footer')
</main>