<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurplusFood extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id', 'food_item', 'quantity', 'portions', 'available_until',
        'pickup_location', 'notes', 'photo_path', 'status',
    ];

    protected function casts(): array
    {
        return ['available_until' => 'datetime'];
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'restaurant_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(FoodRequest::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(SurplusFoodPhoto::class);
    }
}
