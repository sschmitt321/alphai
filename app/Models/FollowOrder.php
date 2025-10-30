<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Follow Order Model
 */
class FollowOrder extends Model
{
    protected $fillable = [
        'user_id',
        'window_id',
        'order_no',
        'amount',
        'profit',
        'status',
        'settled_at',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'profit' => 'decimal:8',
        'settled_at' => 'datetime',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get window relationship
     */
    public function window(): BelongsTo
    {
        return $this->belongsTo(FollowWindow::class, 'window_id');
    }
}

