<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah')->nullable();
            $table->string('alamat_sekolah')->nullable();
            $table->string('jam_masuk')->default('07:00'); // Jam absen masuk default
            $table->string('jam_pulang')->default('15:00'); // Jam absen pulang default
            $table->string('radius_absen')->default('50'); // Radius absen dalam meter
            $table->string('lokasi_sekolah_lat')->nullable(); // Latitude lokasi sekolah
            $table->string('lokasi_sekolah_lng')->nullable(); // Longitude lokasi sekolah
            $table->boolean('aktif_absen')->default(true); // Status apakah absen sedang aktif
            $table->json('pengaturan_tambahan')->nullable(); // Pengaturan tambahan dalam bentuk JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
