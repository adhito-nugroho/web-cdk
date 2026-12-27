<?php

declare(strict_types=1);

/*
 * Pembuat dan pembersih akun admin sementara untuk pengujian browser.
 *
 *   php tests/admin_fixture.php create
 *   php tests/admin_fixture.php delete <username>
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

$action = (string) ($argv[1] ?? '');

try {
    $db = Database::connection();
} catch (Throwable $exception) {
    fwrite(STDERR, 'Gagal terhubung ke database: ' . $exception->getMessage() . "\n");
    exit(1);
}

if ($action === 'create') {
    $password = 'Rahasia-Browser-12345!';
    $username = 'uji-browser-' . bin2hex(random_bytes(4));

    // Bersihkan sisa akun uji browser dari proses sebelumnya yang mungkin gagal.
    $db->exec("DELETE FROM admin_login_attempts WHERE username LIKE 'uji-browser-%'");
    $db->exec("DELETE FROM admin_users WHERE username LIKE 'uji-browser-%'");

    $insert = $db->prepare(
        'INSERT INTO admin_users (name, username, password_hash, role, is_active)
         VALUES (:name, :username, :password_hash, :role, 1)'
    );
    $insert->execute([
        'name' => 'Super Admin Uji Browser',
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'super_admin',
    ]);

    echo json_encode([
        'id' => (int) $db->lastInsertId(),
        'username' => $username,
        'password' => $password,
    ], JSON_UNESCAPED_UNICODE);
    exit(0);
}

if ($action === 'delete') {
    $username = (string) ($argv[2] ?? '');
    if (preg_match('/^uji-browser-[a-f0-9]{8}$/', $username) !== 1) {
        fwrite(STDERR, "Nama pengguna fixture tidak valid.\n");
        exit(1);
    }

    $db->prepare('DELETE FROM admin_login_attempts WHERE username = :username')->execute(['username' => $username]);
    $db->prepare('DELETE FROM admin_users WHERE username = :username')->execute(['username' => $username]);
    echo "dihapus\n";
    exit(0);
}

fwrite(STDERR, "Aksi tidak dikenal. Gunakan 'create' atau 'delete <username>'.\n");
exit(1);
