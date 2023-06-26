<?php

return [
    'bot' => [
        'api_token' => env('TELEGRAM_API_TOKEN'),

        'username' => env('TELEGRAM_BOT_USERNAME', ''),

        'api_url' => env('TELEGRAM_API_URL'),
    ],
    'sequrity' => [
        'limitter' => env('TELEGRAM_SEQURITY_ENABLE_LIMITTER'),
        'limit_rate' => env('TELEGRAM_SEQURITY_LIMIT_RATE'),
    ],

    'admins' => env('TELEGRAM_ADMINS', ''),

    'providers' => [
        App\Providers\TelegramServiceProvider::class
    ]

];
