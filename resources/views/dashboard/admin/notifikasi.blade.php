@extends('layouts.admin-app')

@section('title', 'Notifikasi')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6 dark:text-white">Semua Aktivitas (Log)</h1>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($logs as $log)
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="ml-3">
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $log->user->name ?? 'Sistem' }}</span>
                                    {{ $log->aktivitas }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                    {{ $log->waktu->diffForHumans() }} ({{ $log->waktu->format('d M Y, H:i') }})
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
                        Tidak ada aktivitas.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
@endsection