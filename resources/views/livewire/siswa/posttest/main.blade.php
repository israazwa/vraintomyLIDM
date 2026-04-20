<section>
    <div class="max-w-5xl mx-auto p-8 mt-10 space-y-2">
        <h2 class="text-3xl font-extrabold text-center text-white">Soal Posttest</h2>
        <p class="text-center mb-8 text-orange-400 font-semibold text-xl uppercase tracking-wide">{{ $sekolah }}</p>

        @error('incomplete')
            <div class="mb-6 p-4 rounded-lg bg-red-600 text-white shadow-lg">
                {{ $message }}
            </div>
        @enderror

        @if($soals->count() > 0)
           @foreach ($soals as $index => $soal)
            <div class="p-6 border border-gray-700 rounded-xl bg-gray-700 text-white shadow-md hover:shadow-xl transition">
                <h3 class="text-lg font-bold mb-3 flex items-center">
                    <span class="text-indigo-400 mr-2 font-extrabold text-xl">
                        {{ $soals->firstItem() + $index }}.
                    </span>
                    {{ $soal->judul }}
                </h3>

                {{-- tampilkan gambar jika ada --}}
                @if($soal->image)
                    <div class="mb-4">
                        <img src="{{ asset($soal->image) }}"
                            alt="Gambar Soal"
                            class="rounded-lg max-h-64 mx-auto">
                    </div>
                @endif

                <ul class="space-y-3">
                    @foreach ($soal->opsiJawaban as $opsi)
                        <li>
                            <label class="flex items-center space-x-3 cursor-pointer p-2 rounded-lg hover:bg-gray-800 transition">
                                <input type="radio"
                                    wire:model="jawaban.{{ $soal->id }}"
                                    value="{{ $opsi->id }}"
                                    wire:change="saveJawaban({{ $soal->id }}, {{ $opsi->id }})"
                                    class="h-5 w-5 text-indigo-500 border-gray-600 rounded focus:ring-indigo-400">
                                <span class="text-sm md:text-base">{{ $opsi->teks }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
            <div class="mt-6">
                {{ $soals->links() }}
            </div>

            @if ($soals->currentPage() === $soals->lastPage())
                <div class="flex justify-center mt-6">
                    <button wire:click="submit"
                            class="px-6 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-lg shadow-md hover:from-red-600 hover:to-red-700 transition ease-in-out duration-200"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Kirim Jawaban Posttest</span>
                        <span wire:loading>Loading...</span>
                    </button>
                </div>
            @endif
        @else
            <div class="p-6 bg-gray-800 text-center rounded-lg mt-10">
                <p class="text-gray-300 font-semibold">Belum ada soal posttest yang tersedia.</p>
                <br>
                <a href="/home" class="py-2 px-4 my-2 bg-pink-600 text-white rounded-md hover:bg-pink-800">Kembali Ke Halaman Utama</a>
            </div>
        @endif
    </div>
</section>