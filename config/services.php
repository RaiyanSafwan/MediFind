
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
    'key' => env('RESEND_API_KEY'),
    'from' => env('RESEND_FROM'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Feature 4: Pharmacy Geocoding
    'nominatim' => [
        'url' => env(
            'NOMINATIM_URL',
            'https://nominatim.openstreetmap.org'
        ),
        'user_agent' => env(
            'NOMINATIM_USER_AGENT',
            'MediFind/1.0'
        ),
    ],

    // Feature 4: Driving Route Calculation
    'openrouteservice' => [
        'url' => env(
            'ORS_URL',
            'https://api.heigit.org/openrouteservice'
        ),
        'key' => env('ORS_API_KEY'),
    ],

];
