<div class="min-h-screen bg-gray-800">
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @include('livewire.welcome.navigation')
    
    <section class="w-full max-w-md bg-gray-900 rounded-lg shadow-lg p-8 mx-auto items-center align-middle mt-10">
        <header class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-white">Login Superadmin</h2>
        </header>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="bg-green-600 text-white px-5 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if($errors->any())
            <div class="bg-red-600 text-white px-5 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('superadmin.login.submit') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-gray-300 mb-2">Email</label>
                <input type="email" name="email" id="email"
                       value="{{ old('email') }}"
                       class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required autofocus>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-gray-300 mb-2">Password</label>
                <input type="password" name="password" id="password"
                       class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
                Login
            </button>
        </form>
    </section>
    @include('livewire.layout.footer')
</div>
