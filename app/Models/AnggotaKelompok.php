<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnggotaKelompok extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $casts = [
        'tanggal_bergabung' => 'date',
        'is_active' => 'boolean',
    ];

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(Kelompok::class);
    }

    public function pelaku_usaha(): BelongsTo
    {
        return $this->belongsTo(PelakuUsaha::class);
    }
}
