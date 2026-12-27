<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\SiteService;
use Throwable;

final class ErrorController
{
    public function notFound(mixed $message = null): void
    {
        $message = is_string($message) && trim($message) !== '' ? $message : null;

        http_response_code(404);

        $institution = (array) config('institution', []);
        $data = [
            'pageTitle' => 'Halaman tidak ditemukan — ' . (string) ($institution['official_name'] ?? ''),
            'metaDescription' => 'Halaman yang diminta tidak ditemukan.',
            'navigation' => (array) config('navigation', []),
            'currentNav' => null,
            'institution' => $institution,
        ];

        try {
            $site = new SiteService();
            $data = $site->pageData(null, 'Halaman tidak ditemukan', 'Halaman yang diminta tidak ditemukan.');
        } catch (Throwable) {
            // Database tidak tersedia: tetap tampilkan halaman 404 dengan identitas dari konfigurasi.
        }

        $data['notFoundMessage'] = $message
            ?? 'Alamat yang Anda buka tidak tersedia. Periksa kembali tautan atau kembali ke beranda untuk menemukan informasi yang diperlukan.';

        echo View::render('errors/404', $data);
    }

    public function serverError(?Throwable $exception = null): void
    {
        if (!headers_sent()) {
            http_response_code(500);
        }

        $institution = (array) config('institution', []);
        $data = [
            'pageTitle' => 'Terjadi kesalahan — ' . (string) ($institution['official_name'] ?? ''),
            'metaDescription' => 'Terjadi kesalahan saat memuat halaman.',
            'navigation' => (array) config('navigation', []),
            'currentNav' => null,
            'institution' => $institution,
        ];

        try {
            $site = new SiteService();
            $data = $site->pageData(null, 'Terjadi kesalahan', 'Terjadi kesalahan saat memuat halaman.');
        } catch (Throwable) {
            // Database tidak tersedia: tetap tampilkan halaman 500 dengan identitas dari konfigurasi.
        }

        $debugMessage = null;

        if ((bool) config('app.debug', false) && $exception !== null) {
            $debugMessage = sprintf(
                '%s di %s:%d',
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine()
            );
        }

        $data['debugMessage'] = $debugMessage;

        echo View::render('errors/500', $data);
    }
}
