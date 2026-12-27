<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

$config = (array) config('database');
$databaseName = (string) ($config['database'] ?? '');

if (preg_match('/^[A-Za-z0-9_]+$/', $databaseName) !== 1) {
    fwrite(STDERR, "Nama database tidak valid. Periksa DB_DATABASE pada .env.\n");
    exit(1);
}

try {
    $serverDsn = sprintf(
        'mysql:host=%s;port=%s;charset=%s',
        $config['host'] ?? '127.0.0.1',
        $config['port'] ?? '3306',
        $config['charset'] ?? 'utf8mb4'
    );

    $server = new PDO(
        $serverDsn,
        (string) ($config['username'] ?? ''),
        (string) ($config['password'] ?? ''),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $server->exec(sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
        $databaseName
    ));

    $db = Database::connection();
} catch (Throwable $exception) {
    fwrite(STDERR, "Gagal menyiapkan database: {$exception->getMessage()}\n");
    fwrite(STDERR, "Periksa konfigurasi DB_* pada berkas .env.\n");
    exit(1);
}

$db->exec(
    <<<'SQL'
    CREATE TABLE IF NOT EXISTS migrations (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        migration VARCHAR(255) NOT NULL,
        batch INT UNSIGNED NOT NULL DEFAULT 1,
        migrated_at DATETIME NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY uq_migrations_migration (migration)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL
);

$applied = $db->query('SELECT migration FROM migrations')->fetchAll(PDO::FETCH_COLUMN);
$applied = array_flip($applied);

$batch = (int) $db->query('SELECT COALESCE(MAX(batch), 0) FROM migrations')->fetchColumn() + 1;
$files = glob(BASE_PATH . '/database/migrations/*.php') ?: [];
sort($files);

$ran = 0;

foreach ($files as $file) {
    $name = basename($file);

    if (array_key_exists($name, $applied)) {
        continue;
    }

    $statements = require $file;

    if (!is_array($statements)) {
        fwrite(STDERR, "Migration {$name} tidak mengembalikan daftar pernyataan SQL.\n");
        exit(1);
    }

    try {
        foreach ($statements as $statement) {
            $db->exec((string) $statement);
        }

        $insert = $db->prepare(
            'INSERT INTO migrations (migration, batch, migrated_at) VALUES (:migration, :batch, NOW())'
        );
        $insert->execute(['migration' => $name, 'batch' => $batch]);

        fwrite(STDOUT, "  diterapkan  {$name}\n");
        $ran++;
    } catch (Throwable $exception) {
        fwrite(STDERR, "Gagal menerapkan {$name}: {$exception->getMessage()}\n");
        exit(1);
    }
}

if ($ran === 0) {
    fwrite(STDOUT, "Tidak ada migration baru.\n");
} else {
    fwrite(STDOUT, "Selesai: {$ran} migration diterapkan.\n");
}
