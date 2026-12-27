<?php

declare(strict_types=1);

namespace App\Services;

use finfo;
use RuntimeException;

/**
 * Menyimpan dan melayani berkas gambar unggahan di luar document root
 * (storage/uploads/images). Nama berkas selalu acak dan tipe ditentukan dari
 * isi berkas, bukan dari ekstensi kiriman pengguna.
 */
final class ImageFileService
{
    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private string $directory;
    private int $maxBytes;

    public function __construct(?string $directory = null, ?int $maxBytes = null)
    {
        $this->directory = rtrim($directory ?? (STORAGE_PATH . '/uploads/images'), '/\\');
        $this->maxBytes = $maxBytes ?? max(1, (int) config('app.uploads.image_max_mb', 5)) * 1024 * 1024;
    }

    /**
     * Mendeteksi tipe gambar berdasarkan isi berkas. Mengembalikan null bila
     * berkas bukan JPEG, PNG, atau WebP yang valid.
     *
     * @return array{mime: string, ext: string}|null
     */
    public function detectType(string $absolutePath): ?array
    {
        if (!is_file($absolutePath) || !is_readable($absolutePath) || !class_exists(finfo::class)) {
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = strtolower((string) $finfo->file($absolutePath));

        if (!isset(self::ALLOWED_TYPES[$mime])) {
            return null;
        }

        $info = @getimagesize($absolutePath);
        if (!is_array($info) || (int) ($info[0] ?? 0) < 1 || (int) ($info[1] ?? 0) < 1) {
            return null;
        }

        return ['mime' => $mime, 'ext' => self::ALLOWED_TYPES[$mime]];
    }

    /**
     * Memvalidasi dan memindahkan berkas unggahan ke penyimpanan dengan nama acak.
     *
     * @param array<string, mixed> $file Elemen dari $_FILES
     * @return array{path: string, name: string, mime: string, size: int}
     */
    public function storeUpload(array $file): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new UploadException($this->uploadErrorMessage($error));
        }

        $temporary = (string) ($file['tmp_name'] ?? '');
        if ($temporary === '' || !is_file($temporary) || !is_uploaded_file($temporary)) {
            throw new UploadException('Berkas gambar tidak valid. Pilih ulang berkas melalui formulir.');
        }

        $size = filesize($temporary);
        if ($size === false || $size <= 0) {
            throw new UploadException('Berkas gambar kosong atau tidak dapat dibaca.');
        }

        if ($size > $this->maxBytes) {
            throw new UploadException('Ukuran gambar melebihi batas ' . format_ukuran_file($this->maxBytes) . '.');
        }

        $type = $this->detectType($temporary);
        if ($type === null) {
            throw new UploadException('Format gambar tidak didukung. Gunakan berkas JPEG, PNG, atau WebP yang valid.');
        }

        $directory = $this->ensureDirectory();
        $name = bin2hex(random_bytes(16)) . '.' . $type['ext'];
        $destination = $directory . DIRECTORY_SEPARATOR . $name;

        if (!move_uploaded_file($temporary, $destination)) {
            throw new RuntimeException('Gagal memindahkan berkas gambar ke penyimpanan.');
        }

        @chmod($destination, 0644);

        return [
            'path' => 'uploads/images/' . $name,
            'name' => $name,
            'mime' => $type['mime'],
            'size' => (int) $size,
        ];
    }

    /**
     * Mengembalikan path absolut berkas gambar yang valid di dalam penyimpanan.
     */
    public function resolveStored(string $storedPath): ?string
    {
        $storedPath = trim(str_replace('\\', '/', $storedPath));

        if (preg_match('#^uploads/images/[A-Za-z0-9][A-Za-z0-9._-]*$#', $storedPath) !== 1) {
            return null;
        }

        $base = realpath($this->directory);
        if ($base === false || !is_dir($base)) {
            return null;
        }

        $candidate = $base . DIRECTORY_SEPARATOR . basename($storedPath);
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

    public function deleteStored(string $storedPath): bool
    {
        $absolute = $this->resolveStored($storedPath);
        if ($absolute === null) {
            return false;
        }

        return @unlink($absolute);
    }

    private function ensureDirectory(): string
    {
        if (!is_dir($this->directory) && !@mkdir($this->directory, 0775, true) && !is_dir($this->directory)) {
            throw new RuntimeException('Direktori penyimpanan gambar tidak dapat dibuat.');
        }

        $real = realpath($this->directory);
        if ($real === false || !is_dir($real)) {
            throw new RuntimeException('Direktori penyimpanan gambar tidak tersedia.');
        }

        return $real;
    }

    private function uploadErrorMessage(int $code): string
    {
        $limit = format_ukuran_file($this->maxBytes);

        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "Ukuran gambar melebihi batas unggahan server atau batas {$limit}.",
            UPLOAD_ERR_PARTIAL => 'Berkas gambar hanya terunggah sebagian. Coba unggah ulang.',
            UPLOAD_ERR_NO_FILE => 'Pilih berkas gambar yang akan diunggah.',
            default => 'Berkas gambar gagal diunggah karena kesalahan server. Coba lagi.',
        };
    }
}
