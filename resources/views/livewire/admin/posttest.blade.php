
<div class="">
    <!-- Alert Success -->
@if (session('success'))
    <div class="mb-4 p-4 rounded bg-green-600 text-white">
        {{ session('success') }}
    </div>
@endif

<!-- Alert Error -->
@if ($errors->any())
    <div class="mb-4 p-4 rounded bg-red-600 text-white">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <div class="bg-gray-800 rounded-lg p-6">
        <div class="text-xl text-orange-400 text-center font-bold uppercase">
            Controller Soal Posttest
        </div>
        <form action="{{ route('posttest.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Pertanyaan -->
            <div>
                <label for="pertanyaan" class="block text-sm font-medium text-gray-200 mb-2">
                    Pertanyaan
                </label>
                <textarea name="pertanyaan" id="pertanyaan" rows="3"
                    class="w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                    placeholder="Tuliskan pertanyaan di sini..." required></textarea>
            </div>

            <!-- Upload Gambar -->
            <div x-data="fileUpload()" class="mt-4">
                <label for="gambar" class="block text-sm font-medium text-gray-200 mb-2">
                    Gambar Soal <strong>(opsional)</strong>
                </label>

                <!-- Dropzone -->
                <div 
                    x-on:click="$refs.fileInput.click()" 
                    x-on:dragover.prevent="dragging = true" 
                    x-on:dragleave.prevent="dragging = false" 
                    x-on:drop.prevent="handleDrop($event)"
                    class="flex flex-col items-center justify-center w-full border-2 border-dashed rounded-md cursor-pointer transition p-6
                        bg-gray-700 text-gray-300 hover:border-indigo-400 hover:text-indigo-400"
                    :class="dragging ? 'border-indigo-400 bg-gray-600' : 'border-gray-600'"
                >
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                        class="hidden" x-ref="fileInput"
                        x-on:change="handleFile($refs.fileInput.files[0])">
                    <p class="mt-2 text-sm">Drag & drop gambar di sini atau klik untuk memilih</p>
                    <p class="mt-1 text-xs text-gray-400" x-text="fileName || 'Belum ada file'"></p>
                </div>

                <!-- Preview -->
                <template x-if="preview">
                    <div class="mt-3">
                        <img :src="preview" alt="Preview" class="max-h-48 rounded-md border border-gray-600">
                    </div>
                </template>
            </div>

            <script>
            function fileUpload() {
                return {
                    dragging: false,
                    fileName: '',
                    preview: null,
                    handleDrop(e) {
                        this.dragging = false;
                        const file = e.dataTransfer.files[0];
                        this.handleFile(file);
                    },
                  handleFile(file) {
                        if (!file) return;
                        this.fileName = file.name;
                        this.preview = URL.createObjectURL(file);

                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(file);
                        this.$refs.fileInput.files = dataTransfer.files;
                    }
                }
            }
            </script>

            <!-- Pilihan Ganda -->
            <div class="mt-6">
                <h4 class="text-lg font-semibold text-gray-200 mb-4">Pilihan Jawaban</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @for ($i = 1; $i <= 4; $i++)
                        <div class="border border-gray-600 rounded-md p-4 bg-gray-700">
                            <label for="opsi{{ $i }}" class="block text-sm font-medium text-gray-200 mb-2">
                                Opsi {{ $i }}
                            </label>
                            <input type="text" name="opsi[{{ $i }}]" id="opsi{{ $i }}"
                                class="w-full rounded-md border-gray-600 bg-gray-800 text-white shadow-sm mb-3"
                                placeholder="Isi jawaban opsi {{ $i }}" required>

                            <div class="flex items-center">
                                <input type="radio" name="jawaban_benar" value="{{ $i }}"
                                    id="opsi{{ $i }}_correct"
                                    class="h-4 w-4 text-indigo-400 border-gray-600 rounded bg-gray-800">
                                <label for="opsi{{ $i }}_correct" class="ml-2 text-sm text-gray-300">
                                    Tandai sebagai jawaban benar
                                </label>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end my-3">
                <button type="submit"
                    class="inline-flex items-center px-5 py-2 bg-indigo-500 text-white font-semibold rounded-md shadow hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    Simpan Soal
                </button>
            </div>
        </form>
    </div>

    <section>
        <h2 class="text-2xl text-center font-bold mb-4 text-gray-200">Daftar Soal Posttest</h2>
    </section>
    <div x-data="soalCrud()" class="relative">
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @if ($soals->isEmpty())
            <div class="col-span-2 p-6 text-center border border-gray-600 rounded bg-gray-800 text-white">
                <p class="text-lg font-semibold">Belum ada soal yang diinput.</p>
                <p class="text-sm text-gray-400">Silakan tambahkan soal baru melalui di atas.</p>
            </div>
        @else
            @foreach ($soals as $soal)
                <div class="p-4 border border-gray-600 rounded bg-gray-800 text-white">
                    <h3 class="text-lg font-bold mb-2">
                        Pertanyaan : {{ $soal->judul }}
                    </h3>

                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 ml-6 list-disc">
                        @foreach ($soal->opsiJawaban as $opsi)
                            <li class="{{ $opsi->is_correct ? 'text-green-400 font-semibold' : '' }}">
                                {{ $opsi->teks }}
                                @if ($opsi->is_correct)
                                    <span class="ml-2">(Jawaban Benar)</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tombol aksi -->
                    <div class="flex justify-end space-x-2 mt-3">
                        <!-- Tombol Edit -->
                        <button 
                            x-on:click="openUpdateModal({{ $soal->id }}, '{{ $soal->judul }}', {{ $soal->opsiJawaban->toJson() }})"
                            class="inline-flex items-center px-4 py-2 bg-blue-500 
                                text-white font-semibold rounded-lg shadow-md hover:from-blue-600 hover:to-indigo-700 
                                focus:outline-none focus:ring-2 focus:ring-blue-400 transition ease-in-out duration-200">
                            Edit
                        </button>

                        <!-- Tombol Hapus -->
                        <button 
                            x-on:click="openDeleteModal({{ $soal->id }})"
                            class="inline-flex items-center px-4 py-2 bg-red-600
                                text-white font-semibold rounded-lg shadow-md hover:from-red-600 hover:to-pink-700 
                                focus:outline-none focus:ring-2 focus:ring-red-400 transition ease-in-out duration-200">
                            <!-- Icon trash -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3m-4 0h14" />
                            </svg>
                            Hapus
                        </button>
                    </div>
                </div>
            @endforeach
        @endif
    </section>

        <div class="mt-4">
            {{ $soals->links() }}
        </div>

    <div x-show="showUpdate" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-gray-800 p-6 rounded-lg w-[32rem]">
            <h2 class="text-lg font-bold text-white mb-4">Edit Soal</h2>
            <p class="text-sm bg-gray-400 text-gray-800 font-mono text-center rounded">Isi opsi jawaban benar sebagai konfirmasi</p>
            <form method="POST" :action="updateAction" class="space-y-4">
                @csrf
                @method('PUT')

                <label class="block text-sm text-gray-200">Pertanyaan</label>
                <textarea name="pertanyaan" x-model="updateJudul"
                    class="w-full rounded-md border-gray-600 bg-gray-700 text-white"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="opsi in updateOpsi" :key="opsi.id">
                        <div>
                            <label class="block text-sm text-gray-200">Opsi</label>
                            <!-- gunakan id opsi sebagai key -->
                            <input type="text" :name="`opsi[${opsi.id}]`" x-model="opsi.teks"
                                class="w-full rounded-md border-gray-600 bg-gray-700 text-white">
                            <div class="flex items-center mt-1">
                                <!-- radio juga pakai id opsi -->
                                <input type="radio" name="jawaban_benar" :value="opsi.id"
                                    x-bind:checked="opsi.is_correct"
                                    class="h-4 w-4 text-indigo-400 border-gray-600 rounded bg-gray-800">
                                <label class="ml-2 text-sm text-gray-300">Jawaban Benar</label>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" x-on:click="showUpdate=false" class="px-3 py-1 bg-gray-500 text-white rounded">Batal</button>
                    <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded ml-2">Simpan</button>
                </div>
            </form>
        </div>
    </div>

        <!-- Modal Delete -->
        <div x-show="showDelete" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-gray-800 p-6 rounded-lg w-96">
                <h2 class="text-lg font-bold text-white mb-4">Konfirmasi Hapus</h2>
                <p class="text-gray-300 mb-4">Apakah kamu yakin ingin menghapus soal ini?</p>
                <form method="POST" :action="deleteAction">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-end">
                        <button type="button" x-on:click="showDelete=false" class="px-3 py-1 bg-gray-500 text-white rounded">Batal</button>
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded ml-2">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function soalCrud() {
        return {
            showUpdate: false,
            showDelete: false,
            updateId: null,
            updateJudul: '',
            updateOpsi: [],
            updateAction: '',
            deleteAction: '',

            openUpdateModal(id, judul, opsi) {
                this.updateId = id;
                this.updateJudul = judul;
                this.updateOpsi = opsi;
                this.updateAction = `/admin/soal/${id}`;
                this.showUpdate = true;
            },

            openDeleteModal(id) {
                this.deleteAction = `/admin/soal/${id}`;
                this.showDelete = true;
            }
        }
    }
    </script>
    
</div>
