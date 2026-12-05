<?php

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

    'google_maps' => [
        'embed_key' => env('GOOGLE_MAPS_EMBED_KEY'),
        'place_query' => 'Nubek Coffee, Gg. Sari Bunga No.7, Sanur Kaja, Denpasar Selatan, Kota Denpasar, Bali 80239',
        'share_url' => 'https://maps.app.goo.gl/69tnLEzPW99nGZCSA?g_st=iw',
        'directions_url' => 'https://www.google.com/maps/dir/?api=1&destination=Nubek+Coffee,+Gg.+Sari+Bunga+No.7,+Sanur+Kaja,+Denpasar+Selatan,+Kota+Denpasar,+Bali+80239',
    ],

];
