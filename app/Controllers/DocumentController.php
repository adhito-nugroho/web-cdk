<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Logger;
use App\Services\DocumentFileService;
use App\Services\DocumentService;

final class DocumentController extends PublicController
{
    private DocumentService $documents;
    private DocumentFileService $files;

    public function __construct()
    {
        parent::__construct();
        $this->documents = new DocumentService();
        $this->files = new DocumentFileService();
    }

    public function index(): void
    {
        $listing = $this->documents->listing($_GET);

        $this->renderPublic(
            'publikasi/dokumen-index',
            'Dokumen Publik',
            'publikasi',
            ['listing' => $listing],
            'Daftar dokumen publik resmi Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro.'
        );
    }

    /** @param array<string, string> $params */
    public function download(array $params): void
    {
        $rawId = $params['id'] ?? null;
        $id = is_string($rawId) || is_int($rawId)
            ? filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;

        if ($id === false) {
            (new ErrorController())->notFound('Dokumen tidak ditemukan atau belum diterbitkan.');
            return;
        }

        $document = $this->documents->findForDownload((int) $id);
        if ($document === null) {
            (new ErrorController())->notFound('Dokumen tidak ditemukan atau belum diterbitkan.');
            return;
        }

        $storedPath = is_string($document['file_path'] ?? null) ? $document['file_path'] : '';
        $absolutePath = $storedPath !== '' ? $this->files->resolve($storedPath) : null;

        if ($absolutePath === null) {
            (new ErrorController())->notFound(
                'Berkas dokumen belum tersedia untuk diunduh. Silakan hubungi pengelola website melalui kanal kontak resmi.'
            );
            return;
        }

        $mime = $this->files->mimeType($absolutePath);
        if ($mime !== 'application/pdf') {
            Logger::warning('Berkas dokumen ditolak saat diunduh karena bukan PDF.', [
                'document_id' => (int) $id,
                'mime' => $mime,
            ]);
            (new ErrorController())->notFound('Berkas dokumen tidak dapat diunduh.');
            return;
        }

        $filename = $this->files->safeDownloadName(
            is_string($document['original_name'] ?? null) ? $document['original_name'] : null,
            (int) $id
        );
        $asciiFilename = $this->files->asciiDownloadName($filename, (int) $id);
        $filesize = filesize($absolutePath);

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (!headers_sent()) {
            header('Content-Type: ' . $mime);
            header('Content-Disposition: attachment; filename="' . $asciiFilename . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
            if ($filesize !== false) {
                header('Content-Length: ' . (string) $filesize);
            }
            header('Cache-Control: private, no-store, max-age=0');
            header('Pragma: no-cache');
            header('X-Content-Type-Options: nosniff');
        }

        readfile($absolutePath);
        exit;
    }
}
