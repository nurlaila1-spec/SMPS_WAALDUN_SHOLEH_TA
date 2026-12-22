<?php

return [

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

    // Konfigurasi Face Recognition Python Flask
    'face' => [
        'url' => env(
            'FACE_SERVICE_URL',
            'http://127.0.0.1:5001'
        ),
    ],

    // Konfigurasi batas waktu keterlambatan presensi
    'attendance' => [
        'late_after' => env(
            'ATTENDANCE_LATE_AFTER',
            '07:30'
        ),
    ],

    // Konfigurasi Telegram Bot Presensi
    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'admin_chat_id' => env('TELEGRAM_ADMIN_CHAT_ID'),
    ],

];