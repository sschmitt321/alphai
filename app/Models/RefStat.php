<?php

namespace App\Models;

use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Referral Statistics Model
 */
class RefStat extends Model
{
    protected $table = 'ref_stats';

    protected $fillable = [
        'user_id',
        'direct_invites',
        'team_size',
        'level',
        'total_reward',
        'total_dividend',
    ];

    protected $casts = [
        'total_reward' => 'decimal:8',
        'total_dividend' => 'decimal:8',
    ];

    /**
     * Get user relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user meets level requirements
     */
    public function meetsLevelRequirements(int $level): bool
    {
        $requirements = config("referral.levels.{$level}");
        if (!$requirements) {
            return false;
        }

        return $this->direct_invites >= $requirements['direct_invites']
            && $this->team_size >= $requirements['team_size'];
    }
}

