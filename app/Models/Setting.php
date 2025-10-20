<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'alamat_sekolah',
        'jam_masuk',
        'jam_pulang',
        'radius_absen',
        'lokasi_sekolah_lat',
        'lokasi_sekolah_lng',
        'aktif_absen',
        'pengaturan_tambahan',
    ];
    
    protected $casts = [
        'aktif_absen' => 'boolean',
        'pengaturan_tambahan' => 'array',
    ];
}
