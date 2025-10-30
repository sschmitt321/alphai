<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * User Profit Summary Model
 */
class UserProfitSummary extends Model
{
    protected $table = 'user_profit_summary';

    protected $fillable = [
        'user_id',
        'total_profit',
        'total_bonus',
        'total_withdrawn',
    ];

    protected $casts = [
        'total_profit' => 'decimal:8',
        'total_bonus' => 'decimal:8',
        'total_withdrawn' => 'decimal:8',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

