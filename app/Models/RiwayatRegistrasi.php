<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatRegistrasi extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_verifikasi_penyuluh' => 'datetime',
        'tanggal_verifikasi_staf' => 'datetime',
        'tanggal_persetujuan_kabid' => 'datetime',
        'tanggal_ttd_kadis' => 'datetime',
    ];

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(Kelompok::class);
    }
}
