<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Account Model
 */
class Account extends Model
{
    protected $fillable = [
        'user_id',
        'currency',
        'balance',
        'frozen',
        'type',
    ];

    protected $casts = [
        'balance' => 'decimal:8',
        'frozen' => 'decimal:8',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get ledger entries
     */
    public function ledgerEntries()
    {
        return $this->hasMany(LedgerEntry::class);
    }
}

