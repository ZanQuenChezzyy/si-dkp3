<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PelakuUsaha extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (PelakuUsaha $pelakuUsaha): void {
            if ($pelakuUsaha->isDirty('profesi_id') && $pelakuUsaha->profesi_id !== null) {
                $namaJabatan = Profesi::query()
                    ->whereKey($pelakuUsaha->profesi_id)
                    ->value('nama_profesi');

                if ($namaJabatan !== null) {
                    $pelakuUsaha->attributes['profesi'] = $namaJabatan;
                }
            }
        });
    }

    public function kelompoks(): BelongsToMany
    {
        return $this->belongsToMany(Kelompok::class, 'anggota_kelompoks')
            ->withPivot(['jabatan', 'is_active', 'tanggal_bergabung'])
            ->withTimestamps();
    }

    public function anggota_kelompoks(): HasMany
    {
        return $this->hasMany(AnggotaKelompok::class);
    }

    public function unit_budidayas(): HasMany
    {
        return $this->hasMany(UnitBudidaya::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi non-bentrok ke tabel profesis (karena kolom string `profesi` juga ada di tabel pelaku_usahas).
     */
    public function jabatanProfesi(): BelongsTo
    {
        return $this->belongsTo(Profesi::class, 'profesi_id');
    }

    public function profesi(): BelongsTo
    {
        return $this->belongsTo(Profesi::class, 'profesi_id');
    }

    public function getNamaJabatanAttribute(): string
    {
        $fromRelation = $this->relationLoaded('jabatanProfesi')
            ? $this->getRelation('jabatanProfesi')?->nama_profesi
            : $this->jabatanProfesi()->value('nama_profesi');

        if (! empty($fromRelation)) {
            return $fromRelation;
        }

        $rawProfesi = $this->getRawOriginal('profesi');
        if (! empty($rawProfesi)) {
            return (string) $rawProfesi;
        }

        $fromAnggota = $this->relationLoaded('anggota_kelompoks')
            ? $this->getRelation('anggota_kelompoks')->first()?->jabatan
            : $this->anggota_kelompoks()->value('jabatan');

        return ! empty($fromAnggota) ? (string) $fromAnggota : '-';
    }
}
