<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Lupa kata sandi? Tidak masalah. Beri tahu kami Nomor ID Anda dan kami akan kirimkan tautan pengaturan ulang kata sandi melalui email.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- NIP -->
        <div class="material-input">
            <input id="nip" type="text" name="nip" value="{{ old('nip') }}" required autofocus>
            <label for="nip">Nomor ID (Contoh: GRU-001)</label>
            <x-input-error :messages="$errors->get('nip')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Kirim Tautan Atur Ulang Kata Sandi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
