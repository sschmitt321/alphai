<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Follow Trading Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for follow trading system including windows, quotas, and rates
    |
    */

    // Daily windows (13:00 and 20:00)
    'windows' => [
        'times' => ['13:00', '20:00'],
        'timezone' => 'Asia/Shanghai',
    ],

    // Base quota per day
    'base_quota' => 2,

    // Newbie extra quota (days 2-6, +4 per day)
    'newbie_extra' => [
        'enabled' => true,
        'days' => [2, 3, 4, 5, 6],
        'quota_per_day' => 4,
    ],

    // Referrer extra quota trigger (when downline assets >= 30% of referrer)
    'referrer_extra' => [
        'enabled' => true,
        'threshold_rate' => '0.30', // 30%
    ],

    // Order amount percentage of total assets
    'order_amount_rate' => '0.01', // 1%

    // Profit rate range
    'profit_rate' => [
        'min' => '0.50',
        'max' => '0.60',
    ],

    // Window validity duration (in minutes)
    'window_valid_duration' => 30,
];

