<div>
    {{-- Daftar Permintaan Admin --}}
    <section>
        <div class="bg-gray-900 rounded-lg p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Daftar Admin</h2>

            {{-- Wrapper agar tabel bisa scroll horizontal di layar kecil --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-white text-sm">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="p-2 text-left">Tanggal</th>
                            <th class="p-2 text-left">Nama</th>
                            <th class="p-2 text-left">Email</th>
                            <th class="p-2 text-left">Sekolah</th>
                            <th class="p-2 text-left">Password</th>
                            <th class="p-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                            <tr class="border-b border-gray-800">
                                <td class="p-2 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($req->created_at)->format('d M Y') }}
                                </td>
                                <td class="p-2 whitespace-nowrap uppercase">{{ $req->nama_guru ?? '-' }}</td>
                                <td class="p-2 whitespace-nowrap">{{ $req->email ?? '-' }}</td>
                                <td class="p-2 whitespace-nowrap uppercase">
                                    {{ $req->sekolah ?? '-' }} <br>
                                    kode : {{ $req->kode_unik ?? '-' }}
                                </td>
                                <td class="p-2">
                                <span class="px-2 py-1 rounded text-md font-mono bg-gray-100 text-gray-700">
                                    @if($req->status_permintaan == 'menunggu')
                                        Pending (Null)
                                    @elseif($req->status_permintaan == 'ditolak')
                                        Ditolak!
                                    @else
                                        {{ $req->catatan ?? 'Error, Cek Db!' }}
                                    @endif
                                </span>
                            </td>
                            <td class="p-2 whitespace-nowrap text-left" x-data="{ openModal: null }">
                                @if($req->status_permintaan == 'menunggu')
                                    <!-- Tombol Setujui -->
                                    <button @click="openModal = 'approve-{{ $req->id }}'"
                                            class="bg-green-600 px-3 py-1 rounded hover:bg-green-700 text-xs">
                                        Setujui
                                    </button>

                                    <!-- Tombol Tolak -->
                                    <button @click="openModal = 'reject-{{ $req->id }}'"
                                            class="bg-red-600 px-3 py-1 rounded hover:bg-red-700 text-xs">
                                        Tolak
                                    </button>
                                @elseif($req->status_permintaan == 'disetujui')
                                    <!-- Tombol Tendang -->
                                    <button @click="openModal = 'kick-{{ $req->id }}'"
                                            class="bg-yellow-600 px-3 py-1 rounded hover:bg-yellow-700 text-xs">
                                        Tendang
                                    </button>
                                @else
                                    <span class="text-gray-400 text-xs italic">
                                        {{ $req->status_permintaan == 'disetujui' ? 'Sudah disetujui' : 'Sudah ditolak' }}
                                    </span>
                                @endif

                                <!-- Modal Approve -->
                                <div x-show="openModal === 'approve-{{ $req->id }}'"
                                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                    <div class="bg-gray-900 rounded-lg p-6 w-80 text-wrap">
                                        <h3 class="text-lg font-semibold mb-4">Konfirmasi</h3>
                                        <p class="mb-4">Apakah Anda yakin ingin <strong>MENYETUJUI</strong> permintaan ini?</p>
                                        <div class="flex justify-end space-x-2">
                                            <button @click="openModal = null" class="px-3 py-1 rounded bg-green-500">Batal</button>
                                            <form action="{{ route('superadmin.permintaanadmin.approve', $req->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 rounded bg-orange-600 text-white">Ya, Setujui</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Reject -->
                                <div x-show="openModal === 'reject-{{ $req->id }}'"
                                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                    <div class="bg-gray-900 rounded-lg p-6 w-80 text-wrap">
                                        <h3 class="text-lg font-semibold mb-4">Konfirmasi</h3>
                                        <p class="mb-4">Apakah Anda yakin ingin <strong>MENOLAK</strong> permintaan ini?</p>
                                        <div class="flex justify-end space-x-2">
                                            <button @click="openModal = null" class="px-3 py-1 rounded bg-green-500">Batal</button>
                                            <form action="{{ route('superadmin.permintaanadmin.reject', $req->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white">Ya, Tolak</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Kick -->
                                <div x-show="openModal === 'kick-{{ $req->id }}'"
                                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                    <div class="bg-gray-900 rounded-lg p-6 w-80 text-wrap">
                                        <h3 class="text-lg font-semibold mb-4">Konfirmasi</h3>
                                        <p class="mb-4">Apakah Anda yakin ingin <strong>TENDANG</strong> admin ini beserta semua data terkait?</p>
                                        <div class="flex justify-end space-x-2">
                                            <button @click="openModal = null" class="px-3 py-1 rounded bg-green-500">Batal</button>
                                            <form action="{{ route('superadmin.permintaanadmin.kick', $req->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 rounded bg-yellow-600 text-white">Ya, Tendang</button>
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

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $requests->links() }}
            </div>
        </div>
    </section>
</div>