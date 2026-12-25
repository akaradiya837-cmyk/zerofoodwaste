<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Restaurant extends Model
{
    protected $fillable = [
        'user_id',
        'restaurant_name',
        'gstin',
        'certificate_number',
        'certificate_expiry',
        'safi_certificate_path',
        'approval_status',
        'approval_rejection_reason',
        'approval_requested_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'certificate_expiry' => 'date',
            'approval_requested_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
