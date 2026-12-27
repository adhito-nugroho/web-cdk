<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;
use App\Repositories\NewsCategoryRepository;
use App\Repositories\NewsRepository;

/**
 * Logika panel admin untuk berita: validasi, slug unik, unggah gambar
 * terkontrol, draf/terbit, serta pembersihan berkas gambar.
 */
final class AdminNewsService
{
    private NewsRepository $news;
    private NewsCategoryRepository $categories;
    private ImageFileService $images;

    public function __construct(
        ?NewsRepository $news = null,
        ?NewsCategoryRepository $categories = null,
        ?ImageFileService $images = null
    ) {
        $this->news = $news ?? new NewsRepository();
        $this->categories = $categories ?? new NewsCategoryRepository();
        $this->images = $images ?? new ImageFileService();
    }

    /** @return array<int, array<string, mixed>> */
    public function categories(): array
    {
        return $this->categories->allOrdered();
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->news->findById($id);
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

        $perPage = max(1, (int) config('admin.per_page.news', 10));
        $page = halaman_valid($query['page'] ?? null);
        $total = $this->news->countAll($status !== '' ? $status : null, $search);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;

        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        $items = $total === 0
            ? []
            : $this->news->adminPage($perPage, ($page - 1) * $perPage, $status !== '' ? $status : null, $search);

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
            $existing = $this->news->findById($id);
            if ($existing === null) {
                return [
                    'ok' => false,
                    'errors' => ['_form' => 'Berita tidak ditemukan.'],
                    'id' => null,
                    'values' => $this->normalizeValues($input),
                ];
            }
        }

        $values = $this->normalizeValues($input, $existing);
        $errors = [];

        $title = (string) $values['title'];
        if ($title === '') {
            $errors['title'] = 'Judul wajib diisi.';
        } elseif (mb_strlen($title) > 80) {
            $errors['title'] = 'Judul maksimal 80 karakter.';
        }

        $status = (string) $values['status'];
        if (!in_array($status, ['draft', 'published'], true)) {
            $errors['status'] = 'Status publikasi tidak valid.';
        }
        $isPublished = $status === 'published';

        $categoryId = id_positif($values['category_id']);
        if ($categoryId === null || $this->categories->findById($categoryId) === null) {
            $errors['category_id'] = 'Kategori wajib dipilih dari daftar kategori yang tersedia.';
            $categoryId = null;
        }

        $excerpt = (string) $values['excerpt'];
        $content = (string) $values['content'];
        if (mb_strlen($excerpt) > 5000) {
            $errors['excerpt'] = 'Ringkasan maksimal 5.000 karakter.';
        }
        if (mb_strlen($content) > 200000) {
            $errors['content'] = 'Isi berita terlalu panjang.';
        }
        if ($isPublished) {
            if ($excerpt === '') {
                $errors['excerpt'] = 'Ringkasan wajib diisi untuk berita yang diterbitkan.';
            }
            if ($content === '') {
                $errors['content'] = 'Isi berita wajib diisi untuk berita yang diterbitkan.';
            }
            if ($values['published_at_iso'] === null) {
                $errors['published_at'] = 'Tanggal terbit wajib diisi untuk berita yang diterbitkan.';
            }
        }

        if ((string) $values['published_at'] !== '' && $values['published_at_iso'] === null) {
            $errors['published_at'] = 'Format tanggal terbit tidak valid.';
        }

        $isExternal = (bool) $values['is_external'];
        $sourceName = (string) $values['source_name'];
        $sourceUrl = (string) $values['source_url'];

        if (mb_strlen($sourceName) > 255) {
            $errors['source_name'] = 'Nama sumber maksimal 255 karakter.';
        }
        if ($sourceUrl !== '' && !$this->isSafeHttpUrl($sourceUrl)) {
            $errors['source_url'] = 'Tautan sumber harus berupa alamat http:// atau https:// yang valid.';
        } elseif (mb_strlen($sourceUrl) > 500) {
            $errors['source_url'] = 'Tautan sumber maksimal 500 karakter.';
        }
        if ($isPublished && $isExternal && $sourceName === '') {
            $errors['source_name'] = 'Berita dari luar wilayah kerja wajib mencantumkan sumber yang jelas.';
        }

        $altInput = (string) $values['image_alt'];
        if (mb_strlen($altInput) > 255) {
            $errors['image_alt'] = 'Teks alternatif gambar maksimal 255 karakter.';
        }

        $oldImagePath = $existing !== null && tersedia($existing['image_path'] ?? null)
            ? (string) $existing['image_path']
            : null;
        $defaultImagePath = $oldImagePath;
        $storedImage = null;

