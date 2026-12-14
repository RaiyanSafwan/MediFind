<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Local Time Zone
    |--------------------------------------------------------------------------
    |
    | Pharmacy opening hours are stored as local times. "Open now" checks
    | and "updated ... ago" labels use this time zone.
    |
    */

    'timezone' => env('MEDIFIND_TIMEZONE', 'Asia/Dhaka'),

    /*
    |--------------------------------------------------------------------------
    | Stock Freshness Defaults
    |--------------------------------------------------------------------------
    |
    | Used only when the matching system_settings rows do not exist yet.
    | Administrators change the live values from the Stock Freshness
    | settings page, without touching medicine or stock records.
    |
    */

    'stock_freshness' => [
        'confirmed_within_hours' => 24,
        'filter_options_hours' => [24, 72, 168],
    ],

];
