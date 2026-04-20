<main class="min-h-screen">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
        <!-- Card Sekolah -->
        <div class="bg-gray-900 text-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold">Sekolah</h3>
            <p class="mb-2">{{strtoupper($sekolah)}}</p>
            <section>
            <div x-data="{ openModal: null }">
                <!-- Tombol buka modal Passing Score -->
                <div class="flex justify-center">
                    <button @click="openModal = 'passing-score'"
                            class="px-6 py-1 bg-pink-600 text-white font-semibold rounded-lg shadow-md hover:bg-pink-700 transition">
                        Atur Passing Score
                    </button>
                </div>

                <!-- Modal Passing Score -->
                <div x-show="openModal === 'passing-score'" 
                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
                    x-transition>
                    <div class="bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-md"
                        @click.away="openModal = null">
                        <h2 class="text-xl font-bold text-white mb-4 text-center">Atur Passing Score</h2>
                        <form action="{{ route('admin.passingScore.update') }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block mb-2 text-gray-300 font-semibold">Passing Score Pretest</label>
                                <input type="number" name="passing_score_pretest" required
                                    value="{{ $setting->passing_score_pretest ?? '' }}"
                                    class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 
                                            focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                    min="0" max="100" placeholder="0-100">
                            </div>

                            <div>
                                <label class="block mb-2 text-gray-300 font-semibold">Passing Score Posttest</label>
                                <input type="number" name="passing_score_posttest" required
                                    value="{{ $setting->passing_score_posttest ?? '' }}"
                                    class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 
                                            focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                    min="0" max="100" placeholder="0-100">
                            </div>

                            <div class="flex justify-end gap-3 mt-6">
                                <button type="button" @click="openModal = null"
                                        class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        </div>

        <!-- Card Jumlah Pengguna -->
        <div class="bg-gray-900 text-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold">Jumlah Pengguna</h3>
            <p class="mt-2">
                {{ $jumlahUser }}
                <span class="text-sm ml-2 text-gray-400">(termasuk Admin)</span>
            </p>
        </div>

        <!-- Card Lolos Pretest -->
        <div class="bg-gray-900 text-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold">Lolos Pretest</h3>
            <p class="mt-2">{{ $jumlahLolosPretest }}</p>
            <p class="bg-gray-300 w-2/3 ml-auto px-2 text-right text-sm rounded-sm text-gray-800">
                Nilai KKM Pretest: 
                <span class="text-orange-700 font-bold">{{ ($setting && $setting->passing_score_pretest) 
            ? ($setting->passing_score_pretest == 0 ? 70 : $setting->passing_score_pretest) 
            : 70 }}
            </span>
            </p>
        </div>

        <!-- Card Lolos Posttest -->
        <div class="bg-gray-900 text-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold">Lolos Posttest</h3>
            <p class="mt-2">{{ $jumlahLolosPosttest }}</p>
            <p class="bg-gray-300 w-2/3 ml-auto px-2 text-right text-sm rounded-sm text-gray-800">
                Nilai KKM Posttest: 
                <span class="text-orange-700 font-bold">{{ $passingPost }}</span>
            </p>
        </div>
    </div>

    <section class="mt-2">
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-600 text-white">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 rounded bg-red-600 text-white">
                {{ session('error') }}
            </div>
        @endif
    </section>
    <!-- Section Chart + Tabel -->
    
    <section class="mt-6">
    <h2 class="text-lg font-bold text-gray-200 mb-3">Statistik Nilai</h2>
    <table class="min-w-full text-sm text-gray-200 border-collapse">
        <thead>
            <tr class="bg-gray-700">
                <th class="px-3 py-2 text-center">Jenis Test</th>
                <th class="px-3 py-2 text-center">Rata-rata</th>
                <th class="px-3 py-2 text-center">Tertinggi</th>
                <th class="px-3 py-2 text-center">Terendah</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-t border-gray-600">
                <td class="px-3 py-2 text-center">Pretest</td>
                <td class="px-3 py-2 text-center">{{ number_format($avgPretest, 2) ?? '-' }}</td>
                <td class="px-3 py-2 text-center text-green-400">{{ $maxPretest ?? '-' }}</td>
                <td class="px-3 py-2 text-center text-red-400">{{ $minPretest ?? '-' }}</td>
            </tr>
            <tr class="border-t border-gray-600">
                <td class="px-3 py-2 text-center">Posttest</td>
                <td class="px-3 py-2 text-center">{{ number_format($avgPosttest, 2) ?? '-' }}</td>
                <td class="px-3 py-2 text-center text-green-400">{{ $maxPosttest ?? '-' }}</td>
                <td class="px-3 py-2 text-center text-red-400">{{ $minPosttest ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</section>


    <section class="flex flex-col lg:flex-row gap-8 mt-8">
        <!-- Chart di kiri -->
        <div class="bg-gray-900 rounded-lg shadow p-4" style="max-width:500px;">
            <canvas id="kelulusanChart"></canvas>
            <p class="text-sm font-serif text-gray-800 bg-gray-400 text-center rounded mt-3 p-2">jika chart tidak muncul, refresh</p>
        </div>

        <!-- Tabel di kanan -->
        <div class="bg-gray-900 p-4 rounded-lg shadow-md w-full">
            <h3 class="font-bold text-gray-100 text-center ">Preview Daftar Siswa</h3>
            <p class="font-semibold text-gray-400 text-sm text-center mb-3">paginate (5)</p>

            <!-- Wrapper agar tabel bisa di-scroll di mobile -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-gray-200 border-collapse">
                    <thead>
                        <tr class="bg-gray-700">
                            <th class="px-3 py-2 text-left">No</th>
                            <th class="px-3 py-2 text-left">Nama</th>
                            <th class="px-3 py-2 text-left">Email</th>
                            <th class="px-3 py-2 text-center">Terdaftar Tgl</th>
                            <th class="px-5 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usersni as $u)
                            <tr class="border-t border-gray-600">
                                <td class="px-3 py-2">{{ $loop->iteration }}</td>
                                <td class="px-3 py-2">{{ $u->name }}</td>
                                <td class="px-3 py-2 text-gray-300">{{ $u->email }}</td>
                                <td class="px-3 py-2 text-gray-400 text-center font-mono">
                                    {{ \Carbon\Carbon::parse($u->created_at)->format('d M Y H:i') }}
                                </td> 
                                <td x-data="{ openModal: null }" 
                                class="px-5 py-2 flex flex-col sm:flex-row gap-2 text-center items-center justify-center">

                                <!-- Tombol Reset Pretest -->
                                <button 
                                    @click="openModal = 'pretest-{{ $u->id }}'"  
                                    class="px-3 py-1 bg-yellow-600 text-white rounded w-full sm:w-auto">
                                    Reset Pretest
                                </button>

                                <!-- Tombol Reset Posttest -->
                                <button 
                                    @click="openModal = 'posttest-{{ $u->id }}'"  
                                    class="px-3 py-1 bg-red-600 text-white rounded w-full sm:w-auto">
                                    Reset Posttest
                                </button>

                                <!-- Modal Konfirmasi Pretest -->
                                <div x-show="openModal === 'pretest-{{ $u->id }}'" 
                                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0"
                                    x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0">
                                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-80"
                                        x-transition:enter="transition transform ease-out duration-300"
                                        x-transition:enter-start="scale-90 opacity-0"
                                        x-transition:enter-end="scale-100 opacity-100"
                                        x-transition:leave="transition transform ease-in duration-200"
                                        x-transition:leave-start="scale-100 opacity-100"
                                        x-transition:leave-end="scale-90 opacity-0">
                                        <h2 class="text-lg font-bold text-white mb-4">Konfirmasi Reset Pretest</h2>
                                        <p class="text-gray-300 mb-4">Yakin ingin mereset pretest untuk <strong>{{ $u->name }}</strong>?</p>
                                        <div class="flex justify-end gap-3">
                                            <button @click="openModal = null" class="px-3 py-1 bg-gray-600 text-white rounded">Batal</button>
                                            <form action="{{ route('admin.resetPretest', $u->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-yellow-600 text-white rounded">Ya, Reset</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Konfirmasi Posttest -->
                                <div x-show="openModal === 'posttest-{{ $u->id }}'" 
                                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0"
                                    x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0">
                                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-80"
                                        x-transition:enter="transition transform ease-out duration-300"
                                        x-transition:enter-start="scale-90 opacity-0"
                                        x-transition:enter-end="scale-100 opacity-100"
                                        x-transition:leave="transition transform ease-in duration-200"
                                        x-transition:leave-start="scale-100 opacity-100"
                                        x-transition:leave-end="scale-90 opacity-0">
                                        <h2 class="text-lg font-bold text-white mb-4">Konfirmasi Reset Posttest</h2>
                                        <p class="text-gray-300 mb-4">Yakin ingin mereset posttest untuk <strong>{{ $u->name }}</strong>?</p>
                                        <div class="flex justify-end gap-3">
                                            <button @click="openModal = null" class="px-3 py-1 bg-gray-600 text-white rounded">Batal</button>
                                            <form action="{{ route('admin.resetPosttest', $u->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">Ya, Reset</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination links -->
            <div class="mt-4">
                {{ $usersni->links() }}
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('kelulusanChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Lulus Pretest', 'Tidak Lulus Pretest', 'Lulus Posttest', 'Tidak Lulus Posttest'],
            datasets: [{
                data: [
                    {{ $jumlahLolosPretest }},
                    {{ $jumlahTidakLolosPretest }},
                    {{ $jumlahLolosPosttest }},
                    {{ $jumlahTidakLolosPosttest }}
                ],
                backgroundColor: ['#16a34a', '#dc2626', '#2563eb', '#f59e0b'],
                borderColor: '#111',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Nilai Pretest & Posttest',
                    color: '#f3f4f6',
                    font: { size: 16 }
                },
                legend: {
                    labels: {
                        color: '#e5e7eb',
                        font: { size: 12 }
                    }
                }
            }
        }
    });
    </script>
</main>