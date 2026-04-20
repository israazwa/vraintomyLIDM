<section>
    <div class="max-w-5xl mx-auto p-4 sm:p-8 text-white">
        <h2 class="text-2xl sm:text-3xl font-bold text-center">
            Detail
        </h2>
        <p class="text-center text-xl uppercase mb-6 ">
            {{ $school->nama_sekolah }}
        </p>
        <!-- Statistik ringkas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <p class="bg-gray-900 p-3 rounded-lg shadow">Jumlah siswa: {{ $students->count() }}</p>
            <p class="bg-gray-900 p-3 rounded-lg shadow">Jumlah chat: {{ $chats->count() }}</p>
            <p class="bg-gray-900 p-3 rounded-lg shadow">Sudah pretest: {{ $pretests->count() }}</p>
            <p class="bg-gray-900 p-3 rounded-lg shadow">Sudah posttest: {{ $posttests->count() }}</p>
        </div>

        <!-- Daftar siswa -->
        <h3 class="text-xl sm:text-2xl font-semibold mb-4">Daftar Siswa</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-gray-800 rounded-lg shadow-lg">
                <thead>
                    <tr class="bg-gray-700 text-sm sm:text-base">
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr class="border-b border-gray-700 text-sm sm:text-base">
                            <td class="p-3">{{ $student->name }}</td>
                            <td class="p-3">{{ $student->email }}</td>
                            <td class="p-3 text-center">
                                <button wire:click="kickUser({{ $student->id }})"
                                        class="px-3 sm:px-4 py-1 sm:py-2 bg-red-600 rounded-lg hover:bg-red-700 transition text-xs sm:text-sm">
                                    Kick
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Tombol kembali -->
        <div class="mt-6 flex gap-4">
            <a href="{{ route('superadmin.data.sekolah') }}"
            class="px-6 py-3 bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">
                Kembali
            </a>

            <a href="{{ route('superadmin.sekolah.print', $school->id) }}"
            class="px-6 py-3 bg-green-600 rounded-lg hover:bg-green-700 transition">
                Print PDF
            </a>
        </div>
    </div>
</section>