<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profesi extends Model
{
    use HasFactory;

    /** @var list<string> */
    public const ALLOWED_JABATAN = [
        'Ketua Pokdakan',
        'Sekretaris',
        'Bendahara',
        'Anggota Pokdakan',
    ];

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function pelaku_usahas(): HasMany
    {
        return $this->hasMany(PelakuUsaha::class);
    }
}
