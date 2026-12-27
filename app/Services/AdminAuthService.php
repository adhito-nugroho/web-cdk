<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;
use App\Repositories\AdminLoginAttemptRepository;
use App\Repositories\AdminUserRepository;

/**
 * Autentikasi panel admin: sesi aman, pembatasan percobaan login per
 * kombinasi username/IP, verifikasi password_hash, dan pemeriksaan peran.
 */
final class AdminAuthService
{
    /**
     * Hash bcrypt pengganti agar waktu verifikasi untuk username yang tidak
     * ada tetap mendekati username yang ada.
     */
    private const DUMMY_HASH = '$2y$10$SxbBA8GEJthPgKTQK3S6Nu8f56sDI/9k3uXqsvV9F5e5/vo.WnHYm';

    private AdminUserRepository $users;
    private AdminLoginAttemptRepository $attempts;

    public function __construct(
        ?AdminUserRepository $users = null,
        ?AdminLoginAttemptRepository $attempts = null
    ) {
        $this->users = $users ?? new AdminUserRepository();
        $this->attempts = $attempts ?? new AdminLoginAttemptRepository();
    }

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $directory = STORAGE_PATH . '/sessions';
        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }
        if (is_dir($directory) && is_writable($directory)) {
            session_save_path($directory);
        }

        $path = (string) parse_url((string) config('app.url', ''), PHP_URL_PATH);
        $cookiePath = ($path === '' || $path === '/') ? '/' : rtrim($path, '/');
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443'
            || str_starts_with(strtolower((string) config('app.url', '')), 'https://');

        $lifetimeSeconds = max(60, (int) config('admin.idle_timeout_minutes', 120) * 60);

        session_name((string) config('admin.session_name', 'cdk_admin_session'));
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => $cookiePath,
            'secure' => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.use_trans_sid', '0');
        ini_set('session.gc_maxlifetime', (string) $lifetimeSeconds);
        ini_set('session.gc_probability', '1');
        ini_set('session.gc_divisor', '100');

        session_start();
    }

    public static function clientIp(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $valid = filter_var($ip, FILTER_VALIDATE_IP);

        return $valid === false ? '0.0.0.0' : (string) $valid;
    }

    public function normalizeUsername(string $username): string
    {
        return mb_strtolower(trim($username), 'UTF-8');
    }

    public function validateUsername(string $normalized): ?string
    {
        if ($normalized === '') {
            return 'Nama pengguna wajib diisi.';
        }

        if (preg_match('/^[a-z0-9][a-z0-9._-]{2,49}$/', $normalized) !== 1) {
            return 'Nama pengguna 3–50 karakter dan hanya boleh berisi huruf kecil, angka, titik, garis bawah, atau tanda hubung.';
        }

        return null;
    }

    /** @return array<string, mixed>|null */
    public function user(): ?array
    {
        self::startSession();

        $id = $_SESSION['admin_id'] ?? null;
        if (!is_int($id) || $id < 1) {
            return null;
        }

        $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
        $timeout = max(1, (int) config('admin.idle_timeout_minutes', 120)) * 60;
        if ($lastActivity > 0 && time() - $lastActivity > $timeout) {
            $this->logout();
            return null;
        }

        $user = $this->users->findById($id);
        if ($user === null || (int) ($user['is_active'] ?? 0) !== 1) {
            $this->logout();
            return null;
        }

        $_SESSION['admin_role'] = (string) $user['role'];
        $_SESSION['admin_name'] = (string) $user['name'];
        $_SESSION['admin_username'] = (string) $user['username'];
        $_SESSION['last_activity'] = time();

        unset($user['password_hash']);

        return $user;
    }

    /**
     * Mengarahkan ke halaman login bila belum ada sesi admin yang sah.
     *
     * @return array<string, mixed>
     */
    public function requireLogin(): array
    {
        $user = $this->user();

        if ($user === null) {
            if (!headers_sent()) {
                header('Cache-Control: no-store, no-cache, must-revalidate');
                header('Location: ' . url('/admin/login'), true, 302);
            }
            exit;
        }

        return $user;
    }

    /**
     * Memeriksa kredensial dan menerapkan pembatasan percobaan login.
     *
     * @return array{ok: bool, error: string|null, retry_minutes: int|null}
     */
    public function attempt(string $usernameInput, string $password, string $ipAddress): array
    {
        $username = $this->normalizeUsername($usernameInput);
        $ip = $this->normalizeIp($ipAddress);

        if ($username === '' || $password === '') {
            return [
                'ok' => false,
                'error' => 'Nama pengguna dan kata sandi wajib diisi.',
                'retry_minutes' => null,
            ];
        }

        $retryMinutes = $this->lockoutRemainingMinutes($username, $ip);
        if ($retryMinutes > 0) {
            Logger::warning('Percobaan login admin ditolak karena masih terkunci.', [
                'username' => $username,
                'ip' => $ip,
                'retry_minutes' => $retryMinutes,
            ]);

            return [
                'ok' => false,
                'error' => $this->lockoutMessage($retryMinutes),
                'retry_minutes' => $retryMinutes,
            ];
        }

        $user = $this->users->findByUsername($username);
        $hash = $user !== null && is_string($user['password_hash'] ?? null)
            ? (string) $user['password_hash']
            : self::DUMMY_HASH;

        $verified = password_verify($password, $hash);
        $active = $user !== null && (int) ($user['is_active'] ?? 0) === 1;

        if (!$verified || !$active) {
            $this->attempts->record($username, $ip, false);
            Logger::warning('Login admin gagal.', [
                'username' => $username,
                'ip' => $ip,
            ]);

            return [
                'ok' => false,
                'error' => 'Nama pengguna atau kata sandi tidak cocok.',
                'retry_minutes' => null,
            ];
        }

        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $this->users->updatePasswordHash((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        $this->attempts->record($username, $ip, true);
        $this->login($user);
        $this->users->recordLogin((int) $user['id']);

        return ['ok' => true, 'error' => null, 'retry_minutes' => null];
    }

    /** @param array<string, mixed> $user */
    public function login(array $user): void
    {
        self::startSession();
        session_regenerate_id(true);

        $_SESSION['admin_id'] = (int) $user['id'];
        $_SESSION['admin_role'] = (string) $user['role'];
        $_SESSION['admin_name'] = (string) $user['name'];
        $_SESSION['admin_username'] = (string) $user['username'];
        $_SESSION['login_at'] = time();
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public function logout(): void
    {
        self::startSession();

        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            $params = session_get_cookie_params();
            if (!headers_sent()) {
                $options = [
                    'expires' => time() - 42000,
                    'path' => (string) ($params['path'] ?? '/'),
                    'secure' => (bool) ($params['secure'] ?? false),
                    'httponly' => true,
                    'samesite' => (string) ($params['samesite'] ?? 'Lax'),
                ];
                if ((string) ($params['domain'] ?? '') !== '') {
                    $options['domain'] = (string) $params['domain'];
                }
                setcookie(session_name(), '', $options);
            }
            session_destroy();
        }
    }

    public function failedAttemptsInWindow(string $usernameInput, string $ipAddress): int
    {
        $username = $this->normalizeUsername($usernameInput);
        $ip = $this->normalizeIp($ipAddress);
        $since = date('Y-m-d H:i:s', time() - $this->decaySeconds());

        return count($this->attempts->recentFailures($username, $ip, $since));
    }

    private function lockoutRemainingMinutes(string $username, string $ip): int
    {
        $since = date('Y-m-d H:i:s', time() - $this->decaySeconds());
        $failures = $this->attempts->recentFailures($username, $ip, $since);
        $maxAttempts = $this->maxAttempts();

        if (count($failures) < $maxAttempts) {
            return 0;
        }

        $oldest = strtotime($failures[0]);
        if ($oldest === false) {
            return 1;
        }

        $remaining = ($oldest + $this->decaySeconds()) - time();

        return $remaining > 0 ? (int) ceil($remaining / 60) : 0;
    }

    private function lockoutMessage(int $retryMinutes): string
    {
        return sprintf(
            'Terlalu banyak percobaan login yang gagal. Coba lagi dalam %d menit.',
            max(1, $retryMinutes)
        );
    }

    private function maxAttempts(): int
    {
        return max(1, (int) config('admin.login_max_attempts', 5));
    }

    private function decaySeconds(): int
    {
        return max(1, (int) config('admin.login_decay_minutes', 15)) * 60;
    }

    private function normalizeIp(string $ip): string
    {
        $ip = trim($ip);
        $valid = filter_var($ip, FILTER_VALIDATE_IP);

        return $valid === false ? '0.0.0.0' : (string) $valid;
    }
}