        $upload = $files['image'] ?? null;
        $hasUpload = is_array($upload) && (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($hasUpload) {
            try {
                $storedImage = $this->images->storeUpload($upload);
            } catch (UploadException $exception) {
                $errors['image'] = $exception->getMessage();
            } catch (\Throwable $exception) {
                Logger::error('Gagal menyimpan gambar berita: ' . $exception->getMessage());
                $errors['image'] = 'Berkas gambar gagal diproses. Coba unggah ulang.';
            }
        }

        $imagePath = $defaultImagePath;
        if ($storedImage !== null) {
            $imagePath = (string) $storedImage['path'];
        } elseif ((bool) $values['remove_image']) {
            $imagePath = null;
        }

        $decorative = $imagePath !== null && (bool) $values['image_decorative'];
        if ($imagePath !== null && $isPublished && !$decorative && $altInput === '') {
            $errors['image_alt'] = 'Teks alternatif gambar wajib diisi untuk gambar informatif. Centang "gambar dekoratif" bila gambar tidak menyampaikan informasi.';
        }

        if ($imagePath === null) {
            $imageAlt = null;
        } elseif ($decorative) {
            $imageAlt = '';
        } else {
            $imageAlt = $altInput !== '' ? $altInput : null;
        }

        $values['image_path'] = $imagePath;
        $values['image_alt_preview'] = $decorative ? '' : $altInput;

        if ($errors !== []) {
            if ($storedImage !== null) {
                $this->images->deleteStored((string) $storedImage['path']);
                $values['image_path'] = $defaultImagePath;
            }

            return ['ok' => false, 'errors' => $errors, 'id' => $id, 'values' => $values];
        }

        $data = [
            'category_id' => (int) $categoryId,
            'title' => $title,
            'excerpt' => $excerpt !== '' ? $excerpt : null,
            'content' => $content !== '' ? $content : null,
            'image_path' => $imagePath,
            'image_alt' => $imageAlt,
            'source_name' => $sourceName !== '' ? $sourceName : null,
            'source_url' => $sourceUrl !== '' ? $sourceUrl : null,
            'is_external' => $isExternal ? 1 : 0,
            'published_at' => $values['published_at_iso'],
            'status' => $status,
            'updated_by' => $adminId,
        ];

        try {
            if ($id === null) {
                $baseSlug = $existing !== null ? (string) $existing['slug'] : $title;
                $data['slug'] = slug_unik(
                    $baseSlug,
                    fn (string $candidate): bool => $this->news->slugExists($candidate),
                    190
                );
                $data['created_by'] = $adminId;
                $savedId = $this->news->create($data);
            } else {
                $savedId = $id;
                $this->news->update($id, $data);
            }
        } catch (\Throwable $exception) {
            Logger::error('Gagal menyimpan berita: ' . $exception->getMessage());
            if ($storedImage !== null) {
                $this->images->deleteStored((string) $storedImage['path']);
            }

            return [
                'ok' => false,
                'errors' => ['_form' => 'Berita gagal disimpan. Silakan coba lagi.'],
                'id' => $id,
                'values' => $values,
            ];
        }

        if ($oldImagePath !== null && $oldImagePath !== $imagePath && str_starts_with($oldImagePath, 'uploads/')) {
            $this->deleteImageIfUnused($oldImagePath, $savedId);
        }

        return ['ok' => true, 'errors' => [], 'id' => $savedId, 'values' => $values];
    }

    /** @return array{ok: bool, error: string|null} */
    public function delete(int $id): array
    {
        $existing = $this->news->findById($id);
        if ($existing === null) {
            return ['ok' => false, 'error' => 'Berita tidak ditemukan.'];
        }

        try {
            $this->news->delete($id);
        } catch (\Throwable $exception) {
            Logger::error('Gagal menghapus berita: ' . $exception->getMessage());

            return ['ok' => false, 'error' => 'Berita gagal dihapus. Silakan coba lagi.'];
        }

        $imagePath = $existing['image_path'] ?? null;
        if (is_string($imagePath) && str_starts_with($imagePath, 'uploads/')) {
            $this->deleteImageIfUnused($imagePath, null);
        }

        return ['ok' => true, 'error' => null];
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed>|null $existing
     * @return array<string, mixed>
     */
    public function normalizeValues(array $input, ?array $existing = null): array
    {
        $publishedRaw = trim((string) ($input['published_at'] ?? ''));
        $publishedIso = $this->parseDateTime($publishedRaw);
        $status = (string) ($input['status'] ?? 'draft');
        if (!in_array($status, ['draft', 'published'], true)) {
            $status = (string) ($existing['status'] ?? 'draft');
        }

        $imagePath = $existing['image_path'] ?? null;
        $imageAlt = (string) ($input['image_alt'] ?? ($existing['image_alt'] ?? ''));

        return [
            'title' => trim((string) ($input['title'] ?? '')),
            'category_id' => (string) ($input['category_id'] ?? ($existing['category_id'] ?? '')),
            'excerpt' => trim((string) ($input['excerpt'] ?? '')),
            'content' => (string) ($input['content'] ?? ''),
            'status' => $status,
            'published_at' => $publishedRaw,
            'published_at_iso' => $publishedIso,
            'is_external' => !empty($input['is_external']),
            'source_name' => trim((string) ($input['source_name'] ?? '')),
            'source_url' => trim((string) ($input['source_url'] ?? '')),
            'image_alt' => $imageAlt,
            'image_decorative' => !empty($input['image_decorative']),
            'remove_image' => !empty($input['remove_image']),
            'image_path' => is_string($imagePath) && $imagePath !== '' ? $imagePath : null,
            'image_alt_preview' => $imageAlt,
            'slug' => (string) ($existing['slug'] ?? ''),
        ];
    }

    private function deleteImageIfUnused(string $imagePath, ?int $exceptId): void
    {
        try {
            $references = $this->news->countByImagePath($imagePath, $exceptId);
            if ($references === 0) {
                $this->images->deleteStored($imagePath);
            }
        } catch (\Throwable $exception) {
            Logger::warning('Gagal membersihkan berkas gambar berita: ' . $exception->getMessage());
        }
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

    private function isSafeHttpUrl(string $url): bool
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        return preg_match('#^https?://#i', $url) === 1;
    }
}
