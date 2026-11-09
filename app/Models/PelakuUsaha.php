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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function profesi(): BelongsTo
    {
        return $this->belongsTo(Profesi::class);
    }
}
