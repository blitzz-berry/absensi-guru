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
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpha', 'belum_absen'])->default('belum_absen');
            $table->string('lokasi_masuk')->nullable(); // Koordinat lokasi saat absen masuk
            $table->string('lokasi_pulang')->nullable(); // Koordinat lokasi saat absen pulang
            $table->string('foto_selfie_masuk')->nullable(); // Path ke foto saat absen masuk
            $table->string('foto_selfie_pulang')->nullable(); // Path ke foto saat absen pulang
            $table->timestamps();
            
            $table->index(['user_id', 'tanggal']); // Index untuk pencarian cepat
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
