<?php

namespace App\Services\Referral;

use App\Domain\Entities\User;
use App\Models\RefStat;
use App\Support\Decimal;
use Illuminate\Support\Facades\DB;

/**
 * Referral Service
 * Handles referral relationships, statistics, and level management
 */
class ReferralService
{
    /**
     * Bind inviter to user
     */
    public function bindInviter(int $userId, int $inviterId): void
    {
        DB::transaction(function () use ($userId, $inviterId) {
            $user = User::findOrFail($userId);
            $user->update(['inviter_id' => $inviterId]);

            // Update inviter stats
            $inviterStats = RefStat::firstOrCreate(
                ['user_id' => $inviterId],
                [
                    'direct_invites' => 0,
                    'team_size' => 0,
                    'level' => 0,
                    'total_reward' => 0,
                    'total_dividend' => 0,
                ]
            );

            $inviterStats->increment('direct_invites');
            $this->updateTeamSize($inviterId);
            $this->checkLevelUp($inviterId);
        });
    }

    /**
     * Update team size recursively
     */
    protected function updateTeamSize(int $userId): void
    {
        $user = User::findOrFail($userId);
        $teamSize = User::where('inviter_id', $userId)->count();
        
        // Add all downline team sizes
        $downlines = User::where('inviter_id', $userId)->pluck('id');
        foreach ($downlines as $downlineId) {
            $downlineStats = RefStat::where('user_id', $downlineId)->first();
            if ($downlineStats) {
                $teamSize += $downlineStats->team_size;
            }
        }

        $stats = RefStat::firstOrCreate(
            ['user_id' => $userId],
            [
                'direct_invites' => 0,
                'team_size' => 0,
                'level' => 0,
                'total_reward' => 0,
                'total_dividend' => 0,
            ]
        );

        $stats->update(['team_size' => $teamSize]);
    }

    /**
     * Check and update user level
     */
    public function checkLevelUp(int $userId): void
    {
        $stats = RefStat::where('user_id', $userId)->first();
        if (!$stats) {
            return;
        }

        $currentLevel = $stats->level;
        $newLevel = $currentLevel;

        // Check each level from highest to lowest
        for ($level = 5; $level >= 1; $level--) {
            if ($stats->meetsLevelRequirements($level)) {
                $newLevel = $level;
                break;
            }
        }

        if ($newLevel > $currentLevel) {
            $stats->update(['level' => $newLevel]);
            // TODO: Trigger level up reward
        }
    }

    /**
     * Get referral statistics for user
     */
    public function getStats(int $userId): array
    {
        $stats = RefStat::where('user_id', $userId)->first();
        $user = User::findOrFail($userId);

        return [
            'direct_invites' => $stats?->direct_invites ?? 0,
            'team_size' => $stats?->team_size ?? 0,
            'level' => $stats?->level ?? 0,
            'total_reward' => $stats?->total_reward ?? 0,
            'total_dividend' => $stats?->total_dividend ?? 0,
            'invite_code' => $user->invite_code,
        ];
    }

    /**
     * Get team members
     */
    public function getTeam(int $userId, int $depth = 1): array
    {
        $user = User::findOrFail($userId);
        $team = [];

        $directInvitees = User::where('inviter_id', $userId)->get();
        foreach ($directInvitees as $invitee) {
            $team[] = [
                'user_id' => $invitee->id,
                'name' => $invitee->name,
                'email' => $invitee->email,
                'registered_at' => $invitee->created_at,
                'children' => $depth > 1 ? $this->getTeam($invitee->id, $depth - 1) : [],
            ];
        }

        return $team;
    }
}

