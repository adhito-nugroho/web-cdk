<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AdminNewsService;

final class AdminNewsController extends AdminController
{
    private AdminNewsService $news;

    public function __construct()
    {
        parent::__construct();
        $this->news = new AdminNewsService();
    }

    public function index(): void
    {
        $this->renderAdmin('admin/news/index', 'Berita', 'news', [
            'listing' => $this->news->listing($_GET),
        ]);
    }

    public function create(): void
    {
        $this->renderAdmin('admin/news/form', 'Tambah Berita', 'news', [
            'mode' => 'create',
            'item' => null,
            'values' => $this->news->normalizeValues([]),
            'errors' => [],
            'categories' => $this->news->categories(),
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $result = $this->news->save(null, $_POST, $_FILES, (int) $this->admin['id']);

        if (!$result['ok']) {
            $this->renderAdmin('admin/news/form', 'Tambah Berita', 'news', [
                'mode' => 'create',
                'item' => null,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'categories' => $this->news->categories(),
            ]);
            return;
        }

        flash_set('success', 'Berita berhasil disimpan.');
        $this->redirectTo('/admin/berita/' . (int) $result['id'] . '/ubah');
    }

    /** @param array<string, string> $params */
    public function edit(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/news/form', 'Ubah Berita', 'news', [
            'mode' => 'edit',
            'item' => $item,
            'values' => $this->formValues($item),
            'errors' => [],
            'categories' => $this->news->categories(),
        ]);
    }

    /** @param array<string, string> $params */
    public function update(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);
        $id = (int) $item['id'];

        $result = $this->news->save($id, $_POST, $_FILES, (int) $this->admin['id']);

        if (!$result['ok']) {
            $this->renderAdmin('admin/news/form', 'Ubah Berita', 'news', [
                'mode' => 'edit',
                'item' => $item,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'categories' => $this->news->categories(),
            ]);
            return;
        }

        flash_set('success', 'Perubahan berita berhasil disimpan.');
        $this->redirectTo('/admin/berita/' . $id . '/ubah');
    }

    /** @param array<string, string> $params */
    public function confirmDelete(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/news/delete', 'Hapus Berita', 'news', [
            'item' => $item,
        ]);
    }

    /** @param array<string, string> $params */
    public function destroy(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);

        $result = $this->news->delete((int) $item['id']);
        if (!$result['ok']) {
            flash_set('error', (string) ($result['error'] ?? 'Berita gagal dihapus.'));
            $this->redirectTo('/admin/berita/' . (int) $item['id'] . '/hapus');
        }

        flash_set('success', 'Berita "' . (string) $item['title'] . '" berhasil dihapus.');
        $this->redirectTo('/admin/berita');
    }

    /** @param array<string, string> $params */
    public function preview(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/news/preview', 'Pratinjau: ' . (string) $item['title'], 'news', [
            'item' => $item,
        ]);
    }

    /** @param array<string, string> $params */
    private function findOrFail(array $params): array
    {
        $id = id_positif($params['id'] ?? null);
        if ($id === null) {
            $this->notFound('Berita tidak ditemukan.');
        }

        $item = $this->news->find($id);
        if ($item === null) {
            $this->notFound('Berita tidak ditemukan.');
        }

        return $item;
    }

    /**
     * @param array<string, mixed> $item
     * @return array<string, mixed>
     */
    private function formValues(array $item): array
    {
        $hasImage = tersedia($item['image_path'] ?? null);
        $values = $this->news->normalizeValues([
            'title' => $item['title'] ?? '',
            'category_id' => $item['category_id'] ?? '',
            'excerpt' => $item['excerpt'] ?? '',
            'content' => $item['content'] ?? '',
            'status' => $item['status'] ?? 'draft',
            'published_at' => format_input_datetime(isset($item['published_at']) ? (string) $item['published_at'] : null),
            'is_external' => (int) ($item['is_external'] ?? 0) === 1,
            'source_name' => $item['source_name'] ?? '',
            'source_url' => $item['source_url'] ?? '',
            'image_alt' => $item['image_alt'] ?? '',
            'image_decorative' => $hasImage && ($item['image_alt'] ?? null) === '',
        ], $item);

        $values['image_path'] = $hasImage ? (string) $item['image_path'] : null;
        $values['image_alt_preview'] = (string) ($item['image_alt'] ?? '');

        return $values;
    }
}
