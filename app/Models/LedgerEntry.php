<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Ledger Entry Model
 */
class LedgerEntry extends Model
{
    protected $fillable = [
        'user_id',
        'account_id',
        'currency',
        'amount',
        'type',
        'reference_type',
        'reference_id',
        'description',
        'balance_after',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'balance_after' => 'decimal:8',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get account relationship
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get reference relationship (polymorphic)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}

