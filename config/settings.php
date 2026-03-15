<?php

return [
    'curl_verify' => env('CURL_VERIFY', true),
    'file_storage' => env('FILE_STORAGE', 'local'),
    'upload_to_aws' => env('UPLOAD_TO_AWS', false),
    'rabbitmq' => [
        'active' => env('RABBITMQ_ACTIVE', false),
        'host' => env('RABBITMQ_HOST', '127.0.0.1'),
        'port' => env('RABBITMQ_PORT', '5672'),
        'user' => env('RABBITMQ_USER'),
        'password' => env('RABBITMQ_PASSWORD'),
        'send_queue' => env('RABBITMQ_SEND_QUEUE'),
        'receive_queue' => env('RABBITMQ_RECEIVE_QUEUE'),
        'exchange' => env('RABBITMQ_EXCHANGE', ''),
        'route' => env('RABBITMQ_ROUTE')
    ]
];
