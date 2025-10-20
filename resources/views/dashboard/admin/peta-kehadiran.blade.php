@extends('layouts.admin-app')

@section('title', 'Peta Kehadiran')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6 dark:text-white">Peta Kehadiran Real-Time</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left side: Map -->
            <div class="md:col-span-2 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <div id="map" class="w-full h-96 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <span class="material-icons text-5xl text-gray-400">map</span>
                        <p class="mt-2 text-gray-500 dark:text-gray-400">Peta akan muncul di sini</p>
                    </div>
                </div>
            </div>

            <!-- Right side: Teacher List -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 overflow-y-auto" style="max-height: 500px;">
                <h2 class="text-xl font-semibold mb-4 dark:text-white">Daftar Guru Hadir</h2>
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($guru as $item)
                        @if($item->absensis->first() && $item->absensis->first()->lokasi_masuk)
                            <li class="py-3">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $item->name }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Masuk: {{ $item->absensis->first()->jam_masuk }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item->absensis->first()->lokasi_masuk }}</p>
                            </li>
                        @endif
                    @empty
                        <li class="py-3 text-sm text-gray-500 dark:text-gray-400">Tidak ada guru yang hadir hari ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

<script>
    function initMap() {
        const apiKey = @json($googleMapsApiKey);
        const schoolLat = {{ $setting->lokasi_sekolah_lat ?? -6.200000 }};
        const schoolLng = {{ $setting->lokasi_sekolah_lng ?? 106.816666 }};
        
        let mapUrl = `https://www.google.com/maps/embed/v1/view?key=${apiKey}&center=${schoolLat},${schoolLng}&zoom=15`;

        // This is a simplified version. For multiple markers, the full JS API is needed.
        // For now, we just center the map on the school.
        
        const mapFrame = `<iframe width="100%" height="100%" frameborder="0" style="border:0" src="${mapUrl}" allowfullscreen></iframe>`;
        document.getElementById('map').innerHTML = mapFrame;
    }

    document.addEventListener('DOMContentLoaded', initMap);
</script>
@endsection