<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'absensi';
    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'lokasi_masuk',
        'lokasi_pulang',
        'foto_selfie_masuk',
        'foto_selfie_pulang',
    ];
    
    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime:H:i',
        'jam_pulang' => 'datetime:H:i',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Akses URL foto selfie masuk
     */
    public function getFotoSelfieMasukUrlAttribute()
    {
        return $this->foto_selfie_masuk ? asset('storage/' . $this->foto_selfie_masuk) : null;
    }
    
    /**
     * Akses URL foto selfie pulang
     */
    public function getFotoSelfiePulangUrlAttribute()
    {
        return $this->foto_selfie_pulang ? asset('storage/' . $this->foto_selfie_pulang) : null;
    }
}
