<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ImageFileService;

/**
 * Melayani berkas gambar unggahan panel admin dari storage/uploads/images
 * melalui endpoint terkontrol. Berkas tidak pernah berada di document root.
 */
final class MediaController
{
    public function image(array $params): void
    {
        $file = (string) ($params['file'] ?? '');
        $service = new ImageFileService();

        if (preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $file) !== 1) {
            (new ErrorController())->notFound('Berkas gambar tidak ditemukan.');
            return;
        }

        $absolute = $service->resolveStored('uploads/images/' . $file);
        if ($absolute === null) {
            (new ErrorController())->notFound('Berkas gambar tidak ditemukan.');
            return;
        }

        $type = $service->detectType($absolute);
        if ($type === null) {
            (new ErrorController())->notFound('Berkas gambar tidak ditemukan.');
            return;
        }

        $size = filesize($absolute);
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (!headers_sent()) {
            header('Content-Type: ' . $type['mime']);
            header('Content-Length: ' . (string) ($size !== false ? $size : 0));
            header('Content-Disposition: inline; filename="' . $file . '"');
            header('X-Content-Type-Options: nosniff');
            header('Cache-Control: public, max-age=31536000, immutable');
        }

        readfile($absolute);
        exit;
    }
}
