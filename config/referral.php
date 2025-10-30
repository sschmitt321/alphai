<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Referral System Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for referral and reward system
    |
    */

    // Reward rates
    'reward_rates' => [
        'referrer' => '0.10',      // 10% for referrer
        'admin_notify' => '0.05',  // 5% for admin (if notified)
        'parent' => '0.05',        // 5% for parent (if admin not notified)
        'newbie_next_day' => '0.10', // 10% for newbie next day
    ],

    // Level definitions
    'levels' => [
        1 => [
            'direct_invites' => 3,
            'team_size' => 0,
            'one_time_reward_self' => '50',
            'one_time_reward_parent' => '50',
            'dividend_rate' => '0.005', // 0.5%
        ],
        2 => [
            'direct_invites' => 5,
            'team_size' => 20,
            'one_time_reward_self' => '200',
            'one_time_reward_parent' => '0',
            'dividend_rate' => '0.01', // 1%
        ],
        3 => [
            'direct_invites' => 8,
            'team_size' => 50,
            'one_time_reward_self' => '500',
            'one_time_reward_parent' => '0',
            'dividend_rate' => '0.015', // 1.5%
        ],
        4 => [
            'direct_invites' => 15,
            'team_size' => 200,
            'one_time_reward_self' => '1500',
            'one_time_reward_parent' => '0',
            'dividend_rate' => '0.02', // 2%
        ],
        5 => [
            'direct_invites' => 20,
            'team_size' => 500,
            'one_time_reward_self' => '3000',
            'one_time_reward_parent' => '0',
            'dividend_rate' => '0.025', // 2.5%
        ],
    ],

    // Old user definition (months since registration)
    'old_user_months' => 3,
    'old_user_min_direct_invites' => 1,

    // Invite token expiration (in days)
    'invite_token_expire_days' => 7,
];

