<?php

declare(strict_types=1);

namespace App\Services;

use finfo;
use RuntimeException;

/**
 * Mengelola lokasi berkas dokumen di luar document root. Path yang tersimpan
 * di database hanya berupa nama relatif di dalam storage/documents.
 */
final class DocumentFileService
{
    private string $directory;
    private int $maxBytes;

    public function __construct(?string $directory = null, ?int $maxBytes = null)
    {
        $default = STORAGE_PATH . '/documents';
        $this->directory = rtrim($directory ?? $default, '/\\');
        $this->maxBytes = $maxBytes ?? max(1, (int) config('app.uploads.document_max_mb', 10)) * 1024 * 1024;
    }

    /**
     * Memvalidasi dan memindahkan PDF unggahan ke storage/documents dengan nama acak.
     *
     * @param array<string, mixed> $file Elemen dari $_FILES
     * @return array{file_path: string, original_name: string, mime_type: string, file_size: int}
     */
    public function storeUpload(array $file): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new UploadException($this->uploadErrorMessage($error));
        }

        $temporary = (string) ($file['tmp_name'] ?? '');
        if ($temporary === '' || !is_file($temporary) || !is_uploaded_file($temporary)) {
            throw new UploadException('Berkas dokumen tidak valid. Pilih ulang berkas melalui formulir.');
        }

        $size = filesize($temporary);
        if ($size === false || $size <= 0) {
            throw new UploadException('Berkas dokumen kosong atau tidak dapat dibaca.');
        }

        if ($size > $this->maxBytes) {
            throw new UploadException('Ukuran dokumen melebihi batas ' . format_ukuran_file($this->maxBytes) . '.');
        }

        if (!$this->isPdfFile($temporary)) {
            throw new UploadException('Berkas dokumen harus berupa PDF yang valid dan tidak rusak.');
        }

        if (!is_dir($this->directory) && !@mkdir($this->directory, 0775, true) && !is_dir($this->directory)) {
            throw new RuntimeException('Direktori penyimpanan dokumen tidak dapat dibuat.');
        }

        $directory = realpath($this->directory);
        if ($directory === false || !is_dir($directory)) {
            throw new RuntimeException('Direktori penyimpanan dokumen tidak tersedia.');
        }

        $name = bin2hex(random_bytes(16)) . '.pdf';
        $destination = $directory . DIRECTORY_SEPARATOR . $name;

        if (!move_uploaded_file($temporary, $destination)) {
            throw new RuntimeException('Gagal memindahkan berkas dokumen ke penyimpanan.');
        }

        @chmod($destination, 0644);

        return [
            'file_path' => $name,
            'original_name' => $this->safeDownloadName(
                isset($file['name']) && is_string($file['name']) ? $file['name'] : null,
                (int) ($file['id'] ?? 0)
            ),
            'mime_type' => 'application/pdf',
            'file_size' => (int) $size,
        ];
    }

    public function isPdfFile(string $absolutePath): bool
    {
        if (!is_file($absolutePath) || !is_readable($absolutePath)) {
            return false;
        }

        if ($this->mimeType($absolutePath) !== 'application/pdf') {
            return false;
        }

        $handle = @fopen($absolutePath, 'rb');
        if ($handle === false) {
            return false;
        }

        $header = fread($handle, 5);
        fclose($handle);

        return $header === '%PDF-';
    }

    public function deleteStored(string $storedPath): bool
    {
        $absolute = $this->resolve($storedPath);
        if ($absolute === null) {
            return false;
        }

        return @unlink($absolute);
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
