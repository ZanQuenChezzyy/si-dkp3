<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelompok extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $casts = [
        'tanggal_didirikan' => 'date',
    ];

    public function penyuluh(): BelongsTo
    {
        return $this->belongsTo(Penyuluh::class);
    }

    public function anggota(): BelongsToMany
    {
        return $this->belongsToMany(PelakuUsaha::class, 'anggota_kelompoks')
            ->withPivot(['jabatan', 'is_active', 'tanggal_bergabung'])
            ->withTimestamps();
    }

    public function anggota_kelompoks(): HasMany
    {
        return $this->hasMany(AnggotaKelompok::class);
    }

    public function riwayat_registrasis(): HasMany
    {
        return $this->hasMany(RiwayatRegistrasi::class);
    }
}
