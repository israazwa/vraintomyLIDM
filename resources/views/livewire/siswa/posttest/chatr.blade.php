<main class="max-w-6xl mx-auto p-8 mt-7">
    <div class="grid grid-cols-1 gap-8">
        <!-- Kolom kiri: Hasil Posttest -->
        <div class="py-2 rounded-md items-center align-middle">
            <h2 class="text-3xl font-bold text-center text-white mb-6">Hasil Posttest</h2>

            <div class="bg-gray-700 text-white p-6 rounded-xl shadow-2xl max-w-xl mx-auto">

                <!-- Body -->
                <p class="text-xl mb-2">Halo, <span class="font-semibold">{{ $user->name }}</span></p>
                <p class="text-white mb-5 font-semibold">
                    Anda telah mengerjakan posttest pada 
                    <span class="text-orange-300">{{ $created->format('d M Y H:i') }}</span>
                </p>

                <div class="bg-gray-900 border-dashed text-center items-center justify-center border-white px-6 py-4 rounded-lg inline-block shadow-lg mb-4">
                    <p class="text-xl font-extrabold text-pink-400 tracking-wide text-center">
                        Nilai Posttest Anda: {{ $nilai }}
                    </p>
                </div>

                <!-- Feedback -->
                @if ($nilai < 25)
                    <p class="mt-4 text-red-400 font-semibold">
                        Nilai Anda masih sangat rendah. Jangan berkecil hati, ini kesempatan untuk memperbaiki pemahaman setelah belajar.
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
                        Selamat atas pencapaian ini, hasil belajar Anda sudah sangat baik!
                    </p>
                @endif
                    
                <!-- Footer -->
                <div class="mt-6 text-sm text-gray-300 border-t border-gray-500 pt-3">
                    <p class="text-sm text-gray-400 text-justify mb-1">
                        Nilai Anda telah terekam, bila Anda ingin mengulang atau terjadi kesalahan dalam pengerjaan silahkan menguhungi admin 
                        <span class="uppercase">{{ $user->sekolah->nama_sekolah }}</span>
                    </p>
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
    </div>

    @include('livewire.layout.footer')
</main>