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

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
        'allowed_chat_ids' => env('TELEGRAM_ALLOWED_CHAT_IDS', ''),
        'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET', ''),
    ],

    'whatsapp_bot' => [
        'enabled' => env('WA_BOT_ENABLED', true),
        'url' => env('WA_BOT_URL', 'http://127.0.0.1:3001'),
        'secret' => env('WA_BOT_SECRET', ''),
        'admin_cc_phone' => env('WA_BOT_ADMIN_CC', ''),
        'remind_h1' => env('WA_BOT_REMIND_H1', true),
        'active_start_hour' => (int) env('WA_BOT_ACTIVE_START_HOUR', 7),
        'active_end_hour' => (int) env('WA_BOT_ACTIVE_END_HOUR', 21),
        'timezone' => env('WA_BOT_TIMEZONE', 'Asia/Jakarta'),
        'overdue_early_hours' => (int) env('WA_BOT_OVERDUE_EARLY_HOURS', 4),
        'overdue_late_hours' => (int) env('WA_BOT_OVERDUE_LATE_HOURS', 2),
    ],

];
