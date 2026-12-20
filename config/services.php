<?php

$bmkgAdm4Codes = env('LEPTO_BMKG_ADM4_CODES', '33.74.01.1001,33.22.18.1001');

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'leptospirosis' => [
        'external_csv_url' => env('LEPTO_EXTERNAL_CSV_URL'),
        'bmkg' => [
            'url' => 'https://api.bmkg.go.id/publik/prakiraan-cuaca',
            'adm4_codes' => array_values(array_filter(array_map('trim', explode(',', (string) $bmkgAdm4Codes)))),
        ],
        'cache_keys' => [
            'last_synced_at' => 'leptospirosis.last_synced_at',
            'weather_alert' => 'leptospirosis.weather_alert',
        ],
    ],

    'turnstile' => [
        'site_key' => env('CLOUDFLARE_TURNSTILE_SITE_KEY'),
        'secret_key' => env('CLOUDFLARE_TURNSTILE_SECRET_KEY'),
    ],

];
