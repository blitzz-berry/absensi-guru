<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat admin
        User::create([
            'name' => 'Admin Sekolah',
            'nip' => 'ADM-001',
            'role' => 'admin',
            'email' => 'admin@sekolah.sch.id',
            'password' => Hash::make('password123'),
        ]);
        
        // Buat guru
        User::create([
            'name' => 'Guru Pengajar',
            'nip' => 'GRU-001',
            'role' => 'guru',
            'email' => 'guru@sekolah.sch.id',
            'password' => Hash::make('password123'),
        ]);
        
        // Buat beberapa guru lainnya
        User::create([
            'name' => 'Guru Satu',
            'nip' => 'GRU-002',
            'role' => 'guru',
            'email' => 'guru002@sekolah.sch.id',
            'password' => Hash::make('password123'),
        ]);
        
        User::create([
            'name' => 'Guru Dua',
            'nip' => 'GRU-003',
            'role' => 'guru',
            'email' => 'guru003@sekolah.sch.id',
            'password' => Hash::make('password123'),
        ]);

        // Buat dimas
        User::create([
            'name' => 'dimas',
            'nip' => 'ADM-002',
            'role' => 'admin',
            'email' => 'alieframadhimas@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        // Buat dega
        User::create([
            'name' => 'dega',
            'nip' => 'GRU-004',
            'role' => 'guru',
            'email' => 'alifilhamramadhimas@gmail.com',
            'password' => Hash::make('password123'),
        ]);
    }
}
