<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/public'): string
    {
        $content = self::capture($view, $data);

        if ($layout === null) {
            return $content;
        }

        $data['content'] = $content;

        return self::capture($layout, $data);
    }

    public static function partial(string $view, array $data = []): void
    {
        echo self::capture($view, $data);
    }

    private static function capture(string $view, array $data): string
    {
        if (!preg_match('/^[a-zA-Z0-9_.\-\/]+$/', $view) || str_contains($view, '..')) {
            throw new RuntimeException('Nama view tidak valid.');
        }

        $file = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('View tidak ditemukan: ' . $view);
        }

        extract($data, EXTR_SKIP);
        ob_start();

        try {
            require $file;
            return (string) ob_get_clean();
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
    }
}
