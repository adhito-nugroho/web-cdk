<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Router;
use App\Services\DocumentFileService;
use App\Services\ProfileService;

$passed = 0;
$failed = 0;
$failures = [];

function test_case(string $name, callable $test): void
{
    global $passed, $failed, $failures;

    try {
        $test();
        $passed++;
        fwrite(STDOUT, "  OK       {$name}\n");
    } catch (Throwable $exception) {
        $failed++;
        $failures[] = "{$name}: {$exception->getMessage()}";
        fwrite(STDERR, "  GAGAL    {$name}\n           {$exception->getMessage()}\n");
    }
}

function assert_same(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        $detail = $message !== '' ? $message . ' ' : '';
        throw new RuntimeException(sprintf(
            '%sDiharapkan %s, diperoleh %s.',
            $detail,
            var_export($expected, true),
            var_export($actual, true)
        ));
    }
}

function assert_true(bool $condition, string $message = 'Kondisi tidak terpenuhi.'): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

test_case('escape HTML mengubah karakter berbahaya', function (): void {
    assert_same('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', e('<script>alert("x")</script>'));
});

test_case('label data kosong konsisten', function (): void {
    assert_same('Data belum tersedia', nilai_atau_belum(null));
    assert_same('Data belum tersedia', nilai_atau_belum('   '));
    assert_same('Bojonegoro', nilai_atau_belum('Bojonegoro'));
});

test_case('tanggal absolut Indonesia', function (): void {
    assert_same('Senin, 16 Februari 2026', format_tanggal('2026-02-16'));
    assert_same('Data belum tersedia', format_tanggal(null));
    assert_same('Tanpa tanggal', format_tanggal('', 'Tanpa tanggal'));
});

test_case('angka memakai format Indonesia', function (): void {
    assert_same('1.234,5', format_angka('1234.5'));
    assert_same('1.200', format_angka('1200.00'));
    assert_same('0', format_angka(0));
    assert_same('Data belum tersedia', format_angka(null));
});

test_case('ukuran berkas satu desimal MB', function (): void {
    assert_same('3,6 MB', format_ukuran_file(3774874));
    assert_same('Data belum tersedia', format_ukuran_file(null));
    assert_same('Data belum tersedia', format_ukuran_file(0));
});

test_case('ringkasan dipotong pada akhir kalimat', function (): void {
    $text = 'Kalimat pertama cukup panjang untuk diuji. Kalimat kedua juga ada di sini.';
    assert_same('Kalimat pertama cukup panjang untuk diuji.', ringkasan_teks($text, 50));
});

test_case('warna teks kategori tetap kontras', function (): void {
    assert_same('#1c1917', warna_teks_kontras('#ffffff'));
    assert_same('#ffffff', warna_teks_kontras('#000000'));
    assert_same('#ffffff', warna_teks_kontras('bukan-warna'));
});

test_case('router mendukung parameter slug', function (): void {
    $router = new Router('http://localhost/website');
    $captured = null;

    $router->get('/berita/{slug}', static function (array $params) use (&$captured): void {
        $captured = $params;
    });

    $router->dispatch('GET', '/website/berita/contoh-berita');

    assert_same(['slug' => 'contoh-berita'], $captured);
});

test_case('URL query mempertahankan filter', function (): void {
    assert_same(
        url('/publikasi') . '?q=hutan%20%26%20air&page=2',
        url_dengan_query('/publikasi', [
            'q' => 'hutan & air',
            'kategori' => '',
            'page' => 2,
            'kosong' => null,
        ])
    );
    assert_same(url('/publikasi'), url_dengan_query('/publikasi', ['q' => '', 'page' => null]));
});

test_case('nomor halaman selalu valid', function (): void {
    assert_same(2, halaman_valid('2'));
    assert_same(1, halaman_valid('abc'));
    assert_same(1, halaman_valid('-3'));
    assert_same(1, halaman_valid('0'));
    assert_same(1, halaman_valid(['2']));
    assert_same(50, halaman_valid('9999', 50));
});

test_case('pemecah paragraf dan baris teks', function (): void {
    assert_same(
        ['Paragraf satu.', 'Paragraf dua.', 'Paragraf tiga.'],
        paragraf_teks("Paragraf satu.\n\nParagraf dua.\r\n\r\n\r\nParagraf tiga.")
    );
    assert_same([], paragraf_teks(null));
    assert_same([], paragraf_teks("  \n\n  "));

    assert_same(['Butir satu', 'Butir dua', 'Butir tiga'], daftar_baris("Butir satu\n\n Butir dua \r\nButir tiga"));
    assert_same([], daftar_baris(''));
});

test_case('nama unduhan dokumen dibersihkan', function (): void {
    $service = new DocumentFileService(sys_get_temp_dir());

    assert_same('evilX.pdf', $service->safeDownloadName("../evil\r\nX.pdf", 5));
    assert_same('laporan tahunan.pdf', $service->safeDownloadName('laporan tahunan', 7));
    assert_same('dokumen-3.pdf', $service->safeDownloadName('..', 3));
    assert_same('dokumen-9.pdf', $service->safeDownloadName(null, 9));
    assert_same('laporan _.pdf', $service->asciiDownloadName('laporan ñ.pdf', 3));
    assert_same('dokumen-4.pdf', $service->asciiDownloadName('ñññ', 4));
});

