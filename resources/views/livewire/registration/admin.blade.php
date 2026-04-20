<section>
        @include('livewire.welcome.navigation')
    <div class="min-h-screen flex items-center justify-center bg-gray-800 px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-900 p-6 sm:p-8 rounded-xl shadow-lg w-full max-w-md">
            
            <!-- Judul -->
            <h2 class="text-2xl font-bold text-center text-white mb-6">
                Login Admin
            </h2>

            <!-- Pesan Error -->
            @if(session('error'))
                <div class="bg-red-600 text-white p-3 rounded-lg mb-4 text-center text-sm sm:text-base">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-600 text-white p-3 rounded-lg mb-4 text-sm sm:text-base">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Login -->
            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-gray-300 mb-2 text-sm sm:text-base">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 text-sm sm:text-base">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-300 mb-2 text-sm sm:text-base">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 text-sm sm:text-base">
                </div>

                <!-- Tombol Login -->
                <div class="flex justify-center">
                    <button type="submit"
                            class="bg-orange-600 hover:bg-orange-700 text-white font-medium px-6 sm:px-8 py-2 sm:py-3 rounded-lg shadow-md transition duration-200 text-sm sm:text-base">
                        Login Admin 
                    </button>
                </div>
            </form>
        </div>
    </div>
    @include('livewire.layout.footer')
</section>
