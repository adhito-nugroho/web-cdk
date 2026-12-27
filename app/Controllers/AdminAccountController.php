<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AdminAccountService;

final class AdminAccountController extends AdminController
{
    private AdminAccountService $accounts;

    public function __construct()
    {
        parent::__construct();
        $this->requireSuperAdmin();
        $this->accounts = new AdminAccountService();
    }

    public function index(): void
    {
        $this->renderAdmin('admin/accounts/index', 'Akun Admin', 'accounts', [
            'accounts' => $this->accounts->all(),
            'currentAdminId' => (int) $this->admin['id'],
        ]);
    }

    public function create(): void
    {
        $this->renderAdmin('admin/accounts/form', 'Tambah Akun Admin', 'accounts', [
            'mode' => 'create',
            'item' => null,
            'values' => $this->accounts->normalizeValues([]),
            'errors' => [],
            'roles' => $this->accounts->roles(),
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $result = $this->accounts->save(null, $_POST, (int) $this->admin['id']);

        if (!$result['ok']) {
            $this->renderAdmin('admin/accounts/form', 'Tambah Akun Admin', 'accounts', [
                'mode' => 'create',
                'item' => null,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'roles' => $this->accounts->roles(),
            ]);
            return;
        }

        flash_set('success', 'Akun admin berhasil dibuat.');
        $this->redirectTo('/admin/akun');
    }

    /** @param array<string, string> $params */
    public function edit(array $params): void
    {
        $item = $this->findOrFail($params);

        $this->renderAdmin('admin/accounts/form', 'Ubah Akun Admin', 'accounts', [
            'mode' => 'edit',
            'item' => $item,
            'values' => $this->accounts->normalizeValues([
                'name' => $item['name'],
                'username' => $item['username'],
                'role' => $item['role'],
                'is_active' => (int) $item['is_active'] === 1,
            ], $item),
            'errors' => [],
            'roles' => $this->accounts->roles(),
        ]);
    }

    /** @param array<string, string> $params */
    public function update(array $params): void
    {
        $this->verifyCsrf();
        $item = $this->findOrFail($params);
        $id = (int) $item['id'];

        $result = $this->accounts->save($id, $_POST, (int) $this->admin['id']);
        if (!$result['ok']) {
            $this->renderAdmin('admin/accounts/form', 'Ubah Akun Admin', 'accounts', [
                'mode' => 'edit',
                'item' => $item,
                'values' => $result['values'],
                'errors' => $result['errors'],
                'roles' => $this->accounts->roles(),
            ]);
            return;
        }

        flash_set('success', 'Akun admin berhasil diperbarui.');
        $this->redirectTo('/admin/akun');
    }

    /** @param array<string, string> $params */
    private function findOrFail(array $params): array
    {
        $id = id_positif($params['id'] ?? null);
        if ($id === null) {
            $this->notFound('Akun admin tidak ditemukan.');
        }

        $item = $this->accounts->find($id);
        if ($item === null) {
            $this->notFound('Akun admin tidak ditemukan.');
        }

        return $item;
    }
}
