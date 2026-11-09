<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataProduksi extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function unit_budidaya(): BelongsTo
    {
        return $this->belongsTo(UnitBudidaya::class);
    }
}
