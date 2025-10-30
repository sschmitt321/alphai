<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Follow Window Model
 */
class FollowWindow extends Model
{
    protected $fillable = [
        'date',
        'time',
        'start_at',
        'end_at',
        'code',
        'reward_rate',
        'is_settled',
        'settled_at',
    ];

    protected $casts = [
        'date' => 'date',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'settled_at' => 'datetime',
        'reward_rate' => 'decimal:4',
        'is_settled' => 'boolean',
    ];

    /**
     * Get follow orders
     */
    public function orders(): HasMany
    {
        return $this->hasMany(FollowOrder::class, 'window_id');
    }

    /**
     * Check if window is currently active
     */
    public function isActive(): bool
    {
        $now = now();
        return $now >= $this->start_at && $now <= $this->end_at && !$this->is_settled;
    }

    /**
     * Get reward rate as Decimal
     */
    public function rewardRate(): \App\Support\Decimal
    {
        return \App\Support\Decimal::of($this->reward_rate);
    }
}

