<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurplusFoodPhoto extends Model
{
    protected $fillable = ['path'];

    public function surplusFood(): BelongsTo
    {
        return $this->belongsTo(SurplusFood::class);
    }
}
