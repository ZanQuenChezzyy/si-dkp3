<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kelompok extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'tanggal_didirikan' => 'date',
        'tanggal_pengesahan' => 'date',
        'tanggal_status_berubah' => 'date',
    ];

    /**
     * Memeriksa apakah kelompok sudah memenuhi syarat minimal 1 tahun untuk revisi/mutasi data.
     */
    public function canRequestMutation(): bool
    {
        if ($this->status !== 'Aktif') {
            return false;
        }

        $tanggalAcuan = $this->tanggal_pengesahan ?? $this->tanggal_didirikan ?? $this->created_at;
        if (! $tanggalAcuan) {
            return false;
        }

        return Carbon::parse($tanggalAcuan)->lte(now()->subYear());
    }

    /**
     * Menghitung sisa hari hingga kelompok mencapai batas minimal 1 tahun masa registrasi.
     */
    public function sisaHariMenujuMutasi(): int
    {
        if ($this->canRequestMutation()) {
            return 0;
        }

        $tanggalAcuan = $this->tanggal_pengesahan ?? $this->tanggal_didirikan ?? $this->created_at;
        if (! $tanggalAcuan) {
            return 365;
        }

        $targetDate = Carbon::parse($tanggalAcuan)->addYear();

        return max(0, (int) ceil(now()->diffInDays($targetDate, false)));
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

    public function latestRiwayatRegistrasi(): HasOne
    {
        return $this->hasOne(RiwayatRegistrasi::class)->latestOfMany();
    }

    public function kolam_budidayas(): HasMany
    {
        return $this->hasMany(KolamBudidaya::class);
    }

    /**
     * Memeriksa apakah pendaftaran kelompok telah diverifikasi dan disetujui oleh Kepala Dinas.
     */
    public function isApprovedByKadis(): bool
    {
        $riwayat = $this->relationLoaded('latestRiwayatRegistrasi')
            ? $this->getRelation('latestRiwayatRegistrasi')
            : $this->latestRiwayatRegistrasi()->first();

        return $riwayat !== null
            && in_array($riwayat->status_pengajuan, ['Selesai', 'Diterima'], true)
            && $riwayat->tanggal_ttd_kadis !== null;
    }
}
