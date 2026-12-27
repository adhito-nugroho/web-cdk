<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AdminStatisticService;

final class AdminStatisticController extends AdminController
{
    private AdminStatisticService $statistics;

    public function __construct()
    {
        parent::__construct();
        $this->statistics = new AdminStatisticService();
    }

    public function index(): void
    {
        $this->renderAdmin('admin/statistics/index', 'Statistik', 'statistics', [
            'listing' => $this->statistics->listing($_GET),
        ]);
    }

    public function create(): void
    {
        $this->renderAdmin('admin/statistics/form', 'Tambah Statistik', 'statistics', [
            'mode' => 'create',
            'item' => null,
            'values' => $this->statistics->normalizeValues([]),
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $result = $this->statistics->save(null, $_POST);

        if (!$result['ok']) {
            $this->renderAdmin('admin/statistics/form', 'Tambah Statistik', 'statistics', [
                'mode' => 'create',
                'item' => null,
                'values' => $result['values'],
                'errors' => $result['errors'],
            ]);
            return;
        }

        flash_set('success', 'Data statistik berhasil disimpan.');
        $this->redirectTo('/admin/statistik/' . (int) $result['id'] . '/ubah');
    }

    /** @param array<string, string> $params */
    public function edit(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/statistics/form', 'Ubah Statistik', 'statistics', [
            'mode' => 'edit',
            'item' => $item,
            'values' => $this->formValues($item),
            'errors' => [],
        ]);
    }

    /** @param array<string, string> $params */
    public function update(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);
        $id = (int) $item['id'];

        $result = $this->statistics->save($id, $_POST);
        if (!$result['ok']) {
            $this->renderAdmin('admin/statistics/form', 'Ubah Statistik', 'statistics', [
                'mode' => 'edit',
                'item' => $item,
                'values' => $result['values'],
                'errors' => $result['errors'],
            ]);
            return;
        }

        flash_set('success', 'Perubahan statistik berhasil disimpan.');
        $this->redirectTo('/admin/statistik/' . $id . '/ubah');
    }

    /** @param array<string, string> $params */
    public function confirmDelete(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/statistics/delete', 'Hapus Statistik', 'statistics', [
            'item' => $item,
        ]);
    }

    /** @param array<string, string> $params */
    public function destroy(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);

        $result = $this->statistics->delete((int) $item['id']);
        if (!$result['ok']) {
            flash_set('error', (string) ($result['error'] ?? 'Data statistik gagal dihapus.'));
            $this->redirectTo('/admin/statistik/' . (int) $item['id'] . '/hapus');
        }

        flash_set('success', 'Data statistik berhasil dihapus.');
        $this->redirectTo('/admin/statistik');
    }

    /** @param array<string, string> $params */
    private function findOrFail(array $params): array
    {
        $id = id_positif($params['id'] ?? null);
        if ($id === null) {
            $this->notFound('Data statistik tidak ditemukan.');
        }

        $item = $this->statistics->find($id);
        if ($item === null) {
            $this->notFound('Data statistik tidak ditemukan.');
        }

        return $item;
    }

    /**
     * @param array<string, mixed> $item
     * @return array<string, mixed>
     */
    private function formValues(array $item): array
    {
        return $this->statistics->normalizeValues([
            'region' => $item['region'] ?? '',
            'indicator' => $item['indicator'] ?? '',
            'numeric_value' => $item['numeric_value'] ?? '',
            'unit' => $item['unit'] ?? '',
            'period_label' => $item['period_label'] ?? '',
            'source_name' => $item['source_name'] ?? '',
            'updated_date' => format_input_date(isset($item['updated_date']) ? (string) $item['updated_date'] : null),
            'status' => $item['status'] ?? 'draft',
            'display_on_home' => (int) ($item['display_on_home'] ?? 0) === 1,
            'sort_order' => $item['sort_order'] ?? 0,
            'notes' => $item['notes'] ?? '',
        ], $item);
    }
}
