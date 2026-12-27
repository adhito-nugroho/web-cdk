<?php

declare(strict_types=1);

/**
 * Membuat akun admin awal dari variabel lingkungan. Tidak ada kredensial yang
 * ditulis di repositori. Bila ADMIN_USERNAME atau ADMIN_PASSWORD kosong, seeder
 * dilewati dengan panduan singkat.
 */
return static function (PDO $db): void {
    $rawUsername = env('ADMIN_USERNAME', '');
    $rawPassword = env('ADMIN_PASSWORD', '');

    $username = mb_strtolower(trim(is_string($rawUsername) ? $rawUsername : ''), 'UTF-8');
    $password = is_string($rawPassword) ? $rawPassword : '';

    if ($username === '' || $password === '') {
        echo "  dilewati  003_admin_user_seeder (atur ADMIN_USERNAME dan ADMIN_PASSWORD di .env lalu jalankan ulang)\n";
        return;
    }

    if (preg_match('/^[a-z0-9][a-z0-9._-]{2,49}$/', $username) !== 1) {
        throw new RuntimeException(
            'ADMIN_USERNAME tidak valid: gunakan 3-50 karakter huruf kecil, angka, titik, garis bawah, atau tanda hubung.'
        );
    }

    $minLength = max(8, (int) config('admin.password_min_length', 12));
    if (mb_strlen($password) < $minLength) {
        throw new RuntimeException('ADMIN_PASSWORD minimal ' . $minLength . ' karakter.');
    }
    if (mb_strlen($password) > 200) {
        throw new RuntimeException('ADMIN_PASSWORD terlalu panjang (maksimal 200 karakter).');
    }

    $rawName = env('ADMIN_NAME', 'Administrator');
    $name = trim(is_string($rawName) ? $rawName : '');
    if ($name === '') {
        $name = 'Administrator';
    }
    if (mb_strlen($name) > 150) {
        throw new RuntimeException('ADMIN_NAME maksimal 150 karakter.');
    }

    $roles = (array) config('admin.roles', []);
    $rawRole = env('ADMIN_ROLE', 'super_admin');
    $role = is_string($rawRole) && $rawRole !== '' ? trim($rawRole) : 'super_admin';
    if (!array_key_exists($role, $roles)) {
        throw new RuntimeException('ADMIN_ROLE tidak valid. Pilihan: ' . implode(', ', array_keys($roles)) . '.');
    }

    $existing = $db->prepare('SELECT id FROM admin_users WHERE username = :username LIMIT 1');
    $existing->execute(['username' => $username]);

    if ($existing->fetchColumn() !== false) {
        echo "  dilewati  003_admin_user_seeder (akun '{$username}' sudah ada; kata sandi tidak diubah)\n";
        return;
    }

    $insert = $db->prepare(
        <<<'SQL'
        INSERT INTO admin_users (name, username, password_hash, role, is_active)
        VALUES (:name, :username, :password_hash, :role, 1)
        SQL
    );
    $insert->execute([
        'name' => $name,
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
    ]);

    echo "  dibuat     003_admin_user_seeder (akun '{$username}' dengan peran {$role})\n";
};
