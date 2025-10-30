<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Referral Reward Model
 */
class RefReward extends Model
{
    protected $table = 'ref_rewards';

    protected $fillable = [
        'user_id',
        'from_user_id',
        'type',
        'amount',
        'currency',
        'reference_type',
        'reference_id',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get from user relationship
     */
    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    /**
     * Get reference relationship (polymorphic)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}

