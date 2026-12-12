<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Video Analysis API
    |--------------------------------------------------------------------------
    |
    | The upload workflow can read a video and turn it into keywords, tags,
    | and description drafts. The mock driver works locally; switch to the
    | "http" driver and set an endpoint to plug in a real video-understanding
    | service without changing application code.
    |
    */

    'video_ai' => [
        'driver' => env('VIDEO_AI_DRIVER', 'mock'),
        'endpoint' => env('VIDEO_AI_ENDPOINT'),
        'api_key' => env('VIDEO_AI_API_KEY'),
        'timeout' => (int) env('VIDEO_AI_TIMEOUT', 120),
        'disk' => env('VIDEO_AI_DISK', 'local'),
        'max_upload_mb' => (int) env('VIDEO_AI_MAX_UPLOAD_MB', 200),
    ],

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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],
];
