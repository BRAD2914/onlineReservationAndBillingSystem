<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Currency Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the currency settings for the application
    |
    */

    'code' => env('CURRENCY_CODE', 'PHP'),
    'symbol' => env('CURRENCY_SYMBOL', '₱'),
    'locale' => env('CURRENCY_LOCALE', 'en_PH'),
    'decimals' => 2,
    'decimal_separator' => '.',
    'thousands_separator' => ',',
];
