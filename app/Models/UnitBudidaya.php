<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UnitBudidaya extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function pelaku_usaha(): BelongsTo
    {
        return $this->belongsTo(PelakuUsaha::class);
    }

    public function data_produksis(): HasMany
    {
        return $this->hasMany(DataProduksi::class);
    }
}
