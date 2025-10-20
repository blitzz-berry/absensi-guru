<x-guest-layout>
    <div class="text-center mb-8">
        <img src="{{ asset('images/school-logo.svg') }}" alt="Logo Sekolah" class="h-20 w-20 mx-auto mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Website Absensi Guru</h1>
        <p class="text-gray-500">Silakan masuk untuk melanjutkan</p>
    </div>
    
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- NIP (Nomor ID) -->
        <div class="material-input">
            <input id="nip" type="text" name="nip" value="{{ old('nip') }}" required autofocus autocomplete="username" placeholder=" ">
            <label for="nip">Nomor ID (Contoh: GRU-001)</label>
            <x-input-error :messages="$errors->get('nip')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="material-input relative">
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder=" ">
            <label for="password">Kata Sandi</label>
            <span class="absolute top-1/2 -translate-y-1/2 right-0 pr-3 flex items-center cursor-pointer text-sm font-semibold text-blue-600 hover:text-blue-800" id="togglePassword">
                Show
            </span>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm mt-6">
            <label for="remember" class="inline-flex items-center">
                <input id="remember" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-gray-600">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                {{ __('Masuk') }}
            </button>
        </div>
    </form>

    @push('scripts')
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        if (togglePassword) {
            togglePassword.addEventListener('click', function (e) {
                // toggle the type attribute
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                // toggle the text
                this.textContent = type === 'password' ? 'Show' : 'Hide';
            });
        }
    </script>
    @endpush
</x-guest-layout>