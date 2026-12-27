<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AdminAuthService;

final class AdminAuthController extends AdminController
{
    protected bool $requireAuth = false;

    public function loginForm(): void
    {
        if ($this->auth->user() !== null) {
            $this->redirectTo('/admin');
            return;
        }

        $this->renderGuest('admin/auth/login', 'Masuk', [
            'errors' => [],
            'values' => ['username' => ''],
            'loggedOut' => isset($_GET['keluar']),
            'retryMinutes' => null,
        ]);
    }

    public function login(): void
    {
        $this->verifyCsrf();

        $username = is_string($_POST['username'] ?? null) ? (string) $_POST['username'] : '';
        $password = is_string($_POST['password'] ?? null) ? (string) $_POST['password'] : '';

        $result = $this->auth->attempt($username, $password, AdminAuthService::clientIp());

        if (!$result['ok']) {
            $errors = ['_form' => (string) ($result['error'] ?? 'Nama pengguna atau kata sandi tidak cocok.')];

            $this->renderGuest('admin/auth/login', 'Masuk', [
                'errors' => $errors,
                'values' => ['username' => trim($username)],
                'loggedOut' => false,
                'retryMinutes' => $result['retry_minutes'],
            ]);
            return;
        }

        $admin = $this->auth->user();
        $name = (string) ($admin['name'] ?? $admin['username'] ?? 'Admin');
        flash_set('success', 'Selamat datang, ' . $name . '.');

        $this->redirectTo('/admin');
    }

    public function logout(): void
    {
        $this->admin = $this->auth->user();
        $this->verifyCsrf();
        $this->auth->logout();
        $this->redirectTo('/admin/login?keluar=1');
    }
}
