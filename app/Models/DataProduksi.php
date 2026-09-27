<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataProduksi extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function unit_budidaya(): BelongsTo
    {
        return $this->belongsTo(UnitBudidaya::class);
    }
}
