<section class="min-h-screen">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-200 border-collapse">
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
            <thead>
                <tr class="bg-gray-700">
                    <th class="px-3 py-2 text-left">No</th>
                    <th class="px-3 py-2 text-left">Nama</th>
                    <th class="px-3 py-2 text-left">Email</th>
                    <th class="px-3 py-2 text-center">Terdaftar Tgl</th>
                    <th class="px-3 py-2 text-center">Pretest</th>
                    <th class="px-3 py-2 text-center">Posttest</th>
                    <th class="px-5 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usersni as $u)
                    <tr class="border-t border-gray-600">
                        @if ($u->role ==='admin')
                        <td class="px-3 py-2 bg-gray-300 text-gray-600">{{ $loop->iteration }}</td>
                        <td class="px-3 py-2 bg-gray-300 text-gray-600">{{ $u->name }} <br> (admin)</td>
                        <td class="px-3 py-2 bg-gray-300 text-gray-600">{{ $u->email }}</td>
                        <td class="px-3 py-2 bg-gray-300 text-green-700 text-center font-mono">
                            {{ \Carbon\Carbon::parse($u->created_at)->format('d M Y H:i') }}
                        </td>   
                        <td class="px-3 py-2 text-center bg-gray-300">
                            <div class="text-gray-800 bg-gray-400 font-mono">{{ $u->nilai_pretest ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-2 text-center bg-gray-300">
                            <div class="text-gray-800 bg-gray-400 font-mono">{{ $u->nilai_posttest ?? '-' }}</div>
                        </td>
                        @else
                        <td class="px-3 py-2">{{ $loop->iteration }}</td>
                        <td class="px-3 py-2">{{ $u->name }}</td>
                        <td class="px-3 py-2 text-gray-300">{{ $u->email }}</td>
                        <td class="px-3 py-2 text-gray-400 text-center font-mono">
                            {{ \Carbon\Carbon::parse($u->created_at)->format('d M Y H:i') }}
                        </td> 
                        
                        <td class="px-3 py-2 text-center ">
                            <div class="text-gray-800 bg-gray-400 font-mono">{{ $u->nilai_pretest ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-2 text-center ">
                            <div class="text-gray-800 bg-gray-400 font-mono">{{ $u->nilai_posttest ?? '-' }}</div>
                        </td>
                            @endif
                        <td x-data="{ openModal: null }" 
                        class="px-5 py-2 flex flex-col sm:flex-row gap-2 text-center items-center justify-center">
                        <button 
                            @click="openModal = 'pretest-{{ $u->id }}'"  
                            class="px-3 py-1 bg-yellow-600 text-white rounded w-full sm:w-auto">
                            Reset Pretest
                        </button>
                        <button 
                            @click="openModal = 'posttest-{{ $u->id }}'"  
                            class="px-3 py-1 bg-pink-600 text-white rounded w-full sm:w-auto">
                            Reset Posttest
                        </button>
                            @if($u->role === 'admin')
                                <span class="px-3 py-1 bg-gray-600 text-white rounded w-full sm:w-auto">
                                    Admin
                                </span>
                            @else
                        <button 
                            @click="openModal = 'kick-{{ $u->id }}'"  
                            class="px-3 py-1 bg-red-600 text-white rounded w-full sm:w-auto">
                            Kick User
                        </button>
                            @endif
                        <div x-show="openModal === 'kick-{{ $u->id }}'" 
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
                                <h2 class="text-lg font-bold text-white mb-4">Konfirmasi Kick User</h2>
                                <p class="text-gray-300 mb-4">Yakin ingin menendang <strong>{{ $u->name }}</strong> dari sistem?</p>
                                <div class="flex justify-end gap-3">
                                    <button @click="openModal = null" class="px-3 py-1 bg-gray-600 text-white rounded">Batal</button>
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-purple-600 text-white rounded">Ya, Kick</button>
                                    </form>
                                </div>
                            </div>
                        </div>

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
             <div class="mt-4">
                {{ $usersni->links() }}
            </div>
        </div>
</section>