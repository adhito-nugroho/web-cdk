<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;
use App\Core\Router;
use App\Services\AdminAccountService;
use App\Services\AdminAuthService;
use App\Services\AdminCategoryService;
use App\Services\AdminDashboardService;
use App\Services\AdminDocumentService;
use App\Services\AdminNewsService;
use App\Services\AdminStatisticService;
use App\Services\DocumentFileService;
use App\Services\ImageFileService;
use App\Services\ProfileService;

$unitDb = Database::connection();
unit_cleanup($unitDb);
AdminAuthService::startSession();

register_shutdown_function(static function () use ($unitDb): void {
    try {
        unit_cleanup($unitDb);
    } catch (Throwable) {
        // Abaikan kegagalan pembersihan saat proses berakhir.
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
});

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

function unit_create_admin(PDO $db, string $username, string $password, string $role = 'admin', int $active = 1): int
{
    $stmt = $db->prepare(
        'INSERT INTO admin_users (name, username, password_hash, role, is_active)
         VALUES (:name, :username, :password_hash, :role, :is_active)'
    );
    $stmt->execute([
        'name' => 'Akun Uji Unit',
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
        'is_active' => $active,
    ]);

    return (int) $db->lastInsertId();
}

function unit_cleanup(PDO $db): void
{
    $db->exec("DELETE FROM documents WHERE number LIKE 'UJI-UNIT/%'");
    $db->exec("DELETE FROM statistics WHERE indicator LIKE 'UJI-UNIT-%' OR source_name LIKE 'UJI-UNIT-%'");
    $db->exec("DELETE FROM news WHERE slug LIKE 'uji-unit-%'");
    $db->exec("DELETE FROM news_categories WHERE slug LIKE 'uji-unit-%'");
    $db->exec("DELETE FROM admin_login_attempts WHERE username LIKE 'uji-unit-%'");
    $db->exec("DELETE FROM admin_users WHERE username LIKE 'uji-unit-%'");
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

test_case('helper slug membuat slug aman dan unik', function (): void {
    assert_same('berita-uji-coba', buat_slug('Berita Uji Coba!'));
    assert_same('item', buat_slug('   '));
    assert_same('abcde', buat_slug('abcde fghij', 5));
    assert_same('berita-3', slug_unik('Berita', static fn (string $candidate): bool => in_array($candidate, ['berita', 'berita-2'], true), 20));
    assert_same('abcdefgh-2', slug_unik('abcdefghij', static fn (string $candidate): bool => $candidate === 'abcdefghij', 10));
    assert_same('berita', slug_unik('Berita', static fn (string $candidate): bool => false, 20));
});

test_case('helper media, ID positif, dan format input tanggal', function (): void {
    assert_same(url('/media/images/abc.png'), media_url('uploads/images/abc.png'));
    assert_same(asset('assets/img/logo-jatim.png'), media_url('assets/img/logo-jatim.png'));
    assert_same(null, media_url(null));
    assert_same(null, media_url('   '));
    assert_same(null, media_url('uploads/../rahasia.txt'));
    assert_same(null, media_url('uploads/images/../../.env'));

    assert_same(12, id_positif('12'));
    assert_same(12, id_positif(12));
    foreach ([null, '', '0', '01', '-2', 'abc', ['1'], 0] as $invalid) {
        assert_same(null, id_positif($invalid));
    }

    assert_same('2026-02-16T10:30', format_input_datetime('2026-02-16 10:30:00'));
    assert_same('', format_input_datetime(null));
    assert_same('', format_input_datetime(''));
    assert_same('2026-02-16', format_input_date('2026-02-16 10:30:00'));
    assert_same('', format_input_date(null));
});

test_case('token CSRF valid dan field formulir konsisten', function (): void {
    $token = csrf_token();
    assert_true(preg_match('/^[a-f0-9]{64}$/', $token) === 1, 'Token CSRF harus 64 karakter heksadesimal.');
    assert_same($token, csrf_token());
    assert_true(csrf_valid($token));
    assert_true(!csrf_valid($token . 'x'));
    assert_true(!csrf_valid(''));
    assert_true(!csrf_valid(null));
    assert_true(!csrf_valid(['token' => $token]));
    assert_true(str_contains(csrf_field(), 'name="_csrf"'));
    assert_true(str_contains(csrf_field(), 'value="' . e($token) . '"'));
});

test_case('validasi dan normalisasi nama pengguna admin', function (): void {
    $auth = new AdminAuthService();

    assert_same('admin.uji_01', $auth->normalizeUsername('  Admin.Uji_01  '));
    assert_same(null, $auth->validateUsername('admin.uji_01'));
    assert_same(null, $auth->validateUsername('abc'));
    assert_same(null, $auth->validateUsername('1admin'));
    assert_true($auth->validateUsername('') !== null);
    assert_true($auth->validateUsername('ab') !== null);
    assert_true($auth->validateUsername('Admin') !== null);
    assert_true($auth->validateUsername('nama spasi') !== null);
    assert_true($auth->validateUsername(str_repeat('a', 51)) !== null);
});

test_case('layanan gambar mendeteksi MIME dan membatasi path tersimpan', function (): void {
    $token = bin2hex(random_bytes(4));
    $pngPath = STORAGE_PATH . '/logs/uji-unit-' . $token . '.png';
    $fakePath = STORAGE_PATH . '/logs/uji-unit-palsu-' . $token . '.png';
    $directory = STORAGE_PATH . '/logs/uji-unit-img-' . $token;

    $image = imagecreatetruecolor(2, 2);
    if ($image === false) {
        throw new RuntimeException('Gambar uji tidak dapat dibuat.');
    }
    ob_start();
    imagepng($image);
    $pngBytes = (string) ob_get_clean();
    imagedestroy($image);

    file_put_contents($pngPath, $pngBytes);
    file_put_contents($fakePath, 'bukan berkas gambar');

    try {
        $service = new ImageFileService(null, 1024 * 1024);
        $type = $service->detectType($pngPath);
        assert_true(is_array($type), 'PNG valid harus terdeteksi.');
        assert_same('image/png', $type['mime']);
        assert_same('png', $type['ext']);
        assert_same(null, $service->detectType($fakePath));
        assert_same(null, $service->detectType(STORAGE_PATH . '/logs/tidak-ada-' . $token . '.png'));

        if (!mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new RuntimeException('Direktori uji gambar tidak dapat dibuat.');
        }
        copy($pngPath, $directory . '/abc.png');

        $dirService = new ImageFileService($directory, 1024 * 1024);
        assert_same(realpath($directory . '/abc.png'), $dirService->resolveStored('uploads/images/abc.png'));
        assert_same(null, $dirService->resolveStored('uploads/images/../abc.png'));
        assert_same(null, $dirService->resolveStored('uploads/images/abc.png/../../x'));
        assert_same(null, $dirService->resolveStored('uploads/images/tidak-ada.png'));
        assert_same(null, $dirService->resolveStored('/etc/passwd'));
        assert_same(null, $dirService->resolveStored('assets/img/logo-jatim.png'));
        assert_true($dirService->deleteStored('uploads/images/abc.png'));
        assert_true(!is_file($directory . '/abc.png'));
    } finally {
        @unlink($pngPath);
        @unlink($fakePath);
        @unlink($directory . '/abc.png');
        @rmdir($directory);
    }
});

test_case('berkas PDF diperiksa dari isi berkas', function (): void {
    $token = bin2hex(random_bytes(4));
    $pdfPath = STORAGE_PATH . '/logs/uji-unit-' . $token . '.pdf';
    $fakePath = STORAGE_PATH . '/logs/uji-unit-palsu-' . $token . '.pdf';

    file_put_contents($pdfPath, "%PDF-1.4\n1 0 obj<</Type/Catalog>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF\n");
    file_put_contents($fakePath, 'ini hanya teks biasa yang diberi ekstensi pdf');

    try {
        $service = new DocumentFileService(sys_get_temp_dir());
        assert_true($service->isPdfFile($pdfPath), 'PDF valid harus dikenali.');
        assert_true(!$service->isPdfFile($fakePath), 'Teks biasa tidak boleh dikenali sebagai PDF.');
        assert_true(!$service->isPdfFile(STORAGE_PATH . '/logs/tidak-ada-' . $token . '.pdf'));
    } finally {
        @unlink($pdfPath);
        @unlink($fakePath);
    }
});

test_case('layanan kategori admin memvalidasi dan menjaga slug', function () use ($unitDb): void {
    $token = bin2hex(random_bytes(4));
    $service = new AdminCategoryService();

    try {
        $invalid = $service->save(null, [
            'name' => '',
            'color' => '#123456',
            'is_active' => '1',
            'sort_order' => 'abc',
        ]);
        assert_true(!$invalid['ok']);
        assert_true(isset($invalid['errors']['name'], $invalid['errors']['color'], $invalid['errors']['sort_order']));

        assert_true(array_key_exists('#166534', $service->colorOptions()));

        $name = 'Uji Unit Kategori ' . $token;
        $created = $service->save(null, [
            'name' => $name,
            'color' => '#166534',
            'is_active' => '1',
            'sort_order' => '5',
        ]);
        assert_true($created['ok'], 'Kategori valid harus tersimpan.');
        $id = (int) $created['id'];
        $row = $service->find($id);
        assert_true($row !== null);
        assert_true(str_starts_with((string) $row['slug'], 'uji-unit-kategori-'));
        $createdSlug = (string) $row['slug'];
        assert_same(1, (int) $row['is_active']);
        assert_same(5, (int) $row['sort_order']);

        $duplicate = $service->save(null, [
            'name' => $name,
            'color' => '#166534',
            'is_active' => '1',
            'sort_order' => '0',
        ]);
        assert_true(!$duplicate['ok']);
        assert_true(isset($duplicate['errors']['name']));

        $updated = $service->save($id, [
            'name' => 'Uji Unit Kategori Ubah ' . $token,
            'color' => '#b45309',
            'is_active' => '0',
            'sort_order' => '7',
        ]);
        assert_true($updated['ok'], 'Perubahan kategori harus tersimpan.');
        $row = $service->find($id);
        assert_true($row !== null);
        assert_same($createdSlug, (string) $row['slug'], 'Slug kategori tidak boleh berubah saat diubah.');
        assert_same('Uji Unit Kategori Ubah ' . $token, (string) $row['name']);
        assert_same('#b45309', (string) $row['color']);
        assert_same(0, (int) $row['is_active']);
        assert_same(7, (int) $row['sort_order']);

        $deleted = $service->delete($id, null);
        assert_true($deleted['ok']);
        assert_same(null, $service->find($id));
    } finally {
        $unitDb->exec("DELETE FROM news_categories WHERE slug LIKE 'uji-unit-%'");
    }
});

test_case('layanan berita admin memvalidasi publikasi, slug, dan alt gambar', function () use ($unitDb): void {
    $token = bin2hex(random_bytes(4));
    $categoryId = 0;
    $adminId = 0;
    $newsIds = [];

    try {
        $categoryStmt = $unitDb->prepare(
            'INSERT INTO news_categories (name, slug, color, is_active, sort_order)
             VALUES (:name, :slug, :color, 1, 0)'
        );
        $categoryStmt->execute([
            'name' => 'Uji Unit Kategori Berita ' . $token,
            'slug' => 'uji-unit-kategori-berita-' . $token,
            'color' => '#166534',
        ]);
        $categoryId = (int) $unitDb->lastInsertId();
        $adminId = unit_create_admin($unitDb, 'uji-unit-news-' . $token, 'RahasiaUnit123!', 'super_admin', 1);

        $service = new AdminNewsService();

        $tooLong = $service->save(null, [
            'title' => str_repeat('a', 81),
            'category_id' => (string) $categoryId,
            'status' => 'draft',
        ], [], $adminId);
        assert_true(!$tooLong['ok']);
        assert_true(isset($tooLong['errors']['title']));

        $title = 'Uji Unit Berita ' . $token;
        $draft = $service->save(null, [
            'title' => $title,
            'category_id' => (string) $categoryId,
            'status' => 'draft',
        ], [], $adminId);
        assert_true($draft['ok'], 'Draf berita minimal harus tersimpan.');
        $newsId = (int) $draft['id'];
        $newsIds[] = $newsId;

        $row = $service->find($newsId);
        assert_true($row !== null);
        assert_true(str_starts_with((string) $row['slug'], 'uji-unit-berita-'));
        $slug = (string) $row['slug'];
        assert_same('draft', (string) $row['status']);
        assert_same($adminId, (int) $row['created_by']);
        assert_same($adminId, (int) $row['updated_by']);

        $second = $service->save(null, [
            'title' => $title,
            'category_id' => (string) $categoryId,
            'status' => 'draft',
        ], [], $adminId);
        assert_true($second['ok'], 'Berita dengan judul sama tetap boleh disimpan.');
        $newsIds[] = (int) $second['id'];
        $secondRow = $service->find((int) $second['id']);
        assert_true($secondRow !== null);
        assert_same($slug . '-2', (string) $secondRow['slug'], 'Slug berita harus unik dengan akhiran angka.');

        $invalidPublish = $service->save($newsId, [
            'title' => $title,
            'category_id' => (string) $categoryId,
            'excerpt' => '',
            'content' => '',
            'status' => 'published',
            'published_at' => '',
        ], [], $adminId);
        assert_true(!$invalidPublish['ok']);
        assert_true(isset(
            $invalidPublish['errors']['excerpt'],
            $invalidPublish['errors']['content'],
            $invalidPublish['errors']['published_at']
        ));
        assert_same('draft', (string) ($service->find($newsId)['status'] ?? ''));

        $invalidExternal = $service->save($newsId, [
            'title' => $title,
            'category_id' => (string) $categoryId,
            'excerpt' => 'Ringkasan uji unit.',
            'content' => 'Isi berita uji unit.',
            'status' => 'published',
            'published_at' => '2026-02-16T10:00',
            'is_external' => '1',
            'source_name' => '',
            'source_url' => 'javascript:alert(1)',
        ], [], $adminId);
        assert_true(!$invalidExternal['ok']);
        assert_true(isset($invalidExternal['errors']['source_name'], $invalidExternal['errors']['source_url']));

        $fakeImage = 'uploads/images/' . str_repeat('a', 32) . '.png';
        $unitDb->prepare('UPDATE news SET image_path = :path WHERE id = :id')
            ->execute(['path' => $fakeImage, 'id' => $newsId]);

        $missingAlt = $service->save($newsId, [
            'title' => $title,
            'category_id' => (string) $categoryId,
            'excerpt' => 'Ringkasan uji unit.',
            'content' => "Isi <script>alert('x')</script>\n\nParagraf dua.",
            'status' => 'published',
            'published_at' => '2026-02-16T10:00',
            'is_external' => '1',
            'source_name' => 'Sumber Uji Unit',
            'source_url' => 'https://example.test/berita',
            'image_alt' => '',
            'image_decorative' => '',
        ], [], $adminId);
        assert_true(!$missingAlt['ok']);
        assert_true(isset($missingAlt['errors']['image_alt']));
        assert_same('draft', (string) ($service->find($newsId)['status'] ?? ''));

        $decorative = $service->save($newsId, [
            'title' => $title,
            'category_id' => (string) $categoryId,
            'excerpt' => 'Ringkasan uji unit.',
            'content' => "Isi <script>alert('x')</script>\n\nParagraf dua.",
            'status' => 'published',
            'published_at' => '2026-02-16T10:00',
            'is_external' => '1',
            'source_name' => 'Sumber Uji Unit',
            'source_url' => 'https://example.test/berita',
            'image_alt' => '',
            'image_decorative' => '1',
        ], [], $adminId);
        assert_true($decorative['ok'], 'Gambar dekoratif tidak mewajibkan alt.');
        $row = $service->find($newsId);
        assert_true($row !== null);
        assert_same('published', (string) $row['status']);
        assert_same($slug, (string) $row['slug'], 'Slug berita tidak boleh berubah saat diubah.');
        assert_same('2026-02-16 10:00:00', (string) $row['published_at']);
        assert_same('', (string) $row['image_alt'], 'Alt gambar dekoratif harus string kosong.');
        assert_same('Sumber Uji Unit', (string) $row['source_name']);
        assert_same(1, (int) $row['is_external']);
        assert_true(str_contains((string) $row['content'], '<script>'), 'Konten disimpan sebagai teks biasa.');
    } finally {
        $unitDb->exec("DELETE FROM news WHERE slug LIKE 'uji-unit-%'");
        $unitDb->exec("DELETE FROM news_categories WHERE slug LIKE 'uji-unit-%'");
        if ($adminId > 0) {
            $unitDb->prepare('DELETE FROM admin_users WHERE id = :id')->execute(['id' => $adminId]);
        }
    }
});

test_case('layanan dokumen admin mewajibkan metadata saat terbit', function () use ($unitDb): void {
    $token = bin2hex(random_bytes(4));
    $adminId = unit_create_admin($unitDb, 'uji-unit-doc-' . $token, 'RahasiaUnit123!', 'admin', 1);
    $number = 'UJI-UNIT/' . $token;

    try {
        $service = new AdminDocumentService();

        $invalid = $service->save(null, [
            'title' => 'Uji Unit Dokumen ' . $token,
            'type' => '',
            'number' => $number,
            'published_at' => '',
            'uploaded_at' => '',
            'description' => '',
            'status' => 'published',
        ], [], $adminId);
        assert_true(!$invalid['ok']);
        assert_true(isset(
            $invalid['errors']['type'],
            $invalid['errors']['published_at'],
            $invalid['errors']['uploaded_at'],
            $invalid['errors']['file']
        ));

        $draft = $service->save(null, [
            'title' => 'Uji Unit Dokumen ' . $token,
            'type' => 'Laporan',
            'number' => $number,
            'published_at' => '',
            'uploaded_at' => '',
            'description' => 'Deskripsi uji unit.',
            'status' => 'draft',
        ], [], $adminId);
        assert_true($draft['ok'], 'Draf dokumen minimal harus tersimpan.');
        $id = (int) $draft['id'];
        $row = $service->find($id);
        assert_true($row !== null);
        assert_same('draft', (string) $row['status']);
        assert_same(null, $row['file_path']);
        assert_same('Laporan', (string) $row['type']);
        assert_same($number, (string) $row['number']);
        assert_same($adminId, (int) $row['created_by']);

        $withoutFile = $service->save($id, [
            'title' => 'Uji Unit Dokumen ' . $token,
            'type' => 'Laporan',
            'number' => $number,
            'published_at' => '2026-02-16',
            'uploaded_at' => '2026-02-17T10:00',
            'description' => 'Deskripsi uji unit.',
            'status' => 'published',
        ], [], $adminId);
        assert_true(!$withoutFile['ok']);
        assert_true(isset($withoutFile['errors']['file']));
        assert_true(str_contains($withoutFile['errors']['file'], 'Berkas PDF wajib diunggah'));
        assert_same('draft', (string) ($service->find($id)['status'] ?? ''));
    } finally {
        $unitDb->prepare('DELETE FROM documents WHERE number = :number')->execute(['number' => $number]);
        $unitDb->prepare('DELETE FROM admin_users WHERE id = :id')->execute(['id' => $adminId]);
    }
});

test_case('layanan statistik admin menolak terbit tanpa periode dan sumber', function () use ($unitDb): void {
    $token = bin2hex(random_bytes(4));
    $indicator = 'UJI-UNIT-' . $token . ' Indikator';

    try {
        $service = new AdminStatisticService();

        $invalid = $service->save(null, [
            'indicator' => $indicator,
            'region' => '',
            'numeric_value' => '1.23456',
            'unit' => 'ha',
            'period_label' => '',
            'source_name' => '',
            'updated_date' => '',
            'status' => 'published',
        ]);
        assert_true(!$invalid['ok']);
        assert_true(isset(
            $invalid['errors']['region'],
            $invalid['errors']['period_label'],
            $invalid['errors']['source_name'],
            $invalid['errors']['updated_date'],
            $invalid['errors']['numeric_value']
        ));

        $draft = $service->save(null, [
            'indicator' => $indicator,
            'region' => '',
            'numeric_value' => '',
            'unit' => '',
            'period_label' => '',
            'source_name' => '',
            'updated_date' => '',
            'status' => 'draft',
            'display_on_home' => '0',
            'sort_order' => '0',
            'notes' => '',
        ]);
        assert_true($draft['ok'], 'Draf statistik minimal harus tersimpan.');
        $id = (int) $draft['id'];
        $row = $service->find($id);
        assert_true($row !== null);
        assert_same('draft', (string) $row['status']);
        assert_same(null, $row['numeric_value']);
        assert_same(null, $row['period_label']);
        assert_same(null, $row['source_name']);
        assert_same(null, $row['updated_date']);

        $missingMetadata = $service->save($id, [
            'indicator' => $indicator,
            'region' => 'Kabupaten Uji Unit',
            'numeric_value' => '',
            'unit' => '',
            'period_label' => '',
            'source_name' => '',
            'updated_date' => '2026-02-16',
            'status' => 'published',
        ]);
        assert_true(!$missingMetadata['ok']);
        assert_true(isset($missingMetadata['errors']['period_label'], $missingMetadata['errors']['source_name']));

        $missingUnit = $service->save($id, [
            'indicator' => $indicator,
            'region' => 'Kabupaten Uji Unit',
            'numeric_value' => '12,5',
            'unit' => '',
            'period_label' => 'Tahun 2026',
            'source_name' => 'UJI-UNIT-Sumber',
            'updated_date' => '2026-02-16',
            'status' => 'draft',
        ]);
        assert_true(!$missingUnit['ok']);
        assert_true(isset($missingUnit['errors']['unit']));

        $published = $service->save($id, [
            'indicator' => $indicator,
            'region' => 'Kabupaten Uji Unit',
            'numeric_value' => '12,5',
            'unit' => 'hektare',
            'period_label' => 'Tahun 2026',
            'source_name' => 'UJI-UNIT-Sumber',
            'updated_date' => '2026-02-16',
            'status' => 'published',
            'display_on_home' => '1',
            'sort_order' => '3',
            'notes' => 'Catatan uji unit.',
        ]);
        assert_true($published['ok'], 'Statistik lengkap harus dapat diterbitkan.');
        $row = $service->find($id);
        assert_true($row !== null);
        assert_same('published', (string) $row['status']);
        assert_same(12.5, (float) $row['numeric_value']);
        assert_same('12,5', format_angka($row['numeric_value']));
        assert_same('hektare', (string) $row['unit']);
        assert_same('Tahun 2026', (string) $row['period_label']);
        assert_same('UJI-UNIT-Sumber', (string) $row['source_name']);
        assert_same('2026-02-16', (string) $row['updated_date']);
        assert_same(1, (int) $row['display_on_home']);
        assert_same(3, (int) $row['sort_order']);
    } finally {
        $unitDb->exec("DELETE FROM statistics WHERE indicator LIKE 'UJI-UNIT-%' OR source_name LIKE 'UJI-UNIT-%'");
    }
});

test_case('layanan akun admin memvalidasi keamanan akun', function () use ($unitDb): void {
    $token = bin2hex(random_bytes(4));
    $superUsername = 'uji-unit-akun-super-' . $token;
    $adminUsername = 'uji-unit-akun-admin-' . $token;
    $superId = unit_create_admin($unitDb, $superUsername, 'RahasiaUnit123!', 'super_admin', 1);
    $adminId = 0;

    try {
        $service = new AdminAccountService();

        $invalid = $service->save(null, [
            'name' => '',
            'username' => 'ab',
            'role' => 'owner',
            'is_active' => '1',
            'password' => 'pendek',
            'password_confirm' => 'beda',
        ], $superId);
        assert_true(!$invalid['ok']);
        assert_true(isset(
            $invalid['errors']['name'],
            $invalid['errors']['username'],
            $invalid['errors']['role'],
            $invalid['errors']['password'],
            $invalid['errors']['password_confirm']
        ));

        $created = $service->save(null, [
            'name' => 'Admin Uji Unit',
            'username' => $adminUsername,
            'role' => 'admin',
            'is_active' => '1',
            'password' => 'RahasiaUnit123!',
            'password_confirm' => 'RahasiaUnit123!',
        ], $superId);
        assert_true($created['ok'], 'Akun admin valid harus tersimpan.');
        $adminId = (int) $created['id'];
        $row = $service->find($adminId);
        assert_true($row !== null);
        assert_true((string) $row['password_hash'] !== 'RahasiaUnit123!');
        assert_true(password_verify('RahasiaUnit123!', (string) $row['password_hash']));
        assert_same('admin', (string) $row['role']);
        assert_same(1, (int) $row['is_active']);

        $duplicate = $service->save(null, [
            'name' => 'Admin Ganda',
            'username' => $adminUsername,
            'role' => 'admin',
            'is_active' => '1',
            'password' => 'RahasiaUnit123!',
            'password_confirm' => 'RahasiaUnit123!',
        ], $superId);
        assert_true(!$duplicate['ok']);
        assert_true(isset($duplicate['errors']['username']));

        $selfDemote = $service->save($superId, [
            'name' => 'Akun Uji Unit',
            'username' => $superUsername,
            'role' => 'admin',
            'is_active' => '0',
            'password' => '',
            'password_confirm' => '',
        ], $superId);
        assert_true(!$selfDemote['ok']);
        assert_true(isset($selfDemote['errors']['role']));
        assert_true(str_contains($selfDemote['errors']['role'], 'sendiri'));
        $selfRow = $service->find($superId);
        assert_true($selfRow !== null);
        assert_same('super_admin', (string) $selfRow['role']);
        assert_same(1, (int) $selfRow['is_active']);

        $reset = $service->save($adminId, [
            'name' => 'Admin Uji Unit Diubah',
            'username' => $adminUsername,
            'role' => 'admin',
            'is_active' => '1',
            'password' => 'RahasiaBaru456!',
            'password_confirm' => 'RahasiaBaru456!',
        ], $superId);
        assert_true($reset['ok'], 'Reset kata sandi harus berhasil.');
        $row = $service->find($adminId);
        assert_true($row !== null);
        assert_true(password_verify('RahasiaBaru456!', (string) $row['password_hash']));
        assert_true(!password_verify('RahasiaUnit123!', (string) $row['password_hash']));
        assert_same('Admin Uji Unit Diubah', (string) $row['name']);

        $deactivated = $service->save($adminId, [
            'name' => 'Admin Uji Unit Diubah',
            'username' => $adminUsername,
            'role' => 'admin',
            'is_active' => '0',
            'password' => '',
            'password_confirm' => '',
        ], $superId);
        assert_true($deactivated['ok'], 'Akun lain harus dapat dinonaktifkan.');
        $row = $service->find($adminId);
        assert_true($row !== null);
        assert_same(0, (int) $row['is_active']);
    } finally {
        $unitDb->exec("DELETE FROM admin_login_attempts WHERE username LIKE 'uji-unit-akun-%'");
        $unitDb->exec("DELETE FROM admin_users WHERE username LIKE 'uji-unit-akun-%'");
    }
});

test_case('autentikasi admin membatasi percobaan dan memakai pesan generik', function () use ($unitDb): void {
    $token = bin2hex(random_bytes(4));
    $activeUsername = 'uji-unit-auth-aktif-' . $token;
    $inactiveUsername = 'uji-unit-auth-off-' . $token;
    $missingUsername = 'uji-unit-auth-nope-' . $token;
    $lockUsername = 'uji-unit-lock-' . $token;
    $ip = '203.0.113.201';
    $lockIp = '203.0.113.202';
    $otherIp = '203.0.113.203';

    unit_create_admin($unitDb, $activeUsername, 'RahasiaUnit123!', 'admin', 1);
    unit_create_admin($unitDb, $inactiveUsername, 'RahasiaUnit123!', 'admin', 0);

    try {
        $auth = new AdminAuthService();

        $empty = $auth->attempt('', '', $ip);
        assert_true(!$empty['ok']);
        assert_same('Nama pengguna dan kata sandi wajib diisi.', $empty['error']);
        assert_same(null, $empty['retry_minutes']);

        $wrong = $auth->attempt($activeUsername, 'SalahSekali123!', $ip);
        assert_true(!$wrong['ok']);
        assert_same('Nama pengguna atau kata sandi tidak cocok.', $wrong['error']);
        assert_same(null, $wrong['retry_minutes']);

        $missing = $auth->attempt($missingUsername, 'RahasiaUnit123!', $ip);
        assert_true(!$missing['ok']);
        assert_same($wrong['error'], $missing['error'], 'Pesan pengguna tidak ada harus generik.');

        $inactive = $auth->attempt($inactiveUsername, 'RahasiaUnit123!', $ip);
        assert_true(!$inactive['ok']);
        assert_same($wrong['error'], $inactive['error'], 'Pesan akun nonaktif harus generik.');
        assert_same(1, $auth->failedAttemptsInWindow($activeUsername, $ip));
        assert_same(1, $auth->failedAttemptsInWindow($inactiveUsername, $ip));

        $maxAttempts = max(1, (int) config('admin.login_max_attempts', 5));
        for ($i = 1; $i <= $maxAttempts; $i++) {
            $failure = $auth->attempt($lockUsername, 'SalahSekali123!', $lockIp);
            assert_true(!$failure['ok']);
            assert_same($wrong['error'], $failure['error']);
            assert_same(null, $failure['retry_minutes']);
        }

        $locked = $auth->attempt($lockUsername, 'SalahSekali123!', $lockIp);
        assert_true(!$locked['ok']);
        assert_true($locked['retry_minutes'] !== null && $locked['retry_minutes'] > 0);
        assert_true(str_contains((string) $locked['error'], 'Terlalu banyak percobaan login yang gagal. Coba lagi dalam'));
        assert_true($auth->failedAttemptsInWindow($lockUsername, $lockIp) >= $maxAttempts);

        $otherIpAttempt = $auth->attempt($lockUsername, 'SalahSekali123!', $otherIp);
        assert_true(!$otherIpAttempt['ok']);
        assert_same($wrong['error'], $otherIpAttempt['error'], 'Kunci berlaku per kombinasi username dan IP.');
        assert_same(null, $otherIpAttempt['retry_minutes']);
    } finally {
        $unitDb->exec("DELETE FROM admin_login_attempts WHERE username LIKE 'uji-unit-%'");
        $unitDb->exec("DELETE FROM admin_users WHERE username LIKE 'uji-unit-%'");
    }
});

test_case('dashboard admin menghitung ringkasan dari database', function () use ($unitDb): void {
    $summary = (new AdminDashboardService())->summary();

    $newsPublished = (int) $unitDb->query("SELECT COUNT(*) FROM news WHERE status = 'published'")->fetchColumn();
    $newsDraft = (int) $unitDb->query("SELECT COUNT(*) FROM news WHERE status = 'draft'")->fetchColumn();
    $documentsPublished = (int) $unitDb->query("SELECT COUNT(*) FROM documents WHERE status = 'published'")->fetchColumn();
    $documentsDraft = (int) $unitDb->query("SELECT COUNT(*) FROM documents WHERE status = 'draft'")->fetchColumn();
    $statisticsPublished = (int) $unitDb->query("SELECT COUNT(*) FROM statistics WHERE status = 'published'")->fetchColumn();
    $statisticsDraft = (int) $unitDb->query("SELECT COUNT(*) FROM statistics WHERE status = 'draft'")->fetchColumn();
    $unread = (int) $unitDb->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

    assert_same($newsPublished, $summary['news']['published']);
    assert_same($newsDraft, $summary['news']['draft']);
    assert_same($newsPublished + $newsDraft, $summary['news']['total']);
    assert_same($documentsPublished, $summary['documents']['published']);
    assert_same($documentsDraft, $summary['documents']['draft']);
    assert_same($documentsPublished + $documentsDraft, $summary['documents']['total']);
    assert_same($statisticsPublished, $summary['statistics']['published']);
    assert_same($statisticsDraft, $summary['statistics']['draft']);
    assert_same($statisticsPublished + $statisticsDraft, $summary['statistics']['total']);
    assert_same($unread, $summary['messages']['unread']);
});

test_case('seeder akun admin dilewati tanpa variabel lingkungan', function () use ($unitDb): void {
    $rawUsername = env('ADMIN_USERNAME', '');
    $rawPassword = env('ADMIN_PASSWORD', '');
    if (trim((string) $rawUsername) !== '' || trim((string) $rawPassword) !== '') {
        return;
    }

    $before = (int) $unitDb->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    $seeder = require dirname(__DIR__) . '/database/seeders/003_admin_user_seeder.php';
    assert_true(is_callable($seeder), 'Seeder akun admin harus mengembalikan closure.');

    ob_start();
    $seeder($unitDb);
    $output = (string) ob_get_clean();
    $after = (int) $unitDb->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();

    assert_true(str_contains($output, 'dilewati'), 'Seeder harus memberi pesan dilewati tanpa env.');
    assert_same($before, $after, 'Seeder tidak boleh menambah akun tanpa env.');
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
