@extends('layouts.guru-app')

@section('content')
<div class="bg-gray-50 font-poppins min-h-screen">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1">Selamat Datang Kembali, {{ $user->name }}!</p>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Column: Main Cards -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Welcome Card -->
                <div class="bg-blue-600 text-white p-8 rounded-xl shadow-lg relative overflow-hidden">
                    <div class="relative z-10">
                        <h2 class="text-2xl font-bold">Absensi Real-time</h2>
                        <p class="mt-2 text-blue-100">Lakukan absensi masuk dan pulang dengan mudah melalui panel di bawah ini.</p>
                        <div class="mt-6 flex items-center gap-6">
                            <div class="text-center">
                                <p class="font-semibold text-lg">{{ $tanggalHariIni }}</p>
                            </div>
                            <div class="text-center">
                                <p id="live-clock" class="font-semibold text-lg">{{ $waktuSekarang }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-500 rounded-full opacity-50"></div>
                    <div class="absolute -top-5 -left-16 w-32 h-32 bg-blue-500 rounded-full opacity-50"></div>
                </div>

                <!-- Attendance Action Card -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Lakukan Absensi</h2>
                    <div class="flex flex-col md:flex-row gap-4">
                        <!-- Camera -->
                        <div class="w-full md:w-1/2 bg-gray-100 rounded-lg flex items-center justify-center p-2">
                            <video id="camera-preview" class="bg-black h-48 w-full rounded-md object-cover"></video>
                            <canvas id="camera-canvas" class="hidden"></canvas>
                        </div>
                        <!-- Actions -->
                        <div class="w-full md:w-1/2 flex flex-col gap-4">
                            <button id="absenMasukBtn" class="w-full bg-green-500 text-white font-bold py-4 px-4 rounded-lg shadow-sm hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all flex items-center justify-center text-base">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm-2-5.293l-2.293-2.293a1 1 0 011.414-1.414L10 10.586l3.879-3.88a1 1 0 111.414 1.415l-4.5 4.5a1 1 0 01-1.414 0L8 12.707z"></path></svg>
                                Absen Masuk
                            </button>
                            <button id="absenPulangBtn" class="w-full bg-red-500 text-white font-bold py-4 px-4 rounded-lg shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all flex items-center justify-center text-base">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z"></path></svg>
                                Absen Pulang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Status & Map -->
            <div class="space-y-8">
                <!-- Status Card -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Status & Jam Kehadiran</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Status</span>
                            <span class="font-bold text-lg px-3 py-1 rounded-full 
                                @if($statusKehadiran == 'hadir') bg-green-100 text-green-800
                                @elseif($statusKehadiran == 'terlambat') bg-yellow-100 text-yellow-800
                                @elseif($statusKehadiran == 'pulang') bg-blue-100 text-blue-800
                                @elseif($statusKehadiran == 'belum_absen') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ str_replace('_', ' ', ucfirst($statusKehadiran)) }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center border-t pt-4">
                            <span class="text-gray-500">Jam Masuk</span>
                            <span class="font-bold text-lg text-gray-800">{{ $jamMasuk ?? '--:--' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Jam Pulang</span>
                            <span class="font-bold text-lg text-gray-800">{{ $jamPulang ?? '--:--' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Map Card -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Peta Lokasi Saya</h2>
                    <div id="map" class="h-72 rounded-md z-0 border"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="formAbsenMasuk" action="{{ route('guru.absen.masuk') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="lokasi_masuk" id="lokasi_masuk">
    <input type="hidden" name="foto_selfie_masuk" id="foto_selfie_masuk">
</form>

<form id="formAbsenPulang" action="{{ route('guru.absen.pulang') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="lokasi_pulang" id="lokasi_pulang">
    <input type="hidden" name="foto_selfie_pulang" id="foto_selfie_pulang">
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const clockElement = document.getElementById('live-clock');
        if (clockElement) {
            setInterval(() => {
                const now = new Date();
                clockElement.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            }, 1000);
        }

        const absenMasukBtn = document.getElementById('absenMasukBtn');
        const absenPulangBtn = document.getElementById('absenPulangBtn');
        const video = document.getElementById('camera-preview');
        const canvas = document.getElementById('camera-canvas');
        let stream;

        async function startCamera() {
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                    video.srcObject = stream;
                    await video.play();
                    return true;
                } catch (error) {
                    console.error("Error accessing camera: ", error);
                    alert('Tidak bisa mengakses kamera. Pastikan Anda memberikan izin.');
                    return false;
                }
            }
            return false;
        }

        function stopCamera() {
            if (stream && stream.getTracks) {
                stream.getTracks().forEach(track => track.stop());
            }
        }

        function takePicture() {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, video.videoWidth, video.videoHeight);
            return canvas.toDataURL('image/png');
        }

        function getCurrentLocation(callback) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    callback(`Lat: ${lat}, Lng: ${lng}`);
                }, error => {
                    console.error("Error getting location: ", error);
                    alert('Tidak bisa mendapatkan lokasi. Pastikan GPS Anda aktif.');
                    callback(null);
                }, { enableHighAccuracy: true });
            } else {
                alert('Geolocation tidak didukung oleh browser ini.');
                callback(null);
            }
        }

        async function handleAbsen(type) {
            const btn = type === 'masuk' ? absenMasukBtn : absenPulangBtn;
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<span class="animate-spin h-5 w-5 mr-3 border-t-2 border-b-2 border-white rounded-full"></span>Memproses...`;

            const cameraStarted = await startCamera();
            if (!cameraStarted) {
                btn.disabled = false;
                btn.innerHTML = originalText;
                return;
            }

            setTimeout(() => {
                const picture = takePicture();
                stopCamera(); 
                getCurrentLocation(location => {
                    if (location && picture) {
                        document.getElementById(`lokasi_${type}`).value = location;
                        document.getElementById(`foto_selfie_${type}`).value = picture;
                        document.getElementById(`formAbsen${type.charAt(0).toUpperCase() + type.slice(1)}`).submit();
                    } else {
                        alert('Gagal mengambil foto atau lokasi. Silakan coba lagi.');
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                });
            }, 500); 
        }

        absenMasukBtn.addEventListener('click', () => handleAbsen('masuk'));
        absenPulangBtn.addEventListener('click', () => handleAbsen('pulang'));
    });

    function initMap() {
        const defaultLocation = { lat: -6.200000, lng: 106.816666 }; 
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: defaultLocation,
            disableDefaultUI: true,
            styles: [ { "featureType": "all", "elementType": "geometry.fill", "stylers": [ { "weight": "2.00" } ] }, { "featureType": "all", "elementType": "geometry.stroke", "stylers": [ { "color": "#9c9c9c" } ] }, { "featureType": "all", "elementType": "labels.text", "stylers": [ { "visibility": "on" } ] }, { "featureType": "landscape", "elementType": "all", "stylers": [ { "color": "#f2f2f2" } ] }, { "featureType": "landscape", "elementType": "geometry.fill", "stylers": [ { "color": "#ffffff" } ] }, { "featureType": "landscape.man_made", "elementType": "geometry.fill", "stylers": [ { "color": "#ffffff" } ] }, { "featureType": "poi", "elementType": "all", "stylers": [ { "visibility": "off" } ] }, { "featureType": "road", "elementType": "all", "stylers": [ { "saturation": -100 }, { "lightness": 45 } ] }, { "featureType": "road", "elementType": "geometry.fill", "stylers": [ { "color": "#eeeeee" } ] }, { "featureType": "road", "elementType": "labels.text.fill", "stylers": [ { "color": "#7b7b7b" } ] }, { "featureType": "road", "elementType": "labels.text.stroke", "stylers": [ { "color": "#ffffff" } ] }, { "featureType": "road.highway", "elementType": "all", "stylers": [ { "visibility": "simplified" } ] }, { "featureType": "road.arterial", "elementType": "labels.icon", "stylers": [ { "visibility": "off" } ] }, { "featureType": "transit", "elementType": "all", "stylers": [ { "visibility": "off" } ] }, { "featureType": "water", "elementType": "all", "stylers": [ { "color": "#46bcec" }, { "visibility": "on" } ] }, { "featureType": "water", "elementType": "geometry.fill", "stylers": [ { "color": "#c8d7d4" } ] }, { "featureType": "water", "elementType": "labels.text.fill", "stylers": [ { "color": "#070707" } ] }, { "featureType": "water", "elementType": "labels.text.stroke", "stylers": [ { "color": "#ffffff" } ] } ]
        });
        const marker = new google.maps.Marker({ position: defaultLocation, map: map });

        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(position => {
                const pos = { lat: position.coords.latitude, lng: position.coords.longitude };
                map.setCenter(pos);
                marker.setPosition(pos);
            });
        }
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap&libraries=&v=weekly" async defer></script>
@endpush