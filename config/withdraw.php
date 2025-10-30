<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Withdrawal Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for withdrawal system
    |
    */

    // Withdrawal fee rate for old users
    'fee_rate_old' => env('WITHDRAW_FEE_RATE_OLD', '0.10'), // 10%

    // Newbie deduction enable flag
    'newbie_deduction_enable' => env('NEWBIE_DEDUCTION_ENABLE', true),

    // Minimum withdrawal amount
    'min_amount' => '10.00',

    // Maximum withdrawal amount per day
    'max_amount_per_day' => '10000.00',

    // Withdrawal processing time (hours)
    'processing_hours' => 24,
];

