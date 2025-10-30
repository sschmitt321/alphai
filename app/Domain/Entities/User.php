<?php

namespace App\Domain\Entities;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * User Entity
 */
class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'inviter_id',
        'invite_code',
        'is_locked',
        'is_admin',
        'locked_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'locked_at' => 'datetime',
        'is_locked' => 'boolean',
        'is_admin' => 'boolean',
        'password' => 'hashed',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }

    /**
     * Check if user is old user (registered >= 3 months and has >= 1 direct invite)
     */
    public function isOldUser(): bool
    {
        $monthsSinceRegistration = $this->created_at->diffInMonths(now());
        $hasDirectInvites = $this->refStats && $this->refStats->direct_invites >= 1;
        
        return $monthsSinceRegistration >= config('referral.old_user_months', 3) && $hasDirectInvites;
    }

    /**
     * Check if user is newbie
     */
    public function isNewbie(): bool
    {
        return !$this->isOldUser();
    }

    /**
     * Get inviter relationship
     */
    public function inviter()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    /**
     * Get invitees relationship
     */
    public function invitees()
    {
        return $this->hasMany(User::class, 'inviter_id');
    }

    /**
     * Get referral stats
     */
    public function refStats()
    {
        return $this->hasOne(\App\Models\RefStat::class);
    }

    /**
     * Get accounts
     */
    public function accounts()
    {
        return $this->hasMany(\App\Models\Account::class);
    }
}

