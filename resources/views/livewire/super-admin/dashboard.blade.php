<div class="bg-gray-800 min-h-screen">
    {{-- Statistik Dashboard --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6 p-6">
        <section class="bg-gray-900 rounded-lg shadow p-3 text-center">
            <h3 class="text-lg font-semibold text-white">Jumlah Sekolah</h3>
            <p class="text-3xl font-bold text-blue-400 mt-2">{{ $schoolCount }}</p>
        </section>

        <section class="rounded-lg shadow p-3 text-center
            @if($adminRequests->where('status_permintaan','menunggu')->count() == 0) bg-green-700
            @elseif($adminRequests->where('status_permintaan','menunggu')->count() > 5) bg-red-700
            @else bg-orange-600
            @endif">
            <h3 class="text-lg font-semibold text-white">Permintaan Admin</h3>
            <p class="text-3xl font-bold mt-2 text-white">
                {{ $adminRequests->where('status_permintaan','menunggu')->count() }}
            </p>
        </section>

        <section class="bg-gray-900 rounded-lg shadow p-3 text-center">
            <h3 class="text-lg font-semibold text-white">Jumlah Siswa</h3>
            <p class="text-3xl font-bold text-green-400 mt-2">{{ $studentCount }}</p>
        </section>

        <section class="bg-gray-900 rounded-lg shadow p-3 text-center">
            <h3 class="text-lg font-semibold text-white">Jumlah User</h3>
            <p class="text-3xl font-bold text-purple-400 mt-2">{{ $userCount }}</p>
        </section>
    </div>

    {{-- Grafik --}}
    <section class="grid grid-cols-2 mx-3 gap-6">
        {{-- Pie Chart Pretest vs Posttest --}}
        <div class="bg-gray-900 rounded-lg p-4">
            <h3 class="text-lg font-bold mb-3 text-white">Global Chat</h3>

            <ul class="divide-y divide-gray-700">
                @forelse($chats as $chat)
                    <li class="py-2">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="font-semibold text-gray-400">{{ $chat->user?->name ?? 'Anonim' }}</span>
                                <span class="text-sm text-pink-400">({{ $chat->sekolah?->nama_sekolah ?? '-' }})</span>
                            </div>
                            <span class="text-xs text-orange-500">{{ $chat->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-md mt-1 ml-3 text-orange-400 border-b border-gray-600">{{ Str::limit($chat->content, 80) }}</p>
                    </li>
                @empty
                    <li class="py-2 text-orange-400">Belum ada pesan</li>
                @endforelse
            </ul>
        </div>

        {{-- Dropdown Bulan + Line Chart Daily Usage --}}
        <div class="bg-gray-900 rounded-lg p-4">
            <div class="bg-gray-900 rounded-lg p-4">
            <h3 class="text-lg font-semibold text-white">Informasi Permintaan Admin</h3>
            <p class="text-sm text-gray-400 mb-3"> max 5 informasi yang ditampilkan</p>
            <table class="w-full text-white text-sm">
                <thead>
                    <tr class="border-b border-gray-700">
                        <th class="text-left p-2">Tanggal</th>
                        <th class="text-left p-2">Sekolah</th>
                        <th class="text-left p-2">Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adminRequests as $req)
                        @if($req->status_permintaan === 'menunggu')
                            <tr class="border-b border-gray-800">
                                <td class="p-2">{{ $req->created_at->format('d M Y') }}</td>
                                <td class="p-2">{{ $req->sekolah ?? '-' }}</td>
                                <td class="p-2">{{ $req->email ?? '-' }}</td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center text-gray-100 border border-green-800 font-mono bg-green-600 italic">
                                <strong>Tidak ada permintaan admin yang menunggu persetujuan.</strong>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="grid mx-auto w-full my-3 bg-white">
        <p class="text-red-700 text-xl font-mono  text-center">
           <strong> Platform ini tidak terenkripsi </strong> 
        </p>
        <p class="text-center text-sm font-mono">silahkan dikembangkan</p>
    </section>
</div>