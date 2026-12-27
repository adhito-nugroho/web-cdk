<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AdminDocumentService;

final class AdminDocumentController extends AdminController
{
    private AdminDocumentService $documents;

    public function __construct()
    {
        parent::__construct();
        $this->documents = new AdminDocumentService();
    }

    public function index(): void
    {
        $this->renderAdmin('admin/documents/index', 'Dokumen', 'documents', [
            'listing' => $this->documents->listing($_GET),
        ]);
    }

    public function create(): void
    {
        $this->renderAdmin('admin/documents/form', 'Tambah Dokumen', 'documents', [
            'mode' => 'create',
            'item' => null,
            'values' => $this->documents->normalizeValues([]),
            'errors' => [],
            'fileAvailable' => false,
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $result = $this->documents->save(null, $_POST, $_FILES, (int) $this->admin['id']);

        if (!$result['ok']) {
            $this->renderAdmin('admin/documents/form', 'Tambah Dokumen', 'documents', [
                'mode' => 'create',
                'item' => null,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'fileAvailable' => false,
            ]);
            return;
        }

        flash_set('success', 'Dokumen berhasil disimpan.');
        $this->redirectTo('/admin/dokumen/' . (int) $result['id'] . '/ubah');
    }

    /** @param array<string, string> $params */
    public function edit(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/documents/form', 'Ubah Dokumen', 'documents', [
            'mode' => 'edit',
            'item' => $item,
            'values' => $this->formValues($item),
            'errors' => [],
            'fileAvailable' => $this->documents->fileAvailable($item),
        ]);
    }

    /** @param array<string, string> $params */
    public function update(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);
        $id = (int) $item['id'];

        $result = $this->documents->save($id, $_POST, $_FILES, (int) $this->admin['id']);

        if (!$result['ok']) {
            $this->renderAdmin('admin/documents/form', 'Ubah Dokumen', 'documents', [
                'mode' => 'edit',
                'item' => $item,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'fileAvailable' => $this->documents->fileAvailable($item),
            ]);
            return;
        }

        flash_set('success', 'Perubahan dokumen berhasil disimpan.');
        $this->redirectTo('/admin/dokumen/' . $id . '/ubah');
    }

    /** @param array<string, string> $params */
    public function confirmDelete(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/documents/delete', 'Hapus Dokumen', 'documents', [
            'item' => $item,
        ]);
    }

    /** @param array<string, string> $params */
    public function destroy(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);

        $result = $this->documents->delete((int) $item['id']);
        if (!$result['ok']) {
            flash_set('error', (string) ($result['error'] ?? 'Dokumen gagal dihapus.'));
            $this->redirectTo('/admin/dokumen/' . (int) $item['id'] . '/hapus');
        }

        flash_set('success', 'Dokumen "' . (string) $item['title'] . '" berhasil dihapus.');
        $this->redirectTo('/admin/dokumen');
    }

    /** @param array<string, string> $params */
    private function findOrFail(array $params): array
    {
        $id = id_positif($params['id'] ?? null);
        if ($id === null) {
            $this->notFound('Dokumen tidak ditemukan.');
        }

        $item = $this->documents->find($id);
        if ($item === null) {
            $this->notFound('Dokumen tidak ditemukan.');
        }

        return $item;
    }

    /**
     * @param array<string, mixed> $item
     * @return array<string, mixed>
     */
    private function formValues(array $item): array
    {
        return $this->documents->normalizeValues([
            'title' => $item['title'] ?? '',
            'type' => $item['type'] ?? '',
            'number' => $item['number'] ?? '',
            'published_at' => format_input_date(isset($item['published_at']) ? (string) $item['published_at'] : null),
            'uploaded_at' => format_input_datetime(isset($item['uploaded_at']) ? (string) $item['uploaded_at'] : null),
            'description' => $item['description'] ?? '',
            'status' => $item['status'] ?? 'draft',
        ], $item);
    }
}
