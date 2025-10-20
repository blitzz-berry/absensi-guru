<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Izin;
use App\Events\PengajuanIzinBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    /**
     * Display the guru dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Cek absensi hari ini
        $tanggal = now()->toDateString();
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $tanggal)
            ->first();
        
        // Ambil data statistik dasar
        $statusKehadiran = $absensiHariIni ? $absensiHariIni->status : 'belum_absen';
        $jamMasuk = $absensiHariIni ? $absensiHariIni->jam_masuk : null;
        $jamPulang = $absensiHariIni ? $absensiHariIni->jam_pulang : null;
        
        // Jumlah izin/sakit bulan ini
        $izinBulanIni = Izin::where('user_id', $user->id)
            ->whereMonth('tanggal_mulai', now()->month)
            ->whereYear('tanggal_mulai', now()->year)
            ->whereIn('status', ['disetujui', 'pending'])
            ->count();
        
        return view('dashboard.guru', [
            'user' => $user,
            'statusKehadiran' => $statusKehadiran,
            'jamMasuk' => $jamMasuk,
            'jamPulang' => $jamPulang,
            'izinBulanIni' => $izinBulanIni,
            'tanggalHariIni' => now()->format('l, d M Y'),
            'waktuSekarang' => now()->format('H:i:s'),
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }
    
    /**
     * Proses absensi masuk
     */
    public function absenMasuk(Request $request)
    {
        try {
            $user = Auth::user();
            $tanggal = now()->toDateString();
            
            // Validasi request
            $request->validate([
                'lokasi_masuk' => 'required|string',
                'foto_selfie_masuk' => 'required|string', // Ini dalam format base64
            ]);
            
            // Parse lokasi
            $lokasiParts = explode(',', $request->lokasi_masuk);
            if(count($lokasiParts) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format lokasi tidak valid.'
                ], 400);
            }
            
            $userLat = floatval(trim(str_replace('Lat: ', '', $lokasiParts[0])));
            $userLng = floatval(trim(str_replace('Lng: ', '', $lokasiParts[1])));
            
            // Ambil pengaturan lokasi sekolah
            $setting = \App\Models\Setting::first();
            if(!$setting || !$setting->lokasi_sekolah_lat || !$setting->lokasi_sekolah_lng) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengaturan lokasi sekolah belum diatur.'
                ], 400);
            }
            
            $schoolLat = floatval($setting->lokasi_sekolah_lat);
            $schoolLng = floatval($setting->lokasi_sekolah_lng);
            $radius = intval($setting->radius_absen);
            
            // Validasi apakah lokasi berada dalam radius
            $isWithinRadius = \App\Helpers\LocationHelper::isWithinRadius(
                $userLat, 
                $userLng, 
                $schoolLat, 
                $schoolLng, 
                $radius
            );
            
            if(!$isWithinRadius) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lokasi Anda berada di luar radius absen. Anda harus berada di sekitar sekolah untuk absen.'
                ], 400);
            }
            
            // Proses dan simpan foto selfie
            $fotoPath = $this->simpanFotoSelfie($request->foto_selfie_masuk, 'masuk', $user->id);
            
            // Cek apakah sudah absen masuk hari ini
            $absensiHariIni = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $tanggal)
                ->first();
                
            if ($absensiHariIni) {
                if ($absensiHariIni->jam_masuk) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sudah absen masuk hari ini.'
                    ], 400);
                }
                
                // Update data absensi masuk
                $absensiHariIni->update([
                    'jam_masuk' => now()->format('H:i:s'),
                    'lokasi_masuk' => $request->lokasi_masuk,
                    'foto_selfie_masuk' => $fotoPath,
                    'status' => now()->lessThan(now()->startOfDay()->addHours(7)->addMinutes(30)) ? 'hadir' : 'terlambat' // Jam 07:30 sebagai batas terlambat
                ]);
            } else {
                // Buat record absensi baru
                Absensi::create([
                    'user_id' => $user->id,
                    'tanggal' => $tanggal,
                    'jam_masuk' => now()->format('H:i:s'),
                    'lokasi_masuk' => $request->lokasi_masuk,
                    'foto_selfie_masuk' => $fotoPath,
                    'status' => now()->lessThan(now()->startOfDay()->addHours(7)->addMinutes(30)) ? 'hadir' : 'terlambat'
                ]);
            }
            
            // Tambahkan log aktivitas
            \App\Models\Log::create([
                'user_id' => $user->id,
                'aktivitas' => 'Absen masuk',
                'waktu' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Absen masuk berhasil dicatat.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Proses absensi pulang
     */
    public function absenPulang(Request $request)
    {
        try {
            $user = Auth::user();
            $tanggal = now()->toDateString();
            
            // Validasi request
            $request->validate([
                'lokasi_pulang' => 'required|string',
                'foto_selfie_pulang' => 'required|string', // Ini dalam format base64
            ]);
            
            // Parse lokasi
            $lokasiParts = explode(',', $request->lokasi_pulang);
            if(count($lokasiParts) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format lokasi tidak valid.'
                ], 400);
            }
            
            $userLat = floatval(trim(str_replace('Lat: ', '', $lokasiParts[0])));
            $userLng = floatval(trim(str_replace('Lng: ', '', $lokasiParts[1])));
            
            // Ambil pengaturan lokasi sekolah
            $setting = \App\Models\Setting::first();
            if(!$setting || !$setting->lokasi_sekolah_lat || !$setting->lokasi_sekolah_lng) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengaturan lokasi sekolah belum diatur.'
                ], 400);
            }
            
            $schoolLat = floatval($setting->lokasi_sekolah_lat);
            $schoolLng = floatval($setting->lokasi_sekolah_lng);
            $radius = intval($setting->radius_absen);
            
            // Validasi apakah lokasi berada dalam radius
            $isWithinRadius = \App\Helpers\LocationHelper::isWithinRadius(
                $userLat, 
                $userLng, 
                $schoolLat, 
                $schoolLng, 
                $radius
            );
            
            if(!$isWithinRadius) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lokasi Anda berada di luar radius absen. Anda harus berada di sekitar sekolah untuk absen.'
                ], 400);
            }
            
            // Proses dan simpan foto selfie
            $fotoPath = $this->simpanFotoSelfie($request->foto_selfie_pulang, 'pulang', $user->id);
            
            // Cek apakah sudah absen pulang hari ini
            $absensiHariIni = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $tanggal)
                ->first();
                
            if (!$absensiHariIni) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan absen masuk terlebih dahulu.'
                ], 400);
            }
            
            if ($absensiHariIni->jam_pulang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah absen pulang hari ini.'
                ], 400);
            }
            
            // Update data absensi pulang
            $absensiHariIni->update([
                'jam_pulang' => now()->format('H:i:s'),
                'lokasi_pulang' => $request->lokasi_pulang,
                'foto_selfie_pulang' => $fotoPath
            ]);
            
            // Tambahkan log aktivitas
            \App\Models\Log::create([
                'user_id' => $user->id,
                'aktivitas' => 'Absen pulang',
                'waktu' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Absen pulang berhasil dicatat.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Fungsi untuk menyimpan foto selfie dari base64 ke file
     */
    private function simpanFotoSelfie($base64Image, $jenis, $userId)
    {
        // Hapus header data dari base64 jika ada
        $image = $base64Image;
        if (strpos($image, 'data:image') === 0) {
            $image = substr($image, strpos($image, ',') + 1);
        }
        
        // Decode base64
        $imageData = base64_decode($image);
        
        if ($imageData === false) {
            throw new \Exception('Gagal mendekode gambar');
        }
        
        // Buat nama file unik
        $fileName = 'selfie_' . $userId . '_' . $jenis . '_' . time() . '.png';
        
        // Simpan file ke direktori storage
        $path = 'foto-selfie/' . $fileName;
        $fullPath = public_path('storage/' . $path);
        
        // Buat direktori jika belum ada
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        // Simpan file
        file_put_contents($fullPath, $imageData);
        
        return $path;
    }
    
    /**
     * Menyimpan pengajuan izin/sakit
     */
    public function storeIzin(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'jenis' => 'required|in:izin,sakit',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|max:500',
            'bukti_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120' // max 5MB
        ]);
        
        // Proses upload file jika ada
        $buktiFile = null;
        if ($request->hasFile('bukti_file')) {
            $file = $request->file('bukti_file');
            $fileName = 'izin_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'izin-bukti';
            $file->move(public_path('storage/' . $filePath), $fileName);
            $buktiFile = $filePath . '/' . $fileName;
        }
        
        // Buat pengajuan izin
        $izin = Izin::create([
            'user_id' => $user->id,
            'jenis' => $request->jenis,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'bukti_file' => $buktiFile,
            'status' => 'pending', // Default status adalah pending
        ]);

        // Kirim notifikasi real-time ke admin
        PengajuanIzinBaru::dispatch($izin);
        
        // Tambahkan log aktivitas
        \App\Models\Log::create([
            'user_id' => $user->id,
            'aktivitas' => 'Mengajukan ' . $request->jenis . ' dari ' . $request->tanggal_mulai . ' hingga ' . $request->tanggal_selesai,
            'waktu' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        
        return redirect()->route('izin.sakit')->with('success', 'Pengajuan ' . $request->jenis . ' berhasil dikirim.');
    }
    
    /**
     * Menampilkan detail izin
     */
    public function showIzin($id)
    {
        $izin = Izin::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
            
        return view('dashboard.guru.detail-izin', compact('izin'));
    }
    
    /**
     * Menampilkan halaman lokasi saya
     */
    public function lokasiSaya()
    {
        $setting = \App\Models\Setting::first();
        
        return view('dashboard.guru.lokasi-saya', compact('setting'));
    }
}
