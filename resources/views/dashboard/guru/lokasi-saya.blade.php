@extends('layouts.guru-app')

@section('title', 'Lokasi Saya')

<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Lokasi Saya Saat Ini</h3>
            
            <div id="myLocationMap" class="w-full h-96 rounded-lg border mb-4">
                <!-- Google Maps akan dimuat di sini -->
                <div class="w-full h-full flex items-center justify-center bg-gray-100 rounded-lg">
                    <div class="text-center">
                        <span class="material-icons text-5xl text-gray-400">map</span>
                        <p class="mt-2 text-gray-500">Peta lokasi Anda</p>
                        <p class="text-sm text-gray-600 mt-1">Aktifkan Google Maps API untuk melihat peta secara lengkap</p>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Lokasi Terakhir</h4>
                    <div id="locationInfo" class="p-4 bg-gray-50 rounded-md">
                        <p class="text-gray-600">Lokasi belum diakses</p>
                    </div>
                    
                    <button id="getLocationBtn" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                        Dapatkan Lokasi Saya
                    </button>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Radius Absensi</h4>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <p class="text-gray-600">Radius absensi: <span id="radiusValue">{{ $setting->radius_absen ?? '50' }} meter</span></p>
                        <p class="text-gray-600 mt-2">Lokasi sekolah:</p>
                        <p class="text-sm text-gray-600">{{ $setting->nama_sekolah ?? 'Nama Sekolah' }}</p>
                        <p class="text-sm text-gray-600">{{ $setting->alamat_sekolah ?? 'Alamat Sekolah' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Riwayat Lokasi -->
        <div class="bg-white overflow-hidden shadow rounded-lg p-6 mt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Riwayat Lokasi Absensi</h3>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi Masuk</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Pulang</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi Pulang</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse(auth()->user()->absensis()->orderBy('tanggal', 'desc')->limit(10)->get() as $absensi)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $absensi->tanggal->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $absensi->jam_masuk ?: '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($absensi->lokasi_masuk)
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($absensi->lokasi_masuk) }}" target="_blank" class="text-blue-600 hover:text-blue-900">Lihat di Maps</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $absensi->jam_pulang ?: '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($absensi->lokasi_pulang)
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($absensi->lokasi_pulang) }}" target="_blank" class="text-blue-600 hover:text-blue-900">Lihat di Maps</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada riwayat lokasi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi peta
    function initMap() {
        // Ambil data pengaturan sekolah
        const schoolLat = {{ $setting->lokasi_sekolah_lat ?? '-6.2088' }};
        const schoolLng = {{ $setting->lokasi_sekolah_lng ?? '106.8456' }};
        const schoolName = "{{ $setting->nama_sekolah ?? 'Sekolah' }}";
        
        // Lokasi default (sekolah)
        const schoolLocation = { 
            lat: parseFloat(schoolLat), 
            lng: parseFloat(schoolLng) 
        };
        
        // Buat peta
        const map = new google.maps.Map(document.getElementById("myLocationMap"), {
            zoom: 15,
            center: schoolLocation,
        });
        
        // Tambahkan marker untuk lokasi sekolah
        new google.maps.Marker({
            position: schoolLocation,
            map: map,
            title: schoolName,
            icon: {
                url: "http://maps.google.com/mapfiles/ms/icons/red-dot.png"
            },
            label: {
                text: "Sekolah",
                color: "#000",
                fontSize: "10px",
                fontWeight: "bold"
            }
        });
        
        // Jika ada lokasi pengguna, tambahkan marker untuk pengguna
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                
                // Tambahkan marker untuk lokasi pengguna
                new google.maps.Marker({
                    position: userLocation,
                    map: map,
                    title: "Lokasi Anda",
                    icon: {
                        url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
                    },
                    label: {
                        text: "Anda",
                        color: "#000",
                        fontSize: "10px",
                        fontWeight: "bold"
                    }
                });
                
                // Pindahkan center ke lokasi pengguna dan atur zoom
                map.setCenter(userLocation);
                
                // Tampilkan informasi lokasi
                document.getElementById('locationInfo').innerHTML = 
                    '<p class="text-gray-600">Lat: ' + userLocation.lat.toFixed(6) + '</p>' +
                    '<p class="text-gray-600">Lng: ' + userLocation.lng.toFixed(6) + '</p>';
            }, function(error) {
                console.error('Error getting location:', error);
                document.getElementById('locationInfo').innerHTML = 
                    '<p class="text-red-600">Gagal mendapatkan lokasi: ' + error.message + '</p>';
            });
        }
    }
    
    // Dapatkan lokasi saat tombol diklik
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        if (navigator.geolocation) {
            document.getElementById('locationInfo').innerHTML = 
                '<p class="text-gray-600">Mendapatkan lokasi...</p>';
            
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById('locationInfo').innerHTML = 
                    '<p class="text-gray-600">Lat: ' + lat.toFixed(6) + '</p>' +
                    '<p class="text-gray-600">Lng: ' + lng.toFixed(6) + '</p>';
                
                // Jika Google Maps API sudah dimuat, perbarui peta
                if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                    // Ambil peta yang ada dan perbarui center ke lokasi pengguna
                    const mapDiv = document.getElementById("myLocationMap");
                    if(mapDiv.map) {
                        mapDiv.map.setCenter({lat: lat, lng: lng});
                        // Tambahkan marker baru untuk lokasi pengguna
                        new google.maps.Marker({
                            position: {lat: lat, lng: lng},
                            map: mapDiv.map,
                            title: "Lokasi Anda Sekarang",
                            icon: {
                                url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
                            }
                        });
                    }
                }
            }, function(error) {
                let errorMessage;
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = "Pengguna menolak permintaan geolokasi.";
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = "Lokasi tidak tersedia.";
                        break;
                    case error.TIMEOUT:
                        errorMessage = "Waktu permintaan lokasi habis.";
                        break;
                    case error.UNKNOWN_ERROR:
                        errorMessage = "Kesalahan tidak diketahui.";
                        break;
                }
                document.getElementById('locationInfo').innerHTML = 
                    '<p class="text-red-600">' + errorMessage + '</p>';
            });
        } else {
            document.getElementById('locationInfo').innerHTML = 
                '<p class="text-red-600">Geolokasi tidak didukung oleh browser ini.</p>';
        }
    });
    
    // Muat peta saat halaman selesai dimuat
    window.onload = function() {
        // Cek apakah Google Maps API sudah dimuat
        if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
            initMap();
        } else {
            // Muat Google Maps API secara dinamis
            const script = document.createElement('script');
            script.src = 'https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap';
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
        }
    };
</script>