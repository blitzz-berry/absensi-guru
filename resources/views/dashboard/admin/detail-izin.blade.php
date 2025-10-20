@extends('layouts.admin-app')

@section('title', 'Detail Pengajuan Izin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6 dark:text-white">Detail Pengajuan Izin</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left side: Izin Details -->
            <div class="md:col-span-2">
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama Guru</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $izin->user->name }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">NIP</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $izin->user->nip }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Jenis Pengajuan</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ ucfirst($izin->jenis) }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</h3>
                            <p class="mt-1 text-lg font-semibold">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    @if($izin->status == 'pending') bg-yellow-100 text-yellow-800 @elseif($izin->status == 'disetujui') bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($izin->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="sm:col-span-2">
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d M Y') }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Alasan</h3>
                            <p class="mt-1 text-base text-gray-900 dark:text-white whitespace-pre-wrap">{{ $izin->alasan }}</p>
                        </div>
                        @if($izin->bukti_file)
                        <div class="sm:col-span-2">
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Bukti File</h3>
                            <a href="{{ asset('storage/' . $izin->bukti_file) }}" target="_blank" class="mt-1 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Lihat Bukti</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right side: Update Status Form -->
            <div>
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4 dark:text-white">Update Status</h2>
                    <form action="{{ route('admin.izin.update', $izin->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="status" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Status:</label>
                            <select name="status" id="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="disetujui" {{ $izin->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ $izin->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="pending" {{ $izin->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label for="catatan" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Catatan (Opsional):</label>
                            <textarea name="catatan" id="catatan" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline">{{ old('catatan', $izin->catatan) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection