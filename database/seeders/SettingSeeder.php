<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'nama_sekolah' => 'SMP Negeri 1 Jakarta',
            'alamat_sekolah' => 'Jl. Merdeka No. 1, Jakarta Pusat',
            'jam_masuk' => '07:00',
            'jam_pulang' => '15:00',
            'radius_absen' => '50', // dalam meter
            'lokasi_sekolah_lat' => '-6.2088', // Contoh koordinat Jakarta
            'lokasi_sekolah_lng' => '106.8456',
            'aktif_absen' => true,
        ]);
    }
}
