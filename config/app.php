<?php

declare(strict_types=1);

return [
    'name' => (string) env('APP_NAME', 'CDK Bojonegoro'),
    'env' => (string) env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => rtrim((string) env('APP_URL', ''), '/'),
    'timezone' => (string) env('APP_TIMEZONE', 'Asia/Jakarta'),
    'locale' => 'id',
    'home' => [
        'news_limit' => 3,
        'statistics_limit' => 4,
        'programs_limit' => 3,
        'services_limit' => 4,
        'documents_limit' => 4,
    ],
    'publication' => [
        'news_per_page' => 6,
        'documents_per_page' => 10,
        'search_max_length' => 100,
    ],
    'uploads' => [
        'image_max_mb' => (int) env('UPLOAD_IMAGE_MAX_MB', 5),
        'document_max_mb' => (int) env('UPLOAD_DOCUMENT_MAX_MB', 10),
    ],
];
