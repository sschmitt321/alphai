<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Follow Quota Model
 */
class FollowQuota extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'base_quota',
        'extra_quota',
        'used_quota',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get available quota
     */
    public function getAvailableQuotaAttribute(): int
    {
        return max(0, $this->base_quota + $this->extra_quota - $this->used_quota);
    }
}

