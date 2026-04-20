<section>
    <div class="flex items-center justify-center min-h-screen bg-gray-900">
        <div class="bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md">
            <h2 class="text-2xl font-bold text-white mb-4 text-center">Masukkan Kode Unik Sekolah</h2>

            @if ($errors->any())
                <div class="bg-red-600 text-white p-3 rounded mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('auth.kodeunik.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="kode_unik" class="block text-gray-300 font-semibold mb-2">Kode Unik</label>
                    <input type="text" id="kode_unik" name="kode_unik"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-pink-500"
                        placeholder="Masukkan kode unik sekolah atau 'guest'" required>
                </div>

                <button type="submit"
                        class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded transition">
                    Lanjutkan
                </button>
            </form>

            <p class="text-gray-400 text-sm mt-4 text-center">
                Jika tidak memiliki kode unik, masukkan <span class="text-orange-400 font-semibold">guest</span>.
            </p>
        </div>
    </div>
</section>