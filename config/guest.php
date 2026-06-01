<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Guest Password
    |--------------------------------------------------------------------------
    |
    | This is the default password assigned to all guest accounts when they
    | are created either through the public booking form or by staff adding
    | a new guest profile. Guests should change this password after login.
    |
    */
    'default_password' => env('GUEST_DEFAULT_PASSWORD', 'guest123'),

    /*
    |--------------------------------------------------------------------------
    | Guest Account Auto-Creation
    |--------------------------------------------------------------------------
    |
    | When enabled, user accounts will be automatically created when:
    | - A guest profile is added by staff
    | - A guest makes a booking through the public form
    |
    */
    'auto_create_accounts' => env('GUEST_AUTO_CREATE_ACCOUNTS', true),
];
