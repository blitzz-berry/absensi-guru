<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use App\Models\Izin;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Pastikan hanya admin yang bisa mengakses
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        // Hitung statistik
        $totalGuru = User::where('role', 'guru')->count();
        
        $today = now()->toDateString();
        $absensiHariIni = Absensi::whereDate('tanggal', $today)
            ->join('users', 'absensi.user_id', '=', 'users.id')
            ->where('users.role', 'guru')
            ->select('absensi.*')
            ->get();
            
        $hadirHariIni = $absensiHariIni->where('status', 'hadir')->count();
        $terlambatHariIni = $absensiHariIni->where('status', 'terlambat')->count();
        $izinSakitHariIni = $absensiHariIni->whereIn('status', ['izin', 'sakit'])->count();
        
        // Kehadiran mingguan
        $startDate = now()->startOfWeek();
        $endDate = now()->endOfWeek();
        
        $kehadiranMingguan = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $tanggal = $date->toDateString();
            
            $absensi = Absensi::whereDate('tanggal', $tanggal)
                ->join('users', 'absensi.user_id', '=', 'users.id')
                ->where('users.role', 'guru')
                ->select('absensi.*')
                ->get();
                
            $hadir = $absensi->where('status', 'hadir')->count();
            $terlambat = $absensi->where('status', 'terlambat')->count();
            $izin = $absensi->where('status', 'izin')->count();
            $sakit = $absensi->where('status', 'sakit')->count();
            
            $kehadiranMingguan[] = [
                'tanggal' => $date->format('D'),
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'izin' => $izin,
                'sakit' => $sakit
            ];
        }
        
        // Persentase kehadiran
        $totalAbsensi = $absensiHariIni->count();
        $presentaseHadir = $totalAbsensi > 0 ? round(($hadirHariIni / $totalAbsensi) * 100, 2) : 0;
        $presentaseTerlambat = $totalAbsensi > 0 ? round(($terlambatHariIni / $totalAbsensi) * 100, 2) : 0;
        $presentaseIzinSakit = $totalAbsensi > 0 ? round(($izinSakitHariIni / $totalAbsensi) * 100, 2) : 0;
        
        // Ambil log aktivitas terbaru
        $logs = Log::with('user')
            ->latest()
            ->limit(10)
            ->get();
        
        // Ambil semua guru dengan status absensi terbaru
        $guruDenganAbsensi = User::where('role', 'guru')
            ->with(['absensis' => function($query) {
                $query->whereDate('tanggal', now()->toDateString())->latest();
            }])
            ->get();
        
        return view('dashboard.admin', [
            'totalGuru' => $totalGuru,
            'hadirHariIni' => $hadirHariIni,
            'terlambatHariIni' => $terlambatHariIni,
            'izinSakitHariIni' => $izinSakitHariIni,
            'kehadiranMingguan' => $kehadiranMingguan,
            'presentaseHadir' => $presentaseHadir,
            'presentaseTerlambat' => $presentaseTerlambat,
            'presentaseIzinSakit' => $presentaseIzinSakit,
            'logs' => $logs,
            'guruDenganAbsensi' => $guruDenganAbsensi
        ]);
    }
    
    /**
     * Display the data guru page
     */
    public function dataGuru()
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $guru = User::where('role', 'guru')->paginate(10);
        
        return view('dashboard.admin.data-guru', compact('guru'));
    }
    
    /**
     * Display the rekap absensi page
     */
    public function rekapAbsensi(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        // Ambil data untuk filter
        $teachers = User::where('role', 'guru')->orderBy('name')->get();
        $selectedTeacher = $request->input('guru_id');
        $selectedMonth = $request->input('bulan', now()->month);
        $selectedYear = $request->input('tahun', now()->year);

        // Query dasar
        $query = Absensi::with('user')->orderBy('tanggal', 'desc');

        // Terapkan filter
        if ($selectedTeacher) {
            $query->where('user_id', $selectedTeacher);
        }
        if ($selectedMonth) {
            $query->whereMonth('tanggal', $selectedMonth);
        }
        if ($selectedYear) {
            $query->whereYear('tanggal', $selectedYear);
        }

        $absensi = $query->paginate(15)->withQueryString();

        return view('dashboard.admin.rekap-absensi', compact('absensi', 'teachers', 'selectedTeacher', 'selectedMonth', 'selectedYear'));
    }
    
    /**
     * Display the peta kehadiran page
     */
    public function petaKehadiran()
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        // Ambil data guru dengan lokasi terbaru
        $guru = User::where('role', 'guru')
            ->with(['absensis' => function($query) {
                $query->whereDate('tanggal', now()->toDateString())->latest();
            }])
            ->get();
        
        // Ambil pengaturan sekolah
        $setting = \App\Models\Setting::first();
        
        return view('dashboard.admin.peta-kehadiran', [
            'guru' => $guru,
            'setting' => $setting,
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }
    
    /**
     * Display the pengajuan izin page
     */
    public function pengajuanIzin()
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $izin = Izin::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('dashboard.admin.pengajuan-izin', compact('izin'));
    }
    
    /**
     * Update status pengajuan izin
     */
    public function updateIzin(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);
        
        $izin = Izin::findOrFail($id);
        $oldStatus = $izin->status;
        
        $izin->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);
        
        // Tambahkan log aktivitas
        \App\Models\Log::create([
            'user_id' => $user->id,
            'aktivitas' => 'Memperbarui status pengajuan ' . $izin->jenis . ' untuk ' . $izin->user->name . ' dari ' . $oldStatus . ' menjadi ' . $request->status,
            'waktu' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        
        return redirect()->route('admin.pengajuan.izin')->with('success', 'Status pengajuan izin berhasil diperbarui.');
    }
    
    /**
     * Display detail pengajuan izin
     */
    public function detailIzin($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $izin = Izin::with('user')->findOrFail($id);
        
        return view('dashboard.admin.detail-izin', compact('izin'));
    }

    public function exportExcel(Request $request)
    {
        $teacherId = $request->input('guru_id');
        $month = $request->input('bulan', now()->month);
        $year = $request->input('tahun', now()->year);

        return Excel::download(new \App\Exports\AbsensiExport($teacherId, $month, $year), 'rekap-absensi.xlsx');
    }

    /**
     * Display the notifications page.
     */
    public function notifikasi()
    {
        $logs = \App\Models\Log::with('user')
            ->latest()
            ->paginate(20);

        return view('dashboard.admin.notifikasi', compact('logs'));
    }
}