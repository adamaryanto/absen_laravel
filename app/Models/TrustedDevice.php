<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrustedDevice extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'user_id',
        'device_id',
        'status',
        'first_seen_at',
        'verified_at',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
