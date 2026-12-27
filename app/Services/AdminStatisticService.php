<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;
use App\Repositories\StatisticRepository;

final class AdminStatisticService
{
    private StatisticRepository $statistics;

    public function __construct(?StatisticRepository $statistics = null)
    {
        $this->statistics = $statistics ?? new StatisticRepository();
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->statistics->findById($id);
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

        $perPage = max(1, (int) config('admin.per_page.statistics', 10));
        $page = halaman_valid($query['page'] ?? null);
        $total = $this->statistics->countAll($status !== '' ? $status : null, $search);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;

        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        $items = $total === 0
            ? []
            : $this->statistics->adminPage($perPage, ($page - 1) * $perPage, $status !== '' ? $status : null, $search);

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
     * @return array{ok: bool, errors: array<string, string>, id: int|null, values: array<string, mixed>}
     */
    public function save(?int $id, array $input): array
    {
        $existing = null;
        if ($id !== null) {
            $existing = $this->statistics->findById($id);
            if ($existing === null) {
                return [
                    'ok' => false,
                    'errors' => ['_form' => 'Data statistik tidak ditemukan.'],
                    'id' => null,
                    'values' => $this->normalizeValues($input, null),
                ];
            }
        }

        $values = $this->normalizeValues($input, $existing);
        $errors = [];

        $status = (string) $values['status'];
        if (!in_array($status, ['draft', 'published'], true)) {
            $errors['status'] = 'Status publikasi tidak valid.';
        }
        $isPublished = $status === 'published';

        $indicator = (string) $values['indicator'];
        if ($indicator === '' && $isPublished) {
            $errors['indicator'] = 'Indikator wajib diisi untuk statistik yang diterbitkan.';
        } elseif (mb_strlen($indicator) > 200) {
            $errors['indicator'] = 'Indikator maksimal 200 karakter.';
        }

        $region = (string) $values['region'];
        if ($region === '' && $isPublished) {
            $errors['region'] = 'Wilayah wajib diisi untuk statistik yang diterbitkan.';
        } elseif (mb_strlen($region) > 150) {
            $errors['region'] = 'Wilayah maksimal 150 karakter.';
        }

        $period = (string) $values['period_label'];
        if ($period === '' && $isPublished) {
            $errors['period_label'] = 'Periode wajib diisi untuk statistik yang diterbitkan.';
        } elseif (mb_strlen($period) > 50) {
            $errors['period_label'] = 'Periode maksimal 50 karakter.';
        }

        $source = (string) $values['source_name'];
        if ($source === '' && $isPublished) {
            $errors['source_name'] = 'Sumber wajib diisi untuk statistik yang diterbitkan.';
        } elseif (mb_strlen($source) > 255) {
            $errors['source_name'] = 'Sumber maksimal 255 karakter.';
        }

        if ((string) $values['updated_date'] !== '' && $values['updated_date_iso'] === null) {
            $errors['updated_date'] = 'Format tanggal pembaruan tidak valid.';
        }
        if ($isPublished && $values['updated_date_iso'] === null) {
            $errors['updated_date'] = 'Tanggal pembaruan wajib diisi untuk statistik yang diterbitkan.';
        }

        $numericRaw = (string) $values['numeric_value'];
        $numericValue = null;
        if ($numericRaw !== '') {
            $numericValue = $this->parseNumeric($numericRaw);
            if ($numericValue === null) {
                $errors['numeric_value'] = 'Nilai harus berupa angka yang valid (maksimal 4 angka desimal).';
            }
        }

        $unit = (string) $values['unit'];
        if (mb_strlen($unit) > 50) {
            $errors['unit'] = 'Satuan maksimal 50 karakter.';
        }
        if ($numericValue !== null && $unit === '') {
            $errors['unit'] = 'Satuan wajib diisi bila nilai statistik tersedia.';
        }

        $sortOrder = filter_var($values['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < -100000 || $sortOrder > 100000) {
            $errors['sort_order'] = 'Urutan harus berupa bilangan bulat antara -100000 dan 100000.';
        }

        $notes = (string) $values['notes'];
        if (mb_strlen($notes) > 5000) {
            $errors['notes'] = 'Catatan maksimal 5.000 karakter.';
        }

        if ($errors !== []) {
            return ['ok' => false, 'errors' => $errors, 'id' => $id, 'values' => $values];
        }

        $data = [
            'region' => $region !== '' ? $region : null,
            'indicator' => $indicator !== '' ? $indicator : null,
            'numeric_value' => $numericValue,
            'unit' => $unit !== '' ? $unit : null,
            'period_label' => $period !== '' ? $period : null,
            'source_name' => $source !== '' ? $source : null,
            'updated_date' => $values['updated_date_iso'],
            'status' => $status,
            'display_on_home' => (bool) $values['display_on_home'] ? 1 : 0,
            'sort_order' => (int) $sortOrder,
            'notes' => $notes !== '' ? $notes : null,
        ];

        try {
            if ($id === null) {
                $savedId = $this->statistics->create($data);
            } else {
                $savedId = $id;
                $this->statistics->update($id, $data);
            }
        } catch (\Throwable $exception) {
            Logger::error('Gagal menyimpan statistik: ' . $exception->getMessage());

            return [
                'ok' => false,
                'errors' => ['_form' => 'Data statistik gagal disimpan. Silakan coba lagi.'],
                'id' => $id,
                'values' => $values,
            ];
        }

        return ['ok' => true, 'errors' => [], 'id' => $savedId, 'values' => $values];
    }

    /** @return array{ok: bool, error: string|null} */
    public function delete(int $id): array
    {
        $existing = $this->statistics->findById($id);
        if ($existing === null) {
            return ['ok' => false, 'error' => 'Data statistik tidak ditemukan.'];
        }

        try {
            $this->statistics->delete($id);
        } catch (\Throwable $exception) {
            Logger::error('Gagal menghapus statistik: ' . $exception->getMessage());

            return ['ok' => false, 'error' => 'Data statistik gagal dihapus. Silakan coba lagi.'];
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
        $status = (string) ($input['status'] ?? 'draft');
        if (!in_array($status, ['draft', 'published'], true)) {
            $status = (string) ($existing['status'] ?? 'draft');
        }

        $updatedRaw = trim((string) ($input['updated_date'] ?? ''));
        $sortRaw = trim((string) ($input['sort_order'] ?? ($existing['sort_order'] ?? '0')));
        if ($sortRaw === '') {
            $sortRaw = '0';
        }

        $numericRaw = trim((string) ($input['numeric_value'] ?? ''));
        if (str_contains($numericRaw, ',') && !str_contains($numericRaw, '.')) {
            $numericRaw = str_replace(',', '.', $numericRaw);
        }

        return [
            'region' => trim((string) ($input['region'] ?? '')),
            'indicator' => trim((string) ($input['indicator'] ?? '')),
            'numeric_value' => $numericRaw,
            'unit' => trim((string) ($input['unit'] ?? '')),
            'period_label' => trim((string) ($input['period_label'] ?? '')),
            'source_name' => trim((string) ($input['source_name'] ?? '')),
            'updated_date' => $updatedRaw,
            'updated_date_iso' => $this->parseDate($updatedRaw),
            'status' => $status,
            'display_on_home' => array_key_exists('display_on_home', $input)
                ? !empty($input['display_on_home'])
                : ($existing !== null ? (int) $existing['display_on_home'] === 1 : false),
            'sort_order' => $sortRaw,
            'notes' => trim((string) ($input['notes'] ?? '')),
        ];
    }

    private function parseNumeric(string $value): ?string
    {
        if (preg_match('/^-?\d{1,14}(?:\.\d{1,4})?$/', $value) !== 1) {
            return null;
        }

        return $value;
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
}
