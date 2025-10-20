<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Log extends Model
{
    protected $table = 'logs'; // Specify the table name
    
    protected $fillable = [
        'user_id',
        'aktivitas',
        'waktu',
        'ip_address',
        'user_agent',
        'meta',
    ];
    
    protected $casts = [
        'waktu' => 'datetime',
        'meta' => 'array',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
