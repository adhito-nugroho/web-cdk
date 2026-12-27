<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;
use App\Repositories\DocumentRepository;

final class AdminDocumentService
{
    private DocumentRepository $documents;
    private DocumentFileService $files;

    public function __construct(
        ?DocumentRepository $documents = null,
        ?DocumentFileService $files = null
    ) {
        $this->documents = $documents ?? new DocumentRepository();
        $this->files = $files ?? new DocumentFileService();
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->documents->findById($id);
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public function listing(array $query): array
    {
        $maxLength = max(1, (int) config('app.publication.search_max_length', 100));
        $search = is_string($query['q'] ?? null) ? trim((string) $query['q']) : '';
        if (mb_strlen($search) > $maxLength) {
            $search = mb_substr($search, 0, $maxLength);
        }

        $status = is_string($query['status'] ?? null) ? trim((string) $query['status']) : '';
        if (!in_array($status, ['draft', 'published'], true)) {
            $status = '';
        }

        $perPage = max(1, (int) config('admin.per_page.documents', 10));
        $page = halaman_valid($query['page'] ?? null);
        $total = $this->documents->countAll($status !== '' ? $status : null, $search);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;

        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        $items = $total === 0
            ? []
            : $this->documents->adminPage($perPage, ($page - 1) * $perPage, $status !== '' ? $status : null, $search);

        $start = $total > 0 && $items !== [] ? (($page - 1) * $perPage) + 1 : 0;
        $end = $start > 0 ? $start + count($items) - 1 : 0;

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'start' => $start,
            'end' => $end,
            'status' => $status,
            'search' => $search,
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed> $files
     * @return array{ok: bool, errors: array<string, string>, id: int|null, values: array<string, mixed>}
     */
    public function save(?int $id, array $input, array $files, int $adminId): array
    {
        $existing = null;
        if ($id !== null) {
            $existing = $this->documents->findById($id);
            if ($existing === null) {
                return [
                    'ok' => false,
                    'errors' => ['_form' => 'Dokumen tidak ditemukan.'],
                    'id' => null,
                    'values' => $this->normalizeValues($input, null),
                ];
            }
        }

        $values = $this->normalizeValues($input, $existing);
        $errors = [];

        $title = (string) $values['title'];
        if ($title === '') {
            $errors['title'] = 'Judul dokumen wajib diisi.';
        } elseif (mb_strlen($title) > 200) {
            $errors['title'] = 'Judul dokumen maksimal 200 karakter.';
        }

        $status = (string) $values['status'];
        if (!in_array($status, ['draft', 'published'], true)) {
            $errors['status'] = 'Status publikasi tidak valid.';
        }
        $isPublished = $status === 'published';

        $type = (string) $values['type'];
        if (mb_strlen($type) > 100) {
            $errors['type'] = 'Jenis dokumen maksimal 100 karakter.';
        }
        if ($isPublished && $type === '') {
            $errors['type'] = 'Jenis dokumen wajib diisi untuk dokumen yang diterbitkan.';
        }

        $number = (string) $values['number'];
        if (mb_strlen($number) > 100) {
            $errors['number'] = 'Nomor dokumen maksimal 100 karakter.';
        }

        $description = (string) $values['description'];
        if (mb_strlen($description) > 5000) {
            $errors['description'] = 'Deskripsi maksimal 5.000 karakter.';
        }

        if ((string) $values['published_at'] !== '' && $values['published_at_iso'] === null) {
            $errors['published_at'] = 'Format tanggal terbit tidak valid.';
        }
        if ($isPublished && $values['published_at_iso'] === null) {
            $errors['published_at'] = 'Tanggal terbit wajib diisi untuk dokumen yang diterbitkan.';
        }

        if ((string) $values['uploaded_at'] !== '' && $values['uploaded_at_iso'] === null) {
            $errors['uploaded_at'] = 'Format tanggal unggah tidak valid.';
        }
        if ($isPublished && $values['uploaded_at_iso'] === null) {
            $errors['uploaded_at'] = 'Tanggal unggah wajib diisi untuk dokumen yang diterbitkan.';
        }

        $oldFilePath = $existing !== null && tersedia($existing['file_path'] ?? null)
            ? (string) $existing['file_path']
            : null;
        $oldOriginalName = $existing !== null && tersedia($existing['original_name'] ?? null)
            ? (string) $existing['original_name']
            : null;
        $oldMime = $existing !== null && tersedia($existing['mime_type'] ?? null)
            ? (string) $existing['mime_type']
            : null;
        $oldSize = $existing !== null && $existing['file_size'] !== null ? (int) $existing['file_size'] : null;

        $stored = null;
        $upload = $files['file'] ?? null;
        $hasUpload = is_array($upload) && (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($hasUpload) {
            try {
                $stored = $this->files->storeUpload($upload);
            } catch (UploadException $exception) {
                $errors['file'] = $exception->getMessage();
            } catch (\Throwable $exception) {
                Logger::error('Gagal menyimpan berkas dokumen: ' . $exception->getMessage());
                $errors['file'] = 'Berkas dokumen gagal diproses. Coba unggah ulang.';
            }
        }

        $filePath = $stored['file_path'] ?? $oldFilePath;
        $originalName = $stored['original_name'] ?? $oldOriginalName;
        $mimeType = $stored['mime_type'] ?? $oldMime;
        $fileSize = $stored['file_size'] ?? $oldSize;

        if ((bool) $values['remove_file'] && $stored === null) {
            $filePath = null;
            $originalName = null;
            $mimeType = null;
            $fileSize = null;
        }

        if ($isPublished) {
            if ($filePath === null || $filePath === '') {
                if (!isset($errors['file'])) {
                    $errors['file'] = 'Berkas PDF wajib diunggah untuk dokumen yang diterbitkan.';
                }
            } elseif ($this->files->resolve((string) $filePath) === null) {
                $errors['file'] = 'Berkas dokumen tidak ditemukan di penyimpanan. Unggah ulang berkas PDF.';
            }
            if ($fileSize === null || $fileSize <= 0) {
                $errors['file'] = $errors['file'] ?? 'Ukuran berkas dokumen belum tercatat. Unggah ulang berkas PDF.';
            }
        }

        $values['file_path'] = $filePath;
        $values['original_name'] = $originalName;
        $values['mime_type'] = $mimeType;
        $values['file_size'] = $fileSize;

        if ($errors !== []) {
            if ($stored !== null) {
                $this->files->deleteStored((string) $stored['file_path']);
            }
            $values['file_path'] = $oldFilePath;
            $values['original_name'] = $oldOriginalName;
            $values['mime_type'] = $oldMime;
            $values['file_size'] = $oldSize;

            return ['ok' => false, 'errors' => $errors, 'id' => $id, 'values' => $values];
        }

        $data = [
            'title' => $title,
            'type' => $type,
            'number' => $number !== '' ? $number : null,
            'published_at' => $values['published_at_iso'],
            'uploaded_at' => $values['uploaded_at_iso'],
            'file_path' => $filePath,
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'description' => $description !== '' ? $description : null,
            'status' => $status,
            'updated_by' => $adminId,
        ];

        try {
            if ($id === null) {
                $data['created_by'] = $adminId;
                $savedId = $this->documents->create($data);
            } else {
                $savedId = $id;
                $this->documents->update($id, $data);
            }
        } catch (\Throwable $exception) {
            Logger::error('Gagal menyimpan dokumen: ' . $exception->getMessage());
            if ($stored !== null) {
                $this->files->deleteStored((string) $stored['file_path']);
            }

            return [
                'ok' => false,
                'errors' => ['_form' => 'Dokumen gagal disimpan. Silakan coba lagi.'],
                'id' => $id,
                'values' => $values,
            ];
        }

        if ($oldFilePath !== null && $oldFilePath !== $filePath) {
            $this->deleteFileIfUnused($oldFilePath, $savedId);
        }

        return ['ok' => true, 'errors' => [], 'id' => $savedId, 'values' => $values];
    }

    /** @return array{ok: bool, error: string|null} */
    public function delete(int $id): array
    {
        $existing = $this->documents->findById($id);
        if ($existing === null) {
            return ['ok' => false, 'error' => 'Dokumen tidak ditemukan.'];
        }

        try {
            $this->documents->delete($id);
        } catch (\Throwable $exception) {
            Logger::error('Gagal menghapus dokumen: ' . $exception->getMessage());

            return ['ok' => false, 'error' => 'Dokumen gagal dihapus. Silakan coba lagi.'];
        }

        $filePath = $existing['file_path'] ?? null;
        if (is_string($filePath) && $filePath !== '') {
            $this->deleteFileIfUnused($filePath, null);
        }

        return ['ok' => true, 'error' => null];
    }

    public function fileAvailable(array $document): bool
    {
        $filePath = $document['file_path'] ?? null;

        return is_string($filePath) && $filePath !== '' && $this->files->resolve($filePath) !== null;
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed>|null $existing
     * @return array<string, mixed>
     */
    public function normalizeValues(array $input, ?array $existing = null): array
    {
        $publishedRaw = trim((string) ($input['published_at'] ?? ''));
        $uploadedRaw = trim((string) ($input['uploaded_at'] ?? ''));
        $status = (string) ($input['status'] ?? 'draft');
        if (!in_array($status, ['draft', 'published'], true)) {
            $status = (string) ($existing['status'] ?? 'draft');
        }

        return [
            'title' => trim((string) ($input['title'] ?? '')),
            'type' => trim((string) ($input['type'] ?? '')),
            'number' => trim((string) ($input['number'] ?? '')),
            'published_at' => $publishedRaw,
            'published_at_iso' => $this->parseDate($publishedRaw),
            'uploaded_at' => $uploadedRaw,
            'uploaded_at_iso' => $this->parseDateTime($uploadedRaw),
            'description' => trim((string) ($input['description'] ?? '')),
            'status' => $status,
            'remove_file' => !empty($input['remove_file']),
            'file_path' => $existing['file_path'] ?? null,
            'original_name' => $existing['original_name'] ?? null,
            'mime_type' => $existing['mime_type'] ?? null,
            'file_size' => $existing['file_size'] ?? null,
        ];
    }

    private function deleteFileIfUnused(string $filePath, ?int $exceptId): void
    {
        try {
            if ($this->documents->countByFilePath($filePath, $exceptId) === 0) {
                $this->files->deleteStored($filePath);
            }
        } catch (\Throwable $exception) {
            Logger::warning('Gagal membersihkan berkas dokumen: ' . $exception->getMessage());
        }
    }

    private function parseDate(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        $timezone = new \DateTimeZone((string) config('app.timezone', 'Asia/Jakarta'));
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);
        $lastErrors = \DateTimeImmutable::getLastErrors();

        if (
            !$parsed instanceof \DateTimeImmutable
            || ($lastErrors !== false && ($lastErrors['warning_count'] > 0 || $lastErrors['error_count'] > 0))
        ) {
            return null;
        }

        return $parsed->format('Y-m-d');
    }

    private function parseDateTime(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        $timezone = new \DateTimeZone((string) config('app.timezone', 'Asia/Jakarta'));
        $formats = ['Y-m-d\TH:i:s', 'Y-m-d\TH:i', 'Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d'];

        foreach ($formats as $format) {
            $parsed = \DateTimeImmutable::createFromFormat('!' . $format, $value, $timezone);
            $lastErrors = \DateTimeImmutable::getLastErrors();
            if (
                $parsed instanceof \DateTimeImmutable
                && ($lastErrors === false || ($lastErrors['warning_count'] === 0 && $lastErrors['error_count'] === 0))
            ) {
                return $parsed->format('Y-m-d H:i:s');
            }
        }

        return null;
    }
}
