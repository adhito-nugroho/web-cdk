<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AdminCategoryService;

final class AdminCategoryController extends AdminController
{
    private AdminCategoryService $categories;

    public function __construct()
    {
        parent::__construct();
        $this->categories = new AdminCategoryService();
    }

    public function index(): void
    {
        $this->renderAdmin('admin/categories/index', 'Kategori Berita', 'categories', [
            'categories' => $this->categories->all(),
        ]);
    }

    public function create(): void
    {
        $this->renderAdmin('admin/categories/form', 'Tambah Kategori', 'categories', [
            'mode' => 'create',
            'item' => null,
            'values' => $this->categories->normalizeValues([]),
            'errors' => [],
            'colorOptions' => $this->categories->colorOptions(),
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $result = $this->categories->save(null, $_POST);

        if (!$result['ok']) {
            $this->renderAdmin('admin/categories/form', 'Tambah Kategori', 'categories', [
                'mode' => 'create',
                'item' => null,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'colorOptions' => $this->categories->colorOptions(),
            ]);
            return;
        }

        flash_set('success', 'Kategori berhasil ditambahkan.');
        $this->redirectTo('/admin/kategori');
    }

    /** @param array<string, string> $params */
    public function edit(array $params): void
    {
        $item = $this->findOrFail($params);
        $values = $this->categories->normalizeValues([
            'name' => $item['name'],
            'color' => $item['color'],
            'is_active' => (int) $item['is_active'] === 1,
            'sort_order' => $item['sort_order'],
        ], $item);

        $this->renderAdmin('admin/categories/form', 'Ubah Kategori', 'categories', [
            'mode' => 'edit',
            'item' => $item,
            'values' => $values,
            'errors' => [],
            'colorOptions' => $this->categories->colorOptions(),
        ]);
    }

    /** @param array<string, string> $params */
    public function update(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);
        $id = (int) $item['id'];

        $result = $this->categories->save($id, $_POST);
        if (!$result['ok']) {
            $this->renderAdmin('admin/categories/form', 'Ubah Kategori', 'categories', [
                'mode' => 'edit',
                'item' => $item,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'colorOptions' => $this->categories->colorOptions(),
            ]);
            return;
        }

        flash_set('success', 'Perubahan kategori berhasil disimpan.');
        $this->redirectTo('/admin/kategori');
    }

    /** @param array<string, string> $params */
    public function confirmDelete(array $params): void
    {
        $item = $this->findOrFail($params);
        $id = (int) $item['id'];

        $this->renderAdmin('admin/categories/delete', 'Hapus Kategori', 'categories', [
            'item' => $item,
            'newsCount' => $this->categories->newsCount($id),
            'transferTargets' => $this->categories->transferTargets($id),
        ]);
    }

    /** @param array<string, string> $params */
    public function destroy(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);
        $id = (int) $item['id'];
        $transferTo = id_positif($_POST['transfer_to'] ?? null);

        $result = $this->categories->delete($id, $transferTo);
        if (!$result['ok']) {
            flash_set('error', (string) ($result['error'] ?? 'Kategori gagal dihapus.'));
            $this->redirectTo('/admin/kategori/' . $id . '/hapus');
        }

        flash_set('success', 'Kategori "' . (string) $item['name'] . '" berhasil dihapus.');
        $this->redirectTo('/admin/kategori');
    }

    /** @param array<string, string> $params */
    private function findOrFail(array $params): array
    {
        $id = id_positif($params['id'] ?? null);
        if ($id === null) {
            $this->notFound('Kategori tidak ditemukan.');
        }

        $item = $this->categories->find($id);
        if ($item === null) {
            $this->notFound('Kategori tidak ditemukan.');
        }

        return $item;
    }
}
