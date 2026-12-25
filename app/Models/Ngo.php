<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ngo extends Model
{
    protected $fillable = [
        'user_id',
        'organization_name',
        'organization_type',
        'registration_number',
        'organization_description',
        'organization_address',
        'city',
        'state',
        'pincode',
        'contact_person',
        'phone_number',
        'organization_approved',
        'organization_approved_at',
    ];

    protected function casts(): array
    {
        return [
            'organization_approved' => 'boolean',
            'organization_approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
