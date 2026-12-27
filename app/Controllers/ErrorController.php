<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use Throwable;

final class ErrorController
{
    public function notFound(): void
    {
        http_response_code(404);

        $institution = (array) config('institution', []);

        echo View::render('errors/404', [
            'pageTitle' => 'Halaman tidak ditemukan — ' . (string) ($institution['official_name'] ?? ''),
            'metaDescription' => 'Halaman yang diminta tidak ditemukan.',
            'navigation' => (array) config('navigation', []),
        ]);
    }

    public function serverError(?Throwable $exception = null): void
    {
        if (!headers_sent()) {
            http_response_code(500);
        }

        $institution = (array) config('institution', []);
        $debugMessage = null;

        if ((bool) config('app.debug', false) && $exception !== null) {
            $debugMessage = sprintf(
                '%s di %s:%d',
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine()
            );
        }

        echo View::render('errors/500', [
            'pageTitle' => 'Terjadi kesalahan — ' . (string) ($institution['official_name'] ?? ''),
            'metaDescription' => 'Terjadi kesalahan saat memuat halaman.',
            'navigation' => (array) config('navigation', []),
            'debugMessage' => $debugMessage,
        ]);
    }
}
