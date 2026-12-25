<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'surplus_food_id',
        'organization_id',
        'status',
        'collected_at',
        'delivery_status',
        'delivery_company',
        'delivery_person',
        'estimated_delivery_at',
    ];

    protected function casts(): array
    {
        return [
            'collected_at' => 'datetime',
            'estimated_delivery_at' => 'datetime',
        ];
    }

    public function surplusFood(): BelongsTo
    {
        return $this->belongsTo(SurplusFood::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organization_id');
    }
}
