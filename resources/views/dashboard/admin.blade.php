@extends('layouts.admin-app')

@section('content')
<div class="bg-gray-50 font-poppins min-h-screen">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="text-gray-500 mt-1">Ringkasan aktivitas dan kehadiran guru secara real-time.</p>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <!-- Total Guru -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="flex justify-between items-start">
                    <h2 class="text-gray-500 font-medium text-sm">Total Guru</h2>
                    <div class="bg-blue-100 text-blue-600 p-2 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalGuru }}</p>
            </div>
            <!-- Hadir Hari Ini -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="flex justify-between items-start">
                    <h2 class="text-gray-500 font-medium text-sm">Hadir Hari Ini</h2>
                    <div class="bg-green-100 text-green-600 p-2 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <p class="text-4xl font-bold text-green-500 mt-2">{{ $hadirHariIni }}</p>
            </div>
            <!-- Terlambat -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="flex justify-between items-start">
                    <h2 class="text-gray-500 font-medium text-sm">Terlambat</h2>
                    <div class="bg-yellow-100 text-yellow-600 p-2 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <p class="text-4xl font-bold text-yellow-500 mt-2">{{ $terlambatHariIni }}</p>
            </div>
            <!-- Izin/Sakit -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="flex justify-between items-start">
                    <h2 class="text-gray-500 font-medium text-sm">Izin / Sakit</h2>
                    <div class="bg-red-100 text-red-600 p-2 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-12.728 12.728M5.636 5.636l12.728 12.728"></path></svg>
                    </div>
                </div>
                <p class="text-4xl font-bold text-red-500 mt-2">{{ $izinSakitHariIni }}</p>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Charts -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Grafik Kehadiran Mingguan</h2>
                    <div style="height: 300px;">
                        <canvas id="weeklyAttendanceChart"></canvas>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Log Aktivitas Terbaru</h2>
                    <div class="overflow-y-auto h-80">
                        <table class="w-full text-left">
                            <thead class="text-sm text-gray-500 bg-gray-50 sticky top-0">
                                <tr>
                                    <th scope="col" class="py-3 px-4 font-medium">Waktu</th>
                                    <th scope="col" class="py-3 px-4 font-medium">Nama</th>
                                    <th scope="col" class="py-3 px-4 font-medium">Aktivitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-3 px-4 text-sm text-gray-500 whitespace-nowrap">{{ $log->created_at->format('H:i:s') }}</td>
                                        <td class="py-3 px-4 font-medium text-gray-800 whitespace-nowrap">{{ optional($log->user)->name ?? 'System' }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-600">{{ $log->aktivitas }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-10 text-gray-500">Tidak ada aktivitas terbaru.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column: Pie Chart & Map -->
            <div class="space-y-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col items-center">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Persentase Hari Ini</h2>
                    <div style="height: 220px;">
                        <canvas id="attendancePieChart"></canvas>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Peta Kehadiran</h2>
                    <div id="adminMap" class="h-80 rounded-md z-0 border"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const weeklyData = @json($kehadiranMingguan);
        const pieData = { hadir: {{ $presentaseHadir }}, terlambat: {{ $presentaseTerlambat }}, izin: {{ $presentaseIzinSakit }} };

        Chart.defaults.font.family = 'Poppins';

        const weeklyCtx = document.getElementById('weeklyAttendanceChart').getContext('2d');
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(weeklyData),
                datasets: [
                    { label: 'Hadir', data: Object.values(weeklyData).map(d => d.hadir), backgroundColor: '#34d399', borderRadius: 4 },
                    { label: 'Terlambat', data: Object.values(weeklyData).map(d => d.terlambat), backgroundColor: '#fbbf24', borderRadius: 4 },
                    { label: 'Izin/Sakit', data: Object.values(weeklyData).map(d => d.izin), backgroundColor: '#f87171', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, grid: { drawBorder: false } }, x: { grid: { display: false } } },
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } }
            }
        });

        const pieCtx = document.getElementById('attendancePieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Terlambat', 'Izin/Sakit'],
                datasets: [{ data: [pieData.hadir, pieData.terlambat, pieData.izin], backgroundColor: ['#34d399', '#fbbf24', '#f87171'], borderColor: '#fff', borderWidth: 4 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '70%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }, tooltip: { padding: 10, cornerRadius: 8 } }
            }
        });
    });

    function initMap() {
        const schoolLocation = { lat: -6.200000, lng: 106.816666 };
        const map = new google.maps.Map(document.getElementById("adminMap"), {
            zoom: 14, center: schoolLocation, disableDefaultUI: true,
            styles: [ { "featureType": "all", "elementType": "geometry.fill", "stylers": [ { "weight": "2.00" } ] }, { "featureType": "all", "elementType": "geometry.stroke", "stylers": [ { "color": "#9c9c9c" } ] }, { "featureType": "all", "elementType": "labels.text", "stylers": [ { "visibility": "on" } ] }, { "featureType": "landscape", "elementType": "all", "stylers": [ { "color": "#f2f2f2" } ] }, { "featureType": "landscape", "elementType": "geometry.fill", "stylers": [ { "color": "#ffffff" } ] }, { "featureType": "landscape.man_made", "elementType": "geometry.fill", "stylers": [ { "color": "#ffffff" } ] }, { "featureType": "poi", "elementType": "all", "stylers": [ { "visibility": "off" } ] }, { "featureType": "road", "elementType": "all", "stylers": [ { "saturation": -100 }, { "lightness": 45 } ] }, { "featureType": "road", "elementType": "geometry.fill", "stylers": [ { "color": "#eeeeee" } ] }, { "featureType": "road", "elementType": "labels.text.fill", "stylers": [ { "color": "#7b7b7b" } ] }, { "featureType": "road", "elementType": "labels.text.stroke", "stylers": [ { "color": "#ffffff" } ] }, { "featureType": "road.highway", "elementType": "all", "stylers": [ { "visibility": "simplified" } ] }, { "featureType": "road.arterial", "elementType": "labels.icon", "stylers": [ { "visibility": "off" } ] }, { "featureType": "transit", "elementType": "all", "stylers": [ { "visibility": "off" } ] }, { "featureType": "water", "elementType": "all", "stylers": [ { "color": "#46bcec" }, { "visibility": "on" } ] }, { "featureType": "water", "elementType": "geometry.fill", "stylers": [ { "color": "#c8d7d4" } ] }, { "featureType": "water", "elementType": "labels.text.fill", "stylers": [ { "color": "#070707" } ] }, { "featureType": "water", "elementType": "labels.text.stroke", "stylers": [ { "color": "#ffffff" } ] } ]
        });

        const guruLocations = @json($guruDenganAbsensi);

        guruLocations.forEach(guru => {
            const absensi = guru.absensis.length > 0 ? guru.absensis[0] : null;
            if (absensi && absensi.lokasi_masuk) {
                const locParts = absensi.lokasi_masuk.split(',');
                const lat = parseFloat(locParts[0].replace('Lat: ', ''));
                const lng = parseFloat(locParts[1].replace('Lng: ', ''));

                const isHadir = absensi.status === 'hadir';
                const markerIcon = { url: isHadir ? 'http://maps.google.com/mapfiles/ms/icons/green-dot.png' : 'http://maps.google.com/mapfiles/ms/icons/red-dot.png' };

                const marker = new google.maps.Marker({ position: { lat, lng }, map: map, title: `${guru.name} (${absensi.status})`, icon: markerIcon });

                const infoWindow = new google.maps.InfoWindow({ content: `<div class="font-poppins p-2"><h3 class="font-bold">${guru.name}</h3><p>Status: ${absensi.status}</p><p>Jam Masuk: ${absensi.jam_masuk}</p></div>` });
                marker.addListener('click', () => infoWindow.open(map, marker));
            }
        });
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&callback=initMap&libraries=&v=weekly" async defer></script>
@endpush