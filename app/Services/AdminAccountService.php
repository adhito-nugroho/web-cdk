<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;
use App\Repositories\AdminUserRepository;

final class AdminAccountService
{
    private AdminUserRepository $users;
    private AdminAuthService $auth;

    public function __construct(
        ?AdminUserRepository $users = null,
        ?AdminAuthService $auth = null
    ) {
        $this->users = $users ?? new AdminUserRepository();
        $this->auth = $auth ?? new AdminAuthService($this->users);
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->users->allOrdered();
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->users->findById($id);
    }

    /** @return array<string, string> */
    public function roles(): array
    {
        return (array) config('admin.roles', []);
    }

    /**
     * @param array<string, mixed> $input
     * @return array{ok: bool, errors: array<string, string>, id: int|null, values: array<string, mixed>}
     */
    public function save(?int $id, array $input, int $actingAdminId): array
    {
        $existing = null;
        if ($id !== null) {
            $existing = $this->users->findById($id);
            if ($existing === null) {
                return [
                    'ok' => false,
                    'errors' => ['_form' => 'Akun admin tidak ditemukan.'],
                    'id' => null,
                    'values' => $this->normalizeValues($input),
                ];
            }
        }

        $values = $this->normalizeValues($input, $existing);
        $errors = [];

        $name = (string) $values['name'];
        if ($name === '') {
            $errors['name'] = 'Nama wajib diisi.';
        } elseif (mb_strlen($name) > 150) {
            $errors['name'] = 'Nama maksimal 150 karakter.';
        }

        $username = $this->auth->normalizeUsername((string) $values['username']);
        $values['username'] = $username;
        $usernameError = $this->auth->validateUsername($username);
        if ($usernameError !== null) {
            $errors['username'] = $usernameError;
        } elseif ($this->users->usernameExists($username, $id)) {
            $errors['username'] = 'Nama pengguna sudah digunakan.';
        }

        $role = (string) $values['role'];
        if (!array_key_exists($role, $this->roles())) {
            $errors['role'] = 'Peran tidak valid.';
        }

        $password = (string) $values['password'];
        $passwordConfirm = (string) $values['password_confirm'];
        $minLength = max(8, (int) config('admin.password_min_length', 12));

        if ($id === null && $password === '') {
            $errors['password'] = 'Kata sandi wajib diisi untuk akun baru.';
        } elseif ($password !== '') {
            if (mb_strlen($password) < $minLength) {
                $errors['password'] = 'Kata sandi minimal ' . $minLength . ' karakter.';
            } elseif (mb_strlen($password) > 200) {
                $errors['password'] = 'Kata sandi terlalu panjang.';
            }
            if (array_key_exists('password_confirm', $input) && $passwordConfirm !== $password) {
                $errors['password_confirm'] = 'Konfirmasi kata sandi tidak cocok.';
            }
        }

        $isActive = (bool) $values['is_active'];

        if ($existing !== null) {
            $wasSuperAdmin = (string) $existing['role'] === 'super_admin' && (int) $existing['is_active'] === 1;
            $willRemainSuperAdmin = $role === 'super_admin' && $isActive;

            if ($id === $actingAdminId && (!$isActive || $role !== 'super_admin')) {
                $errors['role'] = 'Anda tidak dapat menonaktifkan atau menurunkan peran akun Anda sendiri.';
            } elseif ($wasSuperAdmin && !$willRemainSuperAdmin && $this->users->countActiveSuperAdmins($id) < 1) {
                $errors['role'] = 'Minimal harus ada satu Super Admin aktif.';
            }
        }

        if ($errors !== []) {
            return ['ok' => false, 'errors' => $errors, 'id' => $id, 'values' => $values];
        }

        $passwordHash = $existing !== null ? (string) $existing['password_hash'] : '';
        if ($password !== '') {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        }

        $data = [
            'name' => $name,
            'username' => $username,
            'password_hash' => $passwordHash,
            'role' => $role,
            'is_active' => $isActive ? 1 : 0,
        ];

        try {
            if ($id === null) {
                $savedId = $this->users->create($data);
            } else {
                $savedId = $id;
                $this->users->update($id, $data);
            }
        } catch (\Throwable $exception) {
            Logger::error('Gagal menyimpan akun admin: ' . $exception->getMessage());

            return [
                'ok' => false,
                'errors' => ['_form' => 'Akun admin gagal disimpan. Silakan coba lagi.'],
                'id' => $id,
                'values' => $values,
            ];
        }

        return ['ok' => true, 'errors' => [], 'id' => $savedId, 'values' => $values];
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed>|null $existing
     * @return array<string, mixed>
     */
    public function normalizeValues(array $input, ?array $existing = null): array
    {
        $roles = $this->roles();
        $defaultRole = isset($roles['admin']) ? 'admin' : (string) array_key_first($roles);
        $role = (string) ($input['role'] ?? ($existing['role'] ?? $defaultRole));

        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'username' => trim((string) ($input['username'] ?? '')),
            'role' => $role,
            'is_active' => array_key_exists('is_active', $input)
                ? !empty($input['is_active'])
                : ($existing !== null ? (int) $existing['is_active'] === 1 : true),
            'password' => (string) ($input['password'] ?? ''),
            'password_confirm' => (string) ($input['password_confirm'] ?? ''),
        ];
    }
}
