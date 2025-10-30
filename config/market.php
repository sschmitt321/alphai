<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Market Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for market data and trading pairs
    |
    */

    // Default trading pairs
    'default_pairs' => [
        [
            'symbol' => 'BTC/USDT',
            'base' => 'BTC',
            'quote' => 'USDT',
            'price_precision' => 2,
            'amount_precision' => 6,
        ],
        [
            'symbol' => 'ETH/USDT',
            'base' => 'ETH',
            'quote' => 'USDT',
            'price_precision' => 2,
            'amount_precision' => 4,
        ],
    ],

    // Default currency
    'default_currency' => 'USDT',

    // Price update interval (seconds)
    'price_update_interval' => 60,
];