test_case('path dokumen dibatasi di direktori penyimpanan', function (): void {
    $token = bin2hex(random_bytes(4));
    $base = STORAGE_PATH . '/logs/uji-doc-' . $token;
    $outside = STORAGE_PATH . '/logs/uji-luar-' . $token . '.txt';

    if (!mkdir($base, 0777, true) && !is_dir($base)) {
        throw new RuntimeException('Direktori uji tidak dapat dibuat.');
    }

    file_put_contents($base . '/berkas.pdf', '%PDF-1.4');
    file_put_contents($outside, 'rahasia');

    try {
        $service = new DocumentFileService($base);

        assert_true($service->resolve('berkas.pdf') !== null, 'Berkas di dalam direktori harus ditemukan.');
        assert_same(null, $service->resolve('tidak-ada.pdf'));
        assert_same(null, $service->resolve('../' . basename($outside)));
        assert_same(null, $service->resolve(str_replace('\\', '/', $outside)));
        assert_same(null, $service->resolve('C:/Windows/win.ini'));
        assert_same(null, $service->resolve("berkas.pdf\0.txt"));
        assert_same(null, $service->resolve(''));
    } finally {
        @unlink($base . '/berkas.pdf');
        @rmdir($base);
        @unlink($outside);
    }
});

test_case('profil hanya memuat unit resmi', function (): void {
    $profile = (new ProfileService())->getData();
    $names = [];

    $flatten = static function (array $units) use (&$flatten, &$names): void {
        foreach ($units as $unit) {
            $names[] = (string) ($unit['name'] ?? '');
            $flatten((array) ($unit['children'] ?? []));
        }
    };
    $flatten((array) ($profile['structure'] ?? []));

    sort($names);
    assert_same([
        'Jabatan Pelaksana',
        'Kelompok Jabatan Fungsional',
        'Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat',
        'Seksi Tata Kelola dan Usaha Kehutanan',
        'Subbagian Tata Usaha',
    ], $names);

    assert_true(str_contains((string) ($profile['position']['reference'] ?? ''), 'Pasal 3 ayat (2)'));
    assert_true(str_contains((string) ($profile['task']['reference'] ?? ''), 'Pasal 12 ayat (1)'));
    assert_true(str_contains((string) ($profile['functionsReference'] ?? ''), 'Pasal 12 ayat (2)'));
    assert_true(str_contains((string) ($profile['structureReference'] ?? ''), 'Pasal 11 dan Lampiran Bagan Struktur'));
    assert_same(null, $profile['headName']);
    assert_same(null, $profile['workingArea']);
});

test_case('data belum terverifikasi tidak diisi nilai contoh', function (): void {
    $db = App\Core\Database::connection();
    $keys = ['head_name', 'head_nip', 'head_rank', 'working_area', 'address', 'phone', 'email', 'service_hours'];
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $stmt = $db->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ({$placeholders})");
    $stmt->execute($keys);
    $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    foreach ($keys as $key) {
        assert_true(array_key_exists($key, $rows), "Pengaturan {$key} belum di-seed.");
        assert_true(
            $rows[$key] === null || trim((string) $rows[$key]) === '',
            "Pengaturan {$key} harus kosong sampai diverifikasi pengelola."
        );
    }
});

test_case('router tidak cocok pada jalur lain', function (): void {
    $router = new Router('http://localhost/website');
    $handled = false;

    $router->get('/berita/{slug}', static function () use (&$handled): void {
        $handled = true;
    });

    $router->setNotFoundHandler(static function () use (&$handled): void {
        $handled = '404';
    });

    $router->dispatch('GET', '/website/program');
    assert_same('404', $handled);
});

test_case('skema database dan seed dasar tersedia', function (): void {
    $db = App\Core\Database::connection();
    $tables = $db->query(
        "SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE()"
    )->fetchAll(PDO::FETCH_COLUMN);

    foreach (['settings', 'organization_units', 'news_categories', 'news', 'documents', 'statistics', 'programs', 'services'] as $table) {
        assert_true(in_array($table, $tables, true), "Tabel {$table} belum ada.");
    }

    $officialName = $db->query(
        "SELECT setting_value FROM settings WHERE setting_key = 'official_name' LIMIT 1"
    )->fetchColumn();

    assert_same(
        'Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro',
        $officialName
    );

    $unitCount = (int) $db->query('SELECT COUNT(*) FROM organization_units')->fetchColumn();
    assert_same(5, $unitCount);

    $unmarkedDummy = (int) $db->query(
        "SELECT COUNT(*) FROM news
         WHERE slug LIKE 'dummy-%'
           AND source_name <> 'Data contoh pengembangan'"
    )->fetchColumn();

    assert_same(0, $unmarkedDummy, 'Berita contoh wajib ditandai sebagai data contoh pengembangan.');
});

fwrite(STDOUT, "\n");
fwrite(STDOUT, "Hasil: {$passed} lulus, {$failed} gagal.\n");

if ($failed > 0) {
    fwrite(STDERR, "\nRincian kegagalan:\n");
    foreach ($failures as $failure) {
        fwrite(STDERR, " - {$failure}\n");
    }
    exit(1);
}

exit(0);
