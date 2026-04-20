<section>
    <div class="max-w-6xl mx-auto p-8">
        <h2 class="text-3xl font-bold text-center text-white mb-6">Data Sekolah</h2>

        <table class="w-full text-white bg-gray-800 rounded-lg shadow-lg">
            <thead>
                <tr class="bg-gray-700">
                    <th class="p-3 text-left">Nama Sekolah</th>
                    <th class="p-3 text-center">Jumlah Users</th>
                    <th class="p-3 text-center">Jumlah Chat</th>
                    <th class="p-3 text-center">Sudah Pretest</th>
                    <th class="p-3 text-center">Sudah Posttest</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schools as $school)
                    <tr class="border-b border-gray-700">
                        <td class="p-3">{{ $school['nama_sekolah'] }}</td>
                        <td class="p-3 text-center">{{ $school['jumlah_siswa'] }}</td>
                        <td class="p-3 text-center">{{ $school['jumlah_chat'] }}</td>
                        <td class="p-3 text-center">{{ $school['jumlah_pretest'] }}</td>
                        <td class="p-3 text-center">{{ $school['jumlah_posttest'] }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('superadmin.sekolah.detail', $school['id']) }}"
                            class="px-4 py-2 bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>