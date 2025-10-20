<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Ganti dashboard default ke dashboard yang sesuai dengan role user
Route::get('/dashboard', function () {
    if(auth()->user()->isGuru()) {
        return redirect()->route('dashboard.guru');
    } else if(auth()->user()->isAdmin()) {
        return redirect()->route('dashboard.admin');
    } else {
        // Untuk sementara, tampilkan dashboard default
        return view('dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Dashboard Guru
Route::middleware(['auth'])->group(function () {
    Route::get('/guru/dashboard', [GuruController::class, 'index'])->name('dashboard.guru');
    
    // Route untuk absensi
    Route::post('/guru/absen-masuk', [GuruController::class, 'absenMasuk'])->name('guru.absen.masuk');
    Route::post('/guru/absen-pulang', [GuruController::class, 'absenPulang'])->name('guru.absen.pulang');
    
    // Route untuk halaman-halaman dashboard guru
    Route::get('/guru/absensi-harian', function() {
        return view('dashboard.guru.absensi-harian');
    })->name('absensi.harian');
    
    Route::get('/guru/riwayat-kehadiran', function() {
        return view('dashboard.guru.riwayat-kehadiran');
    })->name('riwayat.kehadiran');
    
    Route::get('/guru/lokasi-saya', [GuruController::class, 'lokasiSaya'])->name('lokasi.saya');
    
    Route::get('/guru/izin-sakit', function() {
        return view('dashboard.guru.izin-sakit');
    })->name('izin.sakit');
    
    Route::post('/guru/izin/store', [GuruController::class, 'storeIzin'])->name('guru.izin.store');
    Route::get('/guru/izin/{id}', [GuruController::class, 'showIzin'])->name('guru.izin.detail');
    
    Route::get('/guru/pengaturan', function() {
        return view('dashboard.guru.pengaturan');
    })->name('pengaturan');
});

// Dashboard Admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('dashboard.admin');
    
    // Route untuk halaman-halaman dashboard admin
    Route::get('/admin/data-guru', [AdminController::class, 'dataGuru'])->name('admin.data.guru');
    Route::get('/admin/data-guru/create', [AdminController::class, 'createGuru'])->name('admin.guru.create');
    Route::post('/admin/data-guru', [AdminController::class, 'storeGuru'])->name('admin.guru.store');
    Route::get('/admin/rekap-absensi', [AdminController::class, 'rekapAbsensi'])->name('admin.rekap.absensi');
    Route::get('/admin/rekap-absensi/export-excel', [AdminController::class, 'exportExcel'])->name('admin.rekap.export.excel');
    Route::get('/admin/peta-kehadiran', [AdminController::class, 'petaKehadiran'])->name('admin.peta.kehadiran');
    Route::get('/admin/pengajuan-izin', [AdminController::class, 'pengajuanIzin'])->name('admin.pengajuan.izin');
    Route::get('/admin/pengajuan-izin/{id}', [AdminController::class, 'detailIzin'])->name('admin.izin.detail');
    Route::put('/admin/pengajuan-izin/{id}', [AdminController::class, 'updateIzin'])->name('admin.izin.update');
    
    // Route tambahan untuk admin
    Route::get('/admin/notifikasi', [AdminController::class, 'notifikasi'])->name('admin.notifikasi');
    

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
