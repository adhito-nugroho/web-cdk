<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\AdminAuthService;
use Throwable;

abstract class AdminController
{
    protected AdminAuthService $auth;

    /** @var array<string, mixed>|null */
    protected ?array $admin = null;

    protected bool $requireAuth = true;

    public function __construct()
    {
        $this->auth = new AdminAuthService();
        AdminAuthService::startSession();

        if ($this->requireAuth) {
            $this->admin = $this->auth->requireLogin();
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function renderAdmin(string $view, string $pageTitle, string $activeNav, array $data = []): void
    {
        $this->sendNoStoreHeaders();

        $data = array_merge([
            'pageTitle' => $pageTitle . ' — Panel Admin',
            'admin' => $this->admin,
            'activeNav' => $activeNav,
            'flashMessages' => flash_pull(),
            'csrfToken' => csrf_token(),
            'roleLabels' => (array) config('admin.roles', []),
        ], $data);

        echo View::render($view, $data, 'layouts/admin');
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function renderGuest(string $view, string $pageTitle, array $data = []): void
    {
        $this->sendNoStoreHeaders();

        $data = array_merge([
            'pageTitle' => $pageTitle . ' — Panel Admin',
            'admin' => null,
            'flashMessages' => flash_pull(),
            'csrfToken' => csrf_token(),
        ], $data);

        echo View::render($view, $data, 'layouts/admin-guest');
    }

    protected function verifyCsrf(): void
    {
        if (!csrf_valid($_POST['_csrf'] ?? null)) {
            $this->abort(
                403,
                'Permintaan ditolak',
                'Token keamanan (CSRF) tidak valid atau sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.'
            );
        }
    }

    protected function requireSuperAdmin(): void
    {
        if (($this->admin['role'] ?? '') !== 'super_admin') {
            $this->abort(403, 'Akses ditolak', 'Halaman ini hanya dapat diakses oleh Super Admin.');
        }
    }

    protected function redirectTo(string $path): never
    {
        if (!headers_sent()) {
            header('Location: ' . url($path), true, 302);
        }
        exit;
    }

    protected function notFound(string $message = 'Data yang diminta tidak ditemukan.'): never
    {
        $this->abort(404, 'Data tidak ditemukan', $message);
    }

    protected function abort(int $status, string $title, string $message): never
    {
        if (!headers_sent()) {
            http_response_code($status);
        }
        $this->sendNoStoreHeaders();

        $layout = $this->admin !== null ? 'layouts/admin' : 'layouts/admin-guest';
        $data = [
            'pageTitle' => $title . ' — Panel Admin',
            'status' => $status,
            'title' => $title,
            'message' => $message,
            'admin' => $this->admin,
            'activeNav' => '',
            'flashMessages' => [],
            'csrfToken' => csrf_token(),
            'roleLabels' => (array) config('admin.roles', []),
        ];

        try {
            echo View::render('admin/errors/status', $data, $layout);
        } catch (Throwable) {
            echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>' . e($title)
                . '</title></head><body><h1>' . e($title) . '</h1><p>' . e($message) . '</p></body></html>';
        }

        exit;
    }

    private function sendNoStoreHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('X-Frame-Options: SAMEORIGIN');
    }
}
