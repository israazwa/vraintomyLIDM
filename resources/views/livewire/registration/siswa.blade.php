<x-guest-layout>
    @include('livewire.welcome.navigation')
    <div class="flex items-center justify-center min-h-screen bg-gray-800">
        <div class="w-full max-w-md bg-gray-900 shadow-lg rounded-lg p-8">
            <h2 class="text-2xl font-bold text-center text-white mb-6">
                Registrasi Siswa
            </h2>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-600 text-white rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-600 text-white rounded">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.siswa.submit') }}" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-gray-300">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="mt-1 block w-full rounded-md bg-gray-700 text-white border border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-300">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-md bg-gray-700 text-white border border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('email') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-300">Password</label>
                    <input type="password" name="password"
                        class="mt-1 block w-full rounded-md bg-gray-700 text-white border border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('password') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-300">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="mt-1 block w-full rounded-md bg-gray-700 text-white border border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Kode Unik Sekolah -->
                <div>
                    <label class="block text-sm font-medium text-gray-300">Kode Unik Sekolah</label>
                    <p class="text-red-400 text-sm font-mono">Jika Anda sebagai pengunjung, isi guest</p>
                    <input type="text" name="kode_unik" value="{{ old('kode_unik') }}"
                        class="mt-1 block w-full rounded-md bg-gray-700 text-white border border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('kode_unik') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Daftar
                </button>
            </form>
        </div>
    </div>
    @include('livewire.layout.footer')
</x-guest-layout>