<?php

declare(strict_types=1);

namespace App\Services;

use finfo;

/**
 * Mengelola lokasi berkas dokumen di luar document root. Path yang tersimpan
 * di database hanya berupa nama relatif di dalam storage/documents.
 */
final class DocumentFileService
{
    private string $directory;

    public function __construct(?string $directory = null)
    {
        $default = STORAGE_PATH . '/documents';
        $this->directory = rtrim($directory ?? $default, '/\\');
    }

    /**
     * Mengembalikan path absolut berkas yang valid, atau null bila path keluar
     * dari direktori dokumen atau berkas tidak tersedia.
     */
    public function resolve(string $storedPath): ?string
    {
        $storedPath = trim(str_replace('\\', '/', $storedPath));

        if ($storedPath === '' || str_contains($storedPath, "\0")) {
            return null;
        }

        // Tolak path absolut, drive letter, dan traversal direktori.
        if (str_starts_with($storedPath, '/') || preg_match('#^[A-Za-z]:/#', $storedPath) === 1) {
            return null;
        }

        if (preg_match('#(^|/)\.\.(/|$)#', $storedPath) === 1) {
            return null;
        }

        $base = realpath($this->directory);
        if ($base === false || !is_dir($base)) {
            return null;
        }

        $candidate = $base . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $storedPath);
        $real = realpath($candidate);

        if ($real === false || !is_file($real) || !is_readable($real)) {
            return null;
        }

        $basePrefix = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        if (DIRECTORY_SEPARATOR === '\\') {
            if (stripos($real, $basePrefix) !== 0) {
                return null;
            }
        } elseif (!str_starts_with($real, $basePrefix)) {
            return null;
        }

        return $real;
    }

    public function mimeType(string $absolutePath): ?string
    {
        if (!class_exists(finfo::class) || !is_file($absolutePath)) {
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($absolutePath);

        return is_string($mime) && $mime !== '' ? strtolower($mime) : null;
    }

    public function safeDownloadName(?string $originalName, int $id = 0): string
    {
        $name = str_replace('\\', '/', trim((string) $originalName));
        $name = basename($name);
        $name = preg_replace('/[\x00-\x1F\x7F"<>:|?*\/]/', '', $name) ?? '';
        $name = trim($name, " .\t\n\r\0\x0B");
        $name = ltrim($name, '.');

        if ($name === '') {
            return 'dokumen' . ($id > 0 ? '-' . $id : '') . '.pdf';
        }

        if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'pdf') {
            $name .= '.pdf';
        }

        return $name;
    }

    public function asciiDownloadName(string $filename, int $id = 0): string
    {
        $ascii = preg_replace('/[^\x20-\x7E]/u', '_', $filename);
        if ($ascii === null) {
            $ascii = preg_replace('/[^\x20-\x7E]/', '_', $filename) ?? '';
        }
        $ascii = str_replace(['\\', '"', '%', ';'], '_', $ascii);
        $ascii = trim($ascii, " ._");

        if ($ascii === '' || str_contains($ascii, '___')) {
            return 'dokumen' . ($id > 0 ? '-' . $id : '') . '.pdf';
        }

        return $ascii;
    }
}
