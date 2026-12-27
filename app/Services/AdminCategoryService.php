<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;
use App\Repositories\NewsCategoryRepository;

final class AdminCategoryService
{
    private NewsCategoryRepository $categories;

    public function __construct(?NewsCategoryRepository $categories = null)
    {
        $this->categories = $categories ?? new NewsCategoryRepository();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->categories->allOrdered();
    }

    /** @return array<int, array<string, mixed>> */
    public function active(): array
    {
        return $this->categories->active();
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->categories->findById($id);
    }

    /** @return array<string, string> */
    public function colorOptions(): array
    {
        return (array) config('admin.category_colors', []);
    }

    public function newsCount(int $id): int
    {
        return $this->categories->countNews($id);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function transferTargets(int $exceptId): array
    {
        return array_values(array_filter(
            $this->categories->allOrdered(),
            static fn (array $category): bool => (int) $category['id'] !== $exceptId
        ));
    }

    /**
     * @param array<string, mixed> $input
     * @return array{ok: bool, errors: array<string, string>, id: int|null, values: array<string, mixed>}
     */
    public function save(?int $id, array $input): array
    {
        $existing = null;
        if ($id !== null) {
            $existing = $this->categories->findById($id);
            if ($existing === null) {
                return [
                    'ok' => false,
                    'errors' => ['_form' => 'Kategori tidak ditemukan.'],
                    'id' => null,
                    'values' => $this->normalizeValues($input),
                ];
            }
        }

        $values = $this->normalizeValues($input, $existing);
        $errors = [];

        $name = (string) $values['name'];
        if ($name === '') {
            $errors['name'] = 'Nama kategori wajib diisi.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Nama kategori maksimal 100 karakter.';
        } elseif ($this->categories->nameExists($name, $id)) {
            $errors['name'] = 'Nama kategori sudah digunakan.';
        }

        $color = (string) $values['color'];
        $colors = $this->colorOptions();
        if (!array_key_exists($color, $colors)) {
            $errors['color'] = 'Pilih warna dari daftar warna yang telah diuji kontrasnya.';
        }

        $sortOrder = filter_var($values['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < -100000 || $sortOrder > 100000) {
            $errors['sort_order'] = 'Urutan harus berupa bilangan bulat antara -100000 dan 100000.';
        }

        if ($errors !== []) {
            return ['ok' => false, 'errors' => $errors, 'id' => $id, 'values' => $values];
        }

        $data = [
            'name' => $name,
            'color' => $color,
            'is_active' => (bool) $values['is_active'] ? 1 : 0,
            'sort_order' => (int) $sortOrder,
        ];

        try {
            if ($id === null) {
                $data['slug'] = slug_unik(
                    $name,
                    fn (string $candidate): bool => $this->categories->slugExists($candidate),
                    120
                );
                $savedId = $this->categories->create($data);
            } else {
                $savedId = $id;
                $this->categories->update($id, $data);
                $data['slug'] = (string) $existing['slug'];
            }
        } catch (\Throwable $exception) {
            Logger::error('Gagal menyimpan kategori berita: ' . $exception->getMessage());

            return [
                'ok' => false,
                'errors' => ['_form' => 'Kategori gagal disimpan. Silakan coba lagi.'],
                'id' => $id,
                'values' => $values,
            ];
        }

        $values['slug'] = (string) $data['slug'];
        $values['id'] = $savedId;

        return ['ok' => true, 'errors' => [], 'id' => $savedId, 'values' => $values];
    }

    /**
     * Menghapus kategori. Bila masih dipakai berita, berita wajib dipindahkan
     * lebih dahulu ke kategori lain.
     *
     * @return array{ok: bool, error: string|null}
     */
    public function delete(int $id, ?int $transferTo): array
    {
        $existing = $this->categories->findById($id);
        if ($existing === null) {
            return ['ok' => false, 'error' => 'Kategori tidak ditemukan.'];
        }

        $newsCount = $this->categories->countNews($id);

        if ($newsCount > 0) {
            if ($transferTo === null || $transferTo === $id) {
                return [
                    'ok' => false,
                    'error' => 'Kategori masih digunakan oleh ' . $newsCount . ' berita. Pilih kategori tujuan pemindahan berita terlebih dahulu.',
                ];
            }

            $target = $this->categories->findById($transferTo);
            if ($target === null) {
                return ['ok' => false, 'error' => 'Kategori tujuan pemindahan tidak ditemukan.'];
            }
        }

        try {
            $deleted = $newsCount > 0
                ? $this->categories->deleteWithTransfer($id, (int) $transferTo)
                : $this->categories->delete($id);
        } catch (\Throwable $exception) {
            Logger::error('Gagal menghapus kategori berita: ' . $exception->getMessage());

            return ['ok' => false, 'error' => 'Kategori gagal dihapus. Silakan coba lagi.'];
        }

        if (!$deleted) {
            return ['ok' => false, 'error' => 'Kategori gagal dihapus.'];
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
        $colors = $this->colorOptions();
        $defaultColor = (string) array_key_first($colors);
        $sortRaw = trim((string) ($input['sort_order'] ?? ($existing['sort_order'] ?? '0')));
        if ($sortRaw === '') {
            $sortRaw = '0';
        }

        $color = (string) ($input['color'] ?? ($existing['color'] ?? $defaultColor));

        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'color' => $color,
            'is_active' => array_key_exists('is_active', $input)
                ? !empty($input['is_active'])
                : ($existing !== null ? (int) $existing['is_active'] === 1 : true),
            'sort_order' => $sortRaw,
            'slug' => (string) ($existing['slug'] ?? ''),
        ];
    }
}
