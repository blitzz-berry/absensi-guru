@extends('layouts.guru-app')

@section('title', 'Pengajuan Izin/Sakit')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6 dark:text-white">Pengajuan Izin atau Sakit</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Oops!</strong>
                <span class="block sm:inline">Ada beberapa masalah dengan input Anda.</span>
                <ul class="mt-3 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <form action="{{ route('guru.izin.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Jenis Pengajuan -->
                <div class="mb-4">
                    <label for="jenis" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Jenis Pengajuan:</label>
                    <select name="jenis" id="jenis" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline" required>
                        <option value="izin" {{ old('jenis') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('jenis') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </div>

                <!-- Tanggal Mulai & Selesai -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="tanggal_mulai" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Mulai:</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline" required>
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Selesai:</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline" required>
                    </div>
                </div>

                <!-- Alasan -->
                <div class="mb-4">
                    <label for="alasan" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Alasan:</label>
                    <textarea name="alasan" id="alasan" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline" required>{{ old('alasan') }}</textarea>
                </div>

                <!-- Bukti File -->
                <div class="mb-6">
                    <label for="bukti_file" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Unggah Bukti (Opsional):</label>
                    <input type="file" name="bukti_file" id="bukti_file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Maksimal 5MB. Format: JPG, PNG, PDF.</p>
                </div>

                <!-- Tombol Submit -->
                <div class="flex items-center justify-end">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
