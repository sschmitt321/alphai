<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'inviter_id',
        'invite_code',
        'registered_at',
        'is_locked',
        'is_admin',
        'kyc_status',
        'level',
        'direct_referrals_count',
        'team_size',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'registered_at' => 'datetime',
            'password' => 'hashed',
            'is_locked' => 'boolean',
            'is_admin' => 'boolean',
        ];
    }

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
     * Get the user's inviter
     */
    public function inviter()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    /**
     * Get the user's direct referrals
     */
    public function referrals()
    {
        return $this->hasMany(User::class, 'inviter_id');
    }

    /**
     * Check if user is old user (registered >= 3 months AND direct referrals >= 1)
     */
    public function isOldUser(): bool
    {
        $monthsRegistered = $this->registered_at->diffInMonths(now());
        return $monthsRegistered >= config('referral.old_user_months', 3) 
            && $this->direct_referrals_count >= config('referral.old_user_direct_referrals', 1);
    }

    /**
     * Check if user is newbie (not old user)
     */
    public function isNewbie(): bool
    {
        return !$this->isOldUser();
    }
}
