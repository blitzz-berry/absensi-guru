<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address (hidden, karena kita menggunakan NIP untuk login) -->
        <input type="hidden" name="email" value="{{ $request->email }}">

        <!-- Password -->
        <div class="material-input">
            <input id="password" type="password" name="password" required autocomplete="new-password">
            <label for="password">Kata Sandi Baru</label>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="material-input">
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Atur Ulang Kata Sandi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
