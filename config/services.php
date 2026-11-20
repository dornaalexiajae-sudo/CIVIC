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

    'sms' => [
        'enabled' => env('SMS_ENABLED', false),
        'url' => env('SMS_URL', 'https://api.semaphore.co/api/v4/messages'),
        'key' => env('SMS_API_KEY'),
        'sender' => env('SMS_SENDER'),
        // false: send right after the response (no worker needed, no retries).
        // true: push to the queue; run `php artisan queue:work` so failures are retried.
        'queue' => env('SMS_QUEUE', false),
    ],

    'sightengine' => [
        // AI-generated photo check (App\Services\AiImageChecker). Keys: sightengine.com > Dashboard > API keys.
        'api_user' => env('SIGHTENGINE_API_USER'),
        'api_secret' => env('SIGHTENGINE_API_SECRET'),
    ],

    'orion' => [
        // Orion session recording on staff pages; the tag is left out when this is empty.
        'script_id' => env('ORION_SCRIPT_ID'),
    ],

];
