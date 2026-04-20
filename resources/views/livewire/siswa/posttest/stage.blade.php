<div>
    <div class="bg-red-900/40 flex justify-center items-start py-12 px-6 md:px-12">
        <style>
            .blink {
                animation: blinkAnim 2s infinite;
            }
            @keyframes blinkAnim {
                0% { opacity: 1; }
                50% { opacity: 0; }
                100% { opacity: 1; }
            }
        </style>
        <div class="w-full md:w-2/3 lg:w-1/2 bg-gray-900/40 border-dashed border-2 border-red-900 rounded-xl p-10 text-gray-100">
            
            <!-- Judul -->
            <h1 class="text-2xl font-extrabold text-center mb-8 text-white">
                Selamat Datang <?= $nama; ?> <br>
                <span class="uppercase text-orange-500">
                    {{ $sekolah }}
                </span>
            </h1>

            <!-- Kondisi tampilkan paragraf -->
            @if($sekolah && $sekolah !== 'guest')
                <p class="leading-relaxed mb-4 text-justify">
                    Posttest ini akan terekam secara otomatis dan hasilnya akan dikirimkan kepada admin sekolah.
                    Setiap peserta hanya diberikan kesempatan <strong class="text-red-500">satu kali</strong> untuk mengerjakan posttest ini.
                    Pastikan Anda sudah siap sebelum memulai.
                </p>
                <p class="leading-relaxed mb-8 text-justify">
                    <span class="text-red-500 blink">Posttest ini hanya dapat dikerjakan <strong>satu kali</strong></span>.  
                    Hasil pengerjaan akan terekam dan dikirimkan kepada admin {{ strtoupper($sekolah) }}.
                    <span class="text-orange-600">Jika Anda ingin mengulang atau mengalami kendala, silakan hubungi admin.</span>
                </p>
            @elseif($sekolah === 'guest')
                <p class="leading-relaxed mb-8 text-justify">
                    Anda masuk sebagai <span class="font-bold text-orange-600">pengunjung guest</span>.  
                    <span class="text-red-500 blink">Posttest ini hanya dapat dikerjakan <strong>satu kali</strong></span>.  
                    Hasil pengerjaan akan terekam, namun tidak dikirimkan ke sekolah tertentu.  
                    Jika Anda ingin mengulang atau mengalami kendala, silakan hubungi pihak 
                    <a href="https://dinus.ac.id/" class="text-blue-500 font-semibold hover:text-blue-800">Universitas Dian Nuswantoro</a> 
                    untuk informasi lebih lanjut.
                </p>
            @else
                <p class="leading-relaxed mb-8 text-justify">
                    Anda masuk sebagai <span class="font-bold text-orange-600">pengunjung</span>.  
                    <span class="text-red-500 blink">Posttest ini hanya dapat dikerjakan <strong>satu kali</strong></span>.  
                    Jika Anda ingin mengulang atau mengalami kendala, silakan hubungi pihak 
                    <a href="https://dinus.ac.id/" class="text-blue-500 font-semibold hover:text-blue-800">Universitas Dian Nuswantoro</a> 
                    untuk informasi lebih lanjut.
                </p>
            @endif

            <!-- Tujuan Pembelajaran -->
            <div class="bg-gray-700 border border-gray-600 rounded-lg p-6 mb-10">
                <h2 class="text-xl font-semibold text-blue-300 mb-3">Tujuan Posttest</h2>
                <ul class="list-disc list-inside space-y-2 text-gray-200">
                    <li>Mengevaluasi pemahaman peserta setelah mengikuti modul pembelajaran.</li>
                    <li>Mengukur tingkat pencapaian kompetensi yang telah dipelajari.</li>
                    <li>Memberikan umpan balik kepada peserta dan admin sekolah terkait hasil belajar.</li>
                </ul>
            </div>

            <!-- Tombol Mulai -->
            <div class="flex justify-center mt-8 gap-8">
                <!-- Tombol Kiri: Balik ke Modul -->
                <a href="{{ route('otak3d') }}"
                   class="bg-blue-700 hover:bg-green-800 text-white font-medium p-4 rounded-lg shadow-md transition duration-200">
                    Kembali ke Modul
                </a>

                <!-- Tombol Kanan: Mulai Posttest -->
                <a href="{{ route('posttest.main') }}"
                   class="bg-red-600 hover:bg-red-700 text-white font-medium p-4 rounded-lg shadow-md transition duration-200">
                    Mulai Mengerjakan
                </a>
            </div>
        </div>
    </div>

    @include('livewire.layout.footer')
</div>