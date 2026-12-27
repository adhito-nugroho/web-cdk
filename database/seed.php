<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

try {
    $db = Database::connection();
} catch (Throwable $exception) {
    fwrite(STDERR, "Gagal terhubung ke database: {$exception->getMessage()}\n");
    fwrite(STDERR, "Jalankan migration terlebih dahulu: php database/migrate.php\n");
    exit(1);
}

$seeders = glob(BASE_PATH . '/database/seeders/*.php') ?: [];
sort($seeders);

foreach ($seeders as $file) {
    $name = basename($file, '.php');
    $seeder = require $file;

    if (!is_callable($seeder)) {
        fwrite(STDERR, "Seeder {$name} tidak dapat dijalankan.\n");
        exit(1);
    }

    try {
        $seeder($db);
        fwrite(STDOUT, "  di-seed     {$name}\n");
    } catch (Throwable $exception) {
        fwrite(STDERR, "Gagal menjalankan seeder {$name}: {$exception->getMessage()}\n");
        exit(1);
    }
}

fwrite(STDOUT, "Seed data dasar selesai. Tidak ada data contoh yang dibuat.\n");
