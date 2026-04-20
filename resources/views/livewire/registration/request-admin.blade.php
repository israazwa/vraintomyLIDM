<div>
    {{-- Stop trying to control. --}}
    @include('livewire.welcome.navigation')
    <div class="min-h-screen bg-gray-800 flex items-center justify-center">
        <div class="w-full max-w-xl bg-gray-900 rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-white mb-4">Form Permintaan Admin</h2>
            @if(session('success'))
            <div class="bg-green-600 text-white px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
                <div class="bg-red-600 text-white px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin-requests.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-300">Nama Guru Lengkap Dengan Gelar</label>
                    <input type="text" name="nama_guru" 
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase" 
                        required>
                </div>

                <div>
                    <label class="block text-gray-300">NIP/NIK</label>
                    <input type="text" name="nip_nik" 
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase" 
                        required>
                </div>

                <div>
                    <label class="block text-gray-300">Email</label>
                    <input type="email" name="email" 
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        required>
                </div>

                <div>
                    <label class="block text-gray-300">Sekolah</label>
                    <input type="text" name="sekolah" 
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase" 
                        required>
                </div>

                <button 
                    type="submit" 
                    x-data="{ loading: false }" 
                    x-on:click="loading = true" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded flex items-center justify-center"
                >
                    <span x-show="!loading">Kirim Permintaan</span>
                    <span x-show="loading" class="flex items-center">
                        Mengirim...
                        <svg class="animate-spin h-5 w-5 ml-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </span>
                </button>
            </form>
        </div>
    </div>
    @include('livewire.layout.footer')
</div>