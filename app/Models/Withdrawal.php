<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Withdrawal Model
 */
class Withdrawal extends Model
{
    protected $fillable = [
        'user_id',
        'withdrawal_no',
        'amount',
        'fee',
        'deduction',
        'final_amount',
        'currency',
        'status',
        'reject_reason',
        'processed_at',
        'processed_by',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'fee' => 'decimal:8',
        'deduction' => 'decimal:8',
        'final_amount' => 'decimal:8',
        'processed_at' => 'datetime',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get processor relationship
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}

