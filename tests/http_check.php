<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

$baseUrl = rtrim((string) ($argv[1] ?? config('app.url', 'http://localhost:8000/website')), '/');
$homeUrl = $baseUrl . '/';

/**
 * @return array{status: int, body: string, headers: array<int, string>}
 */
function http_get(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'ignore_errors' => true,
            'timeout' => 15,
            'header' => "User-Agent: CDK-Bojonegoro-Smoke-Test\r\n",
        ],
    ]);

    $body = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];
    $status = 0;

    if (isset($headers[0]) && preg_match('#HTTP/\S+\s+(\d{3})#', $headers[0], $match) === 1) {
        $status = (int) $match[1];
    }

    return [
        'status' => $status,
        'body' => $body === false ? '' : $body,
        'headers' => $headers,
    ];
}

/** @param array<int, string> $headers */
function header_value(array $headers, string $name): ?string
{
    foreach ($headers as $line) {
        $parts = explode(':', $line, 2);
        if (count($parts) === 2 && strcasecmp(trim($parts[0]), $name) === 0) {
            return trim($parts[1]);
        }
    }

    return null;
}

function assert_status(array $response, int $expected, string $context = ''): void
{
    if ($response['status'] !== $expected) {
        $prefix = $context !== '' ? $context . ': ' : '';
        throw new RuntimeException("{$prefix}status {$response['status']}, diharapkan {$expected}.");
    }
}

function assert_body_contains(string $needle, string $body, string $message = ''): void
{
    if (!str_contains($body, $needle)) {
        $prefix = $message !== '' ? $message . ': ' : '';
        throw new RuntimeException("{$prefix}teks '{$needle}' tidak ditemukan.");
    }
}

function assert_body_not_contains(string $needle, string $body, string $message = ''): void
{
    if (str_contains($body, $needle)) {
        $prefix = $message !== '' ? $message . ': ' : '';
        throw new RuntimeException("{$prefix}teks '{$needle}' seharusnya tidak muncul.");
    }
}

function assert_same(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        $prefix = $message !== '' ? $message . ': ' : '';
        throw new RuntimeException($prefix . 'nilai ' . var_export($actual, true) . ', diharapkan ' . var_export($expected, true) . '.');
    }
}

function assert_public_shell(string $body, string $context): void
{
    assert_body_contains('<html lang="id"', $body, $context);
    assert_body_contains('href="#konten-utama"', $body, $context);
    if (substr_count($body, '<h1') !== 1) {
        throw new RuntimeException("{$context}: jumlah heading h1 harus satu.");
    }
    if (preg_match('#href="[^"]*/admin(?:/|"|\?)#i', $body) === 1) {
        throw new RuntimeException("{$context}: halaman publik tidak boleh memuat tautan admin.");
    }
}

/**
 * Menghapus seluruh fixture pengujian HTTP berdasarkan awalan khusus uji.
 */
function cleanup_fixtures(PDO $db): void
{
    // Hapus berkas dokumen unggahan uji sebelum barisnya dihapus.
    $docFiles = $db->query("SELECT file_path FROM documents WHERE number LIKE 'UJI-HTTP/%'")
        ->fetchAll(PDO::FETCH_COLUMN);
    foreach ($docFiles as $path) {
        if (is_string($path) && preg_match('/^[a-f0-9]{32}\.pdf$/', $path) === 1) {
            $absolute = STORAGE_PATH . '/documents/' . $path;
            if (is_file($absolute)) {
                @unlink($absolute);
            }
        }
    }

    // Hapus berkas gambar unggahan uji sebelum baris berita dihapus.
    $imageFiles = $db->query("SELECT image_path FROM news WHERE slug LIKE 'uji-http-%'")
        ->fetchAll(PDO::FETCH_COLUMN);
    foreach ($imageFiles as $path) {
        if (is_string($path) && str_starts_with($path, 'uploads/images/')) {
            $base = basename($path);
            if (preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $base) === 1) {
                $absolute = STORAGE_PATH . '/uploads/images/' . $base;
                if (is_file($absolute)) {
                    @unlink($absolute);
                }
            }
        }
    }

    $db->exec("DELETE FROM documents WHERE number LIKE 'UJI-HTTP/%'");
    $db->exec("DELETE FROM statistics WHERE indicator LIKE 'UJI-HTTP-%' OR source_name LIKE 'UJI-HTTP-%'");
    $db->exec("DELETE FROM news WHERE slug LIKE 'uji-http-%'");
    $db->exec("DELETE FROM news_categories WHERE slug LIKE 'uji-http-%'");
    $db->exec("DELETE FROM admin_login_attempts WHERE username LIKE 'uji-http-%'");
    $db->exec("DELETE FROM admin_users WHERE username LIKE 'uji-http-%'");

    foreach (glob(STORAGE_PATH . '/documents/uji-http-*') ?: [] as $file) {
        if (is_file($file)) {
            @unlink($file);
        }
    }

    foreach (glob(STORAGE_PATH . '/logs/uji-http-*') ?: [] as $file) {
        if (is_file($file)) {
            @unlink($file);
        }
    }
}

/**
 * Permintaan HTTP berbasis cURL dengan cookie jar opsional (untuk sesi admin).
 *
 * @param array<string, mixed>|null $fields
 * @return array{status: int, body: string, headers: array<int, string>, raw_headers: string, location: ?string}
 */
function http_admin_request(
    string $method,
    string $url,
    ?array $fields = null,
    ?string $cookieFile = null,
    bool $multipart = false
): array {
    if (!function_exists('curl_init')) {
        throw new RuntimeException('Ekstensi cURL diperlukan untuk pengujian panel admin.');
    }

    $ch = curl_init($url);
    $headers = ['User-Agent: CDK-Bojonegoro-Smoke-Test', 'Expect:'];

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => $method,
    ];

    if ($cookieFile !== null) {
        $options[CURLOPT_COOKIEJAR] = $cookieFile;
        $options[CURLOPT_COOKIEFILE] = $cookieFile;
    }

    if ($fields !== null) {
        if ($multipart) {
            $options[CURLOPT_POSTFIELDS] = $fields;
        } else {
            $options[CURLOPT_POSTFIELDS] = http_build_query($fields, '', '&');
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }
    }

    $options[CURLOPT_HTTPHEADER] = $headers;
    curl_setopt_array($ch, $options);

    $raw = curl_exec($ch);
    if ($raw === false) {
        $error = curl_error($ch);
        curl_close($ch);
        throw new RuntimeException('Permintaan cURL gagal: ' . $error);
    }

    $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $rawHeaders = substr($raw, 0, $headerSize);
    $body = substr($raw, $headerSize);
    curl_close($ch);

    $lines = preg_split('/\r\n|\r|\n/', trim($rawHeaders)) ?: [];
    $location = null;
    foreach ($lines as $line) {
        if (preg_match('/^Location:\s*(.+)$/i', $line, $match) === 1) {
            $location = trim($match[1]);
        }
    }

    return [
        'status' => $status,
        'body' => $body,
        'headers' => $lines,
        'raw_headers' => $rawHeaders,
        'location' => $location,
    ];
}

function extract_csrf_token(string $html): string
{
    if (preg_match('/name="_csrf"\s+value="([^"]*)"/', $html, $match) !== 1) {
        throw new RuntimeException('Token CSRF tidak ditemukan pada halaman.');
    }

    return html_entity_decode($match[1], ENT_QUOTES, 'UTF-8');
}

function cookie_value_from_jar(string $jarFile, string $name): ?string
{
    if (!is_file($jarFile)) {
        return null;
    }

    foreach (file($jarFile) ?: [] as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (str_starts_with($line, '#HttpOnly_')) {
            $line = substr($line, strlen('#HttpOnly_'));
        } elseif (str_starts_with($line, '#')) {
            continue;
        }

        $parts = explode("\t", $line);
        if (count($parts) >= 7 && $parts[5] === $name) {
            return $parts[6];
        }
    }

    return null;
}

/**
 * @return array{page: array<string, mixed>, csrf: string, response: array<string, mixed>}
 */
function admin_login(string $baseUrl, string $jarFile, string $username, string $password): array
{
    $page = http_admin_request('GET', $baseUrl . '/admin/login', null, $jarFile);
    assert_status($page, 200, 'Form login');
    $csrf = extract_csrf_token($page['body']);
    $response = http_admin_request('POST', $baseUrl . '/admin/login', [
        '_csrf' => $csrf,
        'username' => $username,
        'password' => $password,
    ], $jarFile);

    return ['page' => $page, 'csrf' => $csrf, 'response' => $response];
}

function assert_no_php_errors(string $body, string $context): void
{
    if (preg_match('/(Fatal error|Warning:|Notice:|Deprecated:|Parse error|Uncaught)/', $body, $match) === 1) {
        throw new RuntimeException("{$context}: terdeteksi keluaran PHP '{$match[1]}'.");
    }
}

$db = Database::connection();
$token = bin2hex(random_bytes(4));
$passed = 0;
$failures = [];

$pdfBytes = <<<'PDF'
%PDF-1.4
1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj
2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj
3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 200 200]>>endobj
xref
0 4
0000000000 65535 f 
trailer<</Size 4/Root 1 0 R>>
startxref
0
%%EOF
PDF;
$pdfBytes .= "\n";

try {
    cleanup_fixtures($db);

    $categoryStmt = $db->prepare(
        'INSERT INTO news_categories (name, slug, color, is_active, sort_order)
         VALUES (:name, :slug, :color, 1, :sort_order)'
    );
    $categoryStmt->execute([
        'name' => 'Kategori Uji HTTP',
        'slug' => 'uji-http-kategori',
        'color' => '#166534',
        'sort_order' => 999,
    ]);
    $categoryId = (int) $db->lastInsertId();

    $newsStmt = $db->prepare(
        'INSERT INTO news
            (category_id, title, slug, excerpt, content, source_name, source_url, published_at, status)
         VALUES
            (:category_id, :title, :slug, :excerpt, :content, :source_name, NULL, :published_at, :status)'
    );

    $now = new DateTimeImmutable('now', new DateTimeZone((string) config('app.timezone', 'Asia/Jakarta')));
    $newsFixtures = [];

    for ($i = 1; $i <= 7; $i++) {
        $publishedAt = $now->modify("-{$i} days")->format('Y-m-d H:i:s');
        $title = "Berita ujicari Nomor {$i} tentang Hutan";
        $slug = "uji-http-berita-{$i}";

        $newsStmt->execute([
            'category_id' => $categoryId,
            'title' => $title,
            'slug' => $slug,
            'excerpt' => "Ringkasan ujicari nomor {$i} untuk pengujian pencarian.",
            'content' => "Paragraf pertama ujicari nomor {$i}.\n\nParagraf kedua berisi <script>alert(\"uji\")</script> & aman.",
            'source_name' => 'Sumber Uji HTTP',
            'published_at' => $publishedAt,
            'status' => 'published',
        ]);

        $newsFixtures[$i] = [
            'id' => (int) $db->lastInsertId(),
            'slug' => $slug,
            'title' => $title,
            'published_at' => $publishedAt,
        ];
    }

    $newsStmt->execute([
        'category_id' => $categoryId,
        'title' => 'Draf ujicari yang Tidak Boleh Tampil',
        'slug' => 'uji-http-draf',
        'excerpt' => 'Ringkasan draf ujicari.',
        'content' => 'Isi draf ujicari yang tidak boleh terbuka.',
        'source_name' => 'Sumber Uji HTTP',
        'published_at' => null,
        'status' => 'draft',
    ]);
    $draftNewsId = (int) $db->lastInsertId();

    $newsStmt->execute([
        'category_id' => $categoryId,
        'title' => 'Mendatang ujicari yang Belum Terbit',
        'slug' => 'uji-http-mendatang',
        'excerpt' => 'Ringkasan mendatang ujicari.',
        'content' => 'Isi mendatang ujicari yang belum boleh terbuka.',
        'source_name' => 'Sumber Uji HTTP',
        'published_at' => $now->modify('+2 days')->format('Y-m-d H:i:s'),
        'status' => 'published',
    ]);
    $futureNewsId = (int) $db->lastInsertId();

    $documentFiles = [
        'real' => 'uji-http-berkas-' . $token . '.pdf',
        'draft' => 'uji-http-draf-' . $token . '.pdf',
        'outside' => 'uji-http-luar-' . $token . '.txt',
    ];
    file_put_contents(STORAGE_PATH . '/documents/' . $documentFiles['real'], $pdfBytes);
    file_put_contents(STORAGE_PATH . '/documents/' . $documentFiles['draft'], $pdfBytes);
    file_put_contents(STORAGE_PATH . '/logs/' . $documentFiles['outside'], 'RAHASIA-LUAR-DIREKTORI-DOKUMEN');

    $docStmt = $db->prepare(
        'INSERT INTO documents
            (title, type, number, published_at, uploaded_at, file_path, original_name,
             mime_type, file_size, description, status)
         VALUES
            (:title, :type, :number, :published_at, :uploaded_at, :file_path, :original_name,
             :mime_type, :file_size, :description, :status)'
    );

    $docStmt->execute([
        'title' => 'Dokumen Uji HTTP Tanpa Berkas',
        'type' => 'Laporan',
        'number' => 'UJI-HTTP/001',
        'published_at' => '2026-02-16',
        'uploaded_at' => '2026-02-17 10:00:00',
        'file_path' => null,
        'original_name' => 'uji-tanpa-berkas.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 3774874,
        'description' => 'Deskripsi dokumen uji tanpa berkas.',
        'status' => 'published',
    ]);
    $docNoFileId = (int) $db->lastInsertId();

    $docStmt->execute([
        'title' => 'Dokumen Uji HTTP dengan Berkas',
        'type' => 'Panduan',
        'number' => 'UJI-HTTP/002',
        'published_at' => '2026-02-18',
        'uploaded_at' => '2026-02-19 08:30:00',
        'file_path' => $documentFiles['real'],
        'original_name' => 'laporan uji http.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => strlen($pdfBytes),
        'description' => 'Deskripsi dokumen uji dengan berkas.',
        'status' => 'published',
    ]);
    $docFileId = (int) $db->lastInsertId();

    $docStmt->execute([
        'title' => 'Dokumen Uji HTTP Draf',
        'type' => 'Keputusan',
        'number' => 'UJI-HTTP/003',
        'published_at' => '2026-02-20',
        'uploaded_at' => '2026-02-20 09:00:00',
        'file_path' => $documentFiles['draft'],
        'original_name' => 'uji-http-draf.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => strlen($pdfBytes),
        'description' => 'Deskripsi dokumen draf.',
        'status' => 'draft',
    ]);
    $docDraftId = (int) $db->lastInsertId();

    $docStmt->execute([
        'title' => 'Dokumen Uji HTTP Jalur Luar',
        'type' => 'Laporan',
        'number' => 'UJI-HTTP/004',
        'published_at' => '2026-02-21',
        'uploaded_at' => '2026-02-21 09:00:00',
        'file_path' => '../logs/' . $documentFiles['outside'],
        'original_name' => 'uji-http-luar.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 100,
        'description' => 'Deskripsi dokumen uji jalur luar.',
        'status' => 'published',
    ]);
    $docTraversalId = (int) $db->lastInsertId();

    $docStmt->execute([
        'title' => 'Dokumen Uji HTTP Berkas Hilang',
        'type' => 'Laporan',
        'number' => 'UJI-HTTP/005',
        'published_at' => '2026-02-22',
        'uploaded_at' => '2026-02-22 09:00:00',
        'file_path' => 'uji-http-hilang-' . $token . '.pdf',
        'original_name' => 'uji-http-hilang.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 100,
        'description' => 'Deskripsi dokumen uji berkas hilang.',
        'status' => 'published',
    ]);
    $docMissingId = (int) $db->lastInsertId();

    // Fixture akun admin sementara untuk pengujian panel admin lewat HTTP.
    $adminPassword = 'Rahasia-HTTP-12345!';
    $superUsername = 'uji-http-super-' . $token;
    $editorUsername = 'uji-http-admin-' . $token;
    $inactiveUsername = 'uji-http-off-' . $token;
    $adminInsert = $db->prepare(
        'INSERT INTO admin_users (name, username, password_hash, role, is_active)
         VALUES (:name, :username, :password_hash, :role, :is_active)'
    );

    $adminIds = [];
    foreach ([
        'super' => [$superUsername, 'Super Admin Uji HTTP', 'super_admin', 1],
        'editor' => [$editorUsername, 'Admin Uji HTTP', 'admin', 1],
        'inactive' => [$inactiveUsername, 'Admin Nonaktif Uji HTTP', 'admin', 0],
    ] as $key => [$username, $name, $role, $active]) {
        $adminInsert->execute([
            'name' => $name,
            'username' => $username,
            'password_hash' => password_hash($adminPassword, PASSWORD_DEFAULT),
            'role' => $role,
            'is_active' => $active,
        ]);
        $adminIds[$key] = (int) $db->lastInsertId();
    }

    $admin = [
        'superJar' => STORAGE_PATH . '/logs/uji-http-jar-super-' . $token . '.txt',
        'editorJar' => STORAGE_PATH . '/logs/uji-http-jar-editor-' . $token . '.txt',
        'guestJar' => STORAGE_PATH . '/logs/uji-http-jar-guest-' . $token . '.txt',
        'anonJar' => STORAGE_PATH . '/logs/uji-http-jar-anon-' . $token . '.txt',
        'loginJar' => STORAGE_PATH . '/logs/uji-http-jar-login-' . $token . '.txt',
        'token' => '',
    ];

    $checks = [];

    $checks['beranda HTTP 200'] = static function () use ($homeUrl, &$homeBody): void {
        $response = http_get($homeUrl);
        $homeBody = $response['body'];
        assert_status($response, 200, 'Beranda');
    };

    $checks['nama resmi tampil'] = static function () use (&$homeBody): void {
        assert_body_contains('Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro', $homeBody, 'Beranda');
    };

    $checks['label data kosong tampil'] = static function () use (&$homeBody): void {
        assert_body_contains('Data belum tersedia', $homeBody, 'Beranda');
    };

    $checks['beranda menautkan halaman profil dan publikasi'] = static function () use (&$homeBody): void {
        assert_body_contains('href="' . e(url('/profil')) . '"', $homeBody, 'Beranda');
        assert_body_contains('href="' . e(url('/publikasi')) . '"', $homeBody, 'Beranda');
        assert_body_contains('href="' . e(url('/publikasi/dokumen')) . '"', $homeBody, 'Beranda');
        assert_body_contains(e(url('/publikasi/berita/')), $homeBody, 'Beranda');
    };

    $checks['halaman tidak ditemukan HTTP 404'] = static function () use ($baseUrl): void {
        $response = http_get($baseUrl . '/halaman-tidak-ada');
        assert_status($response, 404, 'Halaman tidak ada');
        assert_body_contains('Halaman tidak ditemukan', $response['body']);
    };

    $checks['berkas .env tidak dapat diakses'] = static function () use ($baseUrl): void {
        $response = http_get($baseUrl . '/.env');
        if (!in_array($response['status'], [403, 404], true)) {
            throw new RuntimeException("Status {$response['status']}.");
        }
    };

    $checks['folder aplikasi tidak dapat diakses'] = static function () use ($baseUrl): void {
        $response = http_get($baseUrl . '/app/bootstrap.php');
        if (!in_array($response['status'], [403, 404], true)) {
            throw new RuntimeException("Status {$response['status']}.");
        }
    };

    $checks['profil HTTP 200 dan rujukan resmi lengkap'] = static function () use ($baseUrl): void {
        $response = http_get($baseUrl . '/profil');
        $body = $response['body'];
        assert_status($response, 200, 'Profil');

        foreach ([
            'Profil Kelembagaan',
            'Sejarah singkat',
            'Pasal 2 huruf c angka 2',
            'Pasal 3 ayat (2)',
            'Pasal 12 ayat (1)',
            'Pasal 12 ayat (2)',
            'Pasal 13 ayat (2)',
            'Pasal 13 ayat (3)',
            'Pasal 16 ayat (1)',
            'Pasal 11 dan Lampiran Bagan Struktur',
            'Subbagian Tata Usaha',
            'Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat',
            'Seksi Tata Kelola dan Usaha Kehutanan',
            'Kelompok Jabatan Fungsional',
            'Jabatan Pelaksana',
            'Data belum tersedia',
        ] as $needle) {
            assert_body_contains($needle, $body, 'Profil');
        }

        foreach (['Nama', 'NIP', 'Pangkat/Golongan'] as $label) {
            $pattern = '#<dt[^>]*>' . preg_quote($label, '#') . '</dt>\s*<dd[^>]*>\s*Data belum tersedia\s*</dd>#';
            if (preg_match($pattern, $body) !== 1) {
                throw new RuntimeException("Profil: label {$label} harus menampilkan Data belum tersedia.");
            }
        }

        if (preg_match('#Wilayah kerja</h2>.*?Data belum tersedia#s', $body) !== 1) {
            throw new RuntimeException('Profil: wilayah kerja harus menampilkan Data belum tersedia.');
        }
    };

    $checks['aksesibilitas dasar halaman publik'] = static function () use ($baseUrl, &$newsFixtures): void {
        $paths = ['/profil', '/publikasi', '/publikasi/dokumen', '/publikasi/berita/' . $newsFixtures[1]['slug']];

        foreach ($paths as $path) {
            $response = http_get($baseUrl . $path);
            assert_status($response, 200, $path);
            assert_public_shell($response['body'], $path);
        }
    };

    $checks['form pencarian dan filter berlabel'] = static function () use ($baseUrl): void {
        $response = http_get($baseUrl . '/publikasi');
        $body = $response['body'];
        assert_status($response, 200, 'Publikasi');

        foreach ([
            'for="berita-q"',
            'id="berita-q"',
            'name="q"',
            'type="search"',
            'for="berita-kategori"',
            'id="berita-kategori"',
            'name="kategori"',
            'role="search"',
        ] as $needle) {
            assert_body_contains($needle, $body, 'Form publikasi');
        }
    };

    $checks['pencarian judul dan ringkasan'] = static function () use ($baseUrl, &$newsFixtures): void {
        $response = http_get($baseUrl . '/publikasi?q=ujicari');
        $body = $response['body'];
        assert_status($response, 200, 'Pencarian');
        assert_body_contains('dari 7 berita', $body, 'Pencarian');
        assert_body_contains($newsFixtures[1]['title'], $body, 'Pencarian');
        assert_body_not_contains('Draf ujicari yang Tidak Boleh Tampil', $body, 'Pencarian');
        assert_body_not_contains('Mendatang ujicari yang Belum Terbit', $body, 'Pencarian');

        $empty = http_get($baseUrl . '/publikasi?q=katatidakada123');
        assert_status($empty, 200, 'Pencarian kosong');
        assert_body_contains('Tidak ada berita yang sesuai', $empty['body'], 'Pencarian kosong');
    };

    $checks['filter kategori membatasi hasil'] = static function () use ($baseUrl, &$newsFixtures): void {
        $response = http_get($baseUrl . '/publikasi?kategori=uji-http-kategori');
        $body = $response['body'];
        assert_status($response, 200, 'Filter kategori');
        assert_body_contains('dari 7 berita', $body, 'Filter kategori');
        assert_body_contains('Kategori Uji HTTP', $body, 'Filter kategori');
        assert_body_contains($newsFixtures[1]['title'], $body, 'Filter kategori');
        assert_body_not_contains('Penanaman Pohon Bersama di Kawasan Hutan Bojonegoro', $body, 'Filter kategori');

        $invalid = http_get($baseUrl . '/publikasi?kategori=kategori-tidak-ada');
        assert_status($invalid, 200, 'Kategori tidak ada');
        assert_body_contains('Kategori tidak ditemukan', $invalid['body'], 'Kategori tidak ada');
    };

    $checks['pagination mempertahankan pencarian dan kategori'] = static function () use ($baseUrl, &$newsFixtures): void {
        $first = http_get($baseUrl . '/publikasi?q=ujicari&kategori=uji-http-kategori');
        $firstBody = $first['body'];
        assert_status($first, 200, 'Halaman 1 gabungan');
        assert_body_contains('Menampilkan 1&ndash;6 dari 7 berita', $firstBody, 'Halaman 1 gabungan');
        assert_body_contains($newsFixtures[1]['title'], $firstBody, 'Halaman 1 gabungan');
        assert_body_not_contains($newsFixtures[7]['title'], $firstBody, 'Halaman 1 gabungan');

        $nextUrl = url_dengan_query('/publikasi', [
            'q' => 'ujicari',
            'kategori' => 'uji-http-kategori',
            'page' => 2,
        ]);
        assert_body_contains('href="' . e($nextUrl) . '"', $firstBody, 'Tautan halaman berikutnya');

        $second = http_get($baseUrl . '/publikasi?q=ujicari&kategori=uji-http-kategori&page=2');
        $secondBody = $second['body'];
        assert_status($second, 200, 'Halaman 2 gabungan');
        assert_body_contains('Menampilkan 7&ndash;7 dari 7 berita', $secondBody, 'Halaman 2 gabungan');
        assert_body_contains($newsFixtures[7]['title'], $secondBody, 'Halaman 2 gabungan');
        assert_body_not_contains($newsFixtures[1]['title'], $secondBody, 'Halaman 2 gabungan');

        $previousUrl = url_dengan_query('/publikasi', [
            'q' => 'ujicari',
            'kategori' => 'uji-http-kategori',
        ]);
        assert_body_contains('href="' . e($previousUrl) . '"', $secondBody, 'Tautan halaman sebelumnya');

        $generic = http_get($baseUrl . '/publikasi?page=2');
        assert_status($generic, 200, 'Halaman 2');
        assert_body_contains('Halaman 2 dari', $generic['body'], 'Halaman 2');
        assert_body_contains('rel="prev"', $generic['body'], 'Halaman 2');

        foreach (['/publikasi?page=abc', '/publikasi?page=99999', '/publikasi?q[]=x'] as $path) {
            $safe = http_get($baseUrl . $path);
            assert_status($safe, 200, $path);
        }
    };

    $checks['detail berita terbit menampilkan tanggal, kategori, dan sumber'] = static function () use ($baseUrl, &$newsFixtures): void {
        $response = http_get($baseUrl . '/publikasi/berita/' . $newsFixtures[1]['slug']);
        $body = $response['body'];
        assert_status($response, 200, 'Detail berita');
        assert_body_contains($newsFixtures[1]['title'], $body, 'Detail berita');
        assert_body_contains('Kategori Uji HTTP', $body, 'Detail berita');
        assert_body_contains('Sumber Uji HTTP', $body, 'Detail berita');
        assert_body_contains(format_tanggal($newsFixtures[1]['published_at']), $body, 'Detail berita');
        assert_body_contains('&lt;script&gt;', $body, 'Detail berita');
        assert_body_not_contains('<script>alert("uji")</script>', $body, 'Detail berita');
    };

    $checks['berita draf dan slug tidak ada mengembalikan 404'] = static function () use ($baseUrl): void {
        $draft = http_get($baseUrl . '/publikasi/berita/uji-http-draf');
        assert_status($draft, 404, 'Berita draf');
        assert_body_contains('tidak ditemukan atau belum diterbitkan', $draft['body'], 'Berita draf');
        assert_body_not_contains('Isi draf ujicari', $draft['body'], 'Berita draf');

        $future = http_get($baseUrl . '/publikasi/berita/uji-http-mendatang');
        assert_status($future, 404, 'Berita mendatang');

        $missing = http_get($baseUrl . '/publikasi/berita/slug-acak-tidak-ada');
        assert_status($missing, 404, 'Slug tidak ada');
    };

    $checks['daftar dokumen menampilkan metadata terpisah'] = static function () use ($baseUrl, $docFileId): void {
        $response = http_get($baseUrl . '/publikasi/dokumen');
        $body = $response['body'];
        assert_status($response, 200, 'Dokumen');

        foreach ([
            'Dokumen Uji HTTP Tanpa Berkas',
            'Nomor UJI-HTTP/001',
            'Senin, 16 Februari 2026',
            'Selasa, 17 Februari 2026',
            '3,6 MB',
            'Berkas belum tersedia',
            'Dokumen Uji HTTP dengan Berkas',
            'role="region"',
            '<caption',
            'scope="col"',
            url('/publikasi/dokumen/' . $docFileId . '/unduh'),
            'aria-label="Unduh PDF: Dokumen Uji HTTP dengan Berkas"',
        ] as $needle) {
            assert_body_contains($needle, $body, 'Dokumen');
        }

        assert_body_not_contains('Dokumen Uji HTTP Draf', $body, 'Dokumen');
    };

    $checks['unduh dokumen tanpa berkas memberi pesan aman'] = static function () use ($baseUrl, $docNoFileId, $docMissingId): void {
        foreach ([$docNoFileId, $docMissingId] as $id) {
            $response = http_get($baseUrl . '/publikasi/dokumen/' . $id . '/unduh');
            assert_status($response, 404, "Unduh tanpa berkas #{$id}");
            assert_body_contains('Berkas dokumen belum tersedia untuk diunduh', $response['body'], "Unduh tanpa berkas #{$id}");
            assert_body_not_contains('storage', $response['body'], "Unduh tanpa berkas #{$id}");
            assert_body_not_contains(STORAGE_PATH, $response['body'], "Unduh tanpa berkas #{$id}");

            $contentType = strtolower((string) header_value($response['headers'], 'Content-Type'));
            if ($contentType === 'application/pdf') {
                throw new RuntimeException("Unduh tanpa berkas #{$id}: tidak boleh mengirim PDF.");
            }
        }
    };

    $checks['unduh dokumen draf ditolak'] = static function () use ($baseUrl, $docDraftId): void {
        $response = http_get($baseUrl . '/publikasi/dokumen/' . $docDraftId . '/unduh');
        assert_status($response, 404, 'Unduh draf');
        assert_body_not_contains('%PDF-', $response['body'], 'Unduh draf');
        assert_body_not_contains('application/pdf', (string) header_value($response['headers'], 'Content-Type'), 'Unduh draf');
    };

    $checks['unduh dokumen menolak jalur di luar penyimpanan'] = static function () use ($baseUrl, $docTraversalId): void {
        $response = http_get($baseUrl . '/publikasi/dokumen/' . $docTraversalId . '/unduh');
        assert_status($response, 404, 'Unduh jalur luar');
        assert_body_not_contains('RAHASIA-LUAR-DIREKTORI-DOKUMEN', $response['body'], 'Unduh jalur luar');
        assert_body_not_contains('storage', $response['body'], 'Unduh jalur luar');
    };

    $checks['unduh dokumen terbit mengirim PDF dengan header aman'] = static function () use ($baseUrl, $docFileId, $pdfBytes): void {
        $response = http_get($baseUrl . '/publikasi/dokumen/' . $docFileId . '/unduh');
        assert_status($response, 200, 'Unduh PDF');

        $contentType = strtolower((string) header_value($response['headers'], 'Content-Type'));
        if ($contentType !== 'application/pdf') {
            throw new RuntimeException("Content-Type tidak sesuai: '{$contentType}'.");
        }

        $disposition = (string) header_value($response['headers'], 'Content-Disposition');
        if (!str_starts_with($disposition, 'attachment;')) {
            throw new RuntimeException("Content-Disposition harus attachment: '{$disposition}'.");
        }
        assert_body_contains('filename="laporan uji http.pdf"', $disposition, 'Content-Disposition');
        assert_body_contains("filename*=UTF-8''laporan%20uji%20http.pdf", $disposition, 'Content-Disposition');

        $nosniff = strtolower((string) header_value($response['headers'], 'X-Content-Type-Options'));
        if ($nosniff !== 'nosniff') {
            throw new RuntimeException('Header X-Content-Type-Options harus nosniff.');
        }

        $length = header_value($response['headers'], 'Content-Length');
        if ($length !== (string) strlen($pdfBytes)) {
            throw new RuntimeException("Content-Length tidak sesuai: '{$length}'.");
        }

        if ($response['body'] !== $pdfBytes) {
            throw new RuntimeException('Isi berkas unduhan tidak sama dengan berkas PDF.');
        }
        assert_body_not_contains(STORAGE_PATH, $response['body'], 'Unduh PDF');
    };

    $checks['id dokumen tidak valid mengembalikan 404'] = static function () use ($baseUrl): void {
        foreach (['999999', 'abc', '0'] as $id) {
            $response = http_get($baseUrl . '/publikasi/dokumen/' . $id . '/unduh');
            assert_status($response, 404, "Unduh id {$id}");
            assert_body_contains('tidak ditemukan atau belum diterbitkan', $response['body'], "Unduh id {$id}");
        }
    };

    $checks['panel admin menolak akses tanpa sesi'] = static function () use ($baseUrl, &$admin): void {
        if (is_file($admin['anonJar'])) {
            @unlink($admin['anonJar']);
        }
        $paths = [
            '/admin',
            '/admin/berita',
            '/admin/berita/tambah',
            '/admin/kategori',
            '/admin/dokumen',
            '/admin/statistik',
            '/admin/akun',
            '/admin/berita/1/pratinjau',
        ];

        foreach ($paths as $path) {
            $response = http_admin_request('GET', $baseUrl . $path, null, $admin['anonJar']);
            assert_status($response, 302, $path);
            if (!str_contains((string) $response['location'], '/admin/login')) {
                throw new RuntimeException("{$path}: redirect harus ke halaman login, dapat '" . (string) $response['location'] . "'.");
            }
            assert_body_not_contains('Dashboard', $response['body'], $path);
        }
    };

    $checks['form login admin tampil dengan field dan cookie aman'] = static function () use (
        $baseUrl,
        $superUsername,
        $adminPassword,
        &$admin
    ): void {
        $response = http_admin_request('GET', $baseUrl . '/admin/login', null, $admin['guestJar']);
        assert_status($response, 200, 'Login');
        assert_no_php_errors($response['body'], 'Login');
        assert_body_contains('<html lang="id"', $response['body'], 'Login');
        assert_body_contains('Masuk Panel Admin', $response['body'], 'Login');

        foreach (['name="username"', 'name="password"', 'name="_csrf"', 'noindex, nofollow'] as $needle) {
            assert_body_contains($needle, $response['body'], 'Login');
        }
        if (substr_count($response['body'], '<h1') !== 1) {
            throw new RuntimeException('Login: jumlah heading h1 harus satu.');
        }

        $setCookie = '';
        foreach ($response['headers'] as $line) {
            if (stripos($line, 'Set-Cookie:') === 0 && str_contains($line, 'cdk_admin_session=')) {
                $setCookie = $line;
            }
        }
        if ($setCookie === '') {
            throw new RuntimeException('Login: cookie sesi cdk_admin_session tidak dikirim.');
        }
        if (stripos($setCookie, 'HttpOnly') === false || stripos($setCookie, 'SameSite=Lax') === false) {
            throw new RuntimeException('Login: cookie sesi harus HttpOnly dan SameSite=Lax.');
        }
        $basePath = rtrim((string) parse_url($baseUrl, PHP_URL_PATH), '/');
        if ($basePath !== '' && stripos($setCookie, 'path=' . $basePath) === false) {
            throw new RuntimeException("Login: path cookie sesi tidak sesuai '{$basePath}'.");
        }

        $noCsrf = http_admin_request('POST', $baseUrl . '/admin/login', [
            'username' => $superUsername,
            'password' => $adminPassword,
        ], $admin['guestJar']);
        assert_status($noCsrf, 403, 'Login tanpa CSRF');
        assert_body_contains('Token keamanan (CSRF) tidak valid', $noCsrf['body'], 'Login tanpa CSRF');
    };

    $checks['login gagal memberi pesan generik dan mencatat percobaan'] = static function () use (
        $baseUrl,
        $db,
        $token,
        $superUsername,
        $inactiveUsername,
        $adminPassword,
        &$admin
    ): void {
        $wrong = admin_login($baseUrl, $admin['guestJar'], $superUsername, 'Salah-Sekali-12345!');
        assert_status($wrong['response'], 200, 'Login kata sandi salah');
        assert_body_contains('Nama pengguna atau kata sandi tidak cocok.', $wrong['response']['body'], 'Login salah');
        assert_no_php_errors($wrong['response']['body'], 'Login salah');

        $missing = admin_login($baseUrl, $admin['guestJar'], 'uji-http-tidak-ada-' . $token, $adminPassword);
        assert_status($missing['response'], 200, 'Login pengguna tidak ada');
        assert_body_contains('Nama pengguna atau kata sandi tidak cocok.', $missing['response']['body'], 'Login pengguna tidak ada');
        assert_body_not_contains('tidak ditemukan', strtolower($missing['response']['body']), 'Login pengguna tidak ada');

        $inactive = admin_login($baseUrl, $admin['guestJar'], $inactiveUsername, $adminPassword);
        assert_status($inactive['response'], 200, 'Login akun nonaktif');
        assert_body_contains('Nama pengguna atau kata sandi tidak cocok.', $inactive['response']['body'], 'Login akun nonaktif');
        assert_body_not_contains('nonaktif', strtolower($inactive['response']['body']), 'Login akun nonaktif');

        foreach ([$superUsername, 'uji-http-tidak-ada-' . $token, $inactiveUsername] as $username) {
            $stmt = $db->prepare(
                'SELECT succeeded, ip_address, attempted_at FROM admin_login_attempts WHERE username = :username'
            );
            $stmt->execute(['username' => $username]);
            $attempts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (count($attempts) !== 1) {
                throw new RuntimeException("Percobaan login untuk {$username} harus tercatat satu kali.");
            }
            assert_same(0, (int) $attempts[0]['succeeded'], "Status percobaan {$username}");
            if ((string) $attempts[0]['ip_address'] === '' || (string) $attempts[0]['attempted_at'] === '') {
                throw new RuntimeException("Percobaan login {$username} harus mencatat IP dan waktu.");
            }
        }
    };

    $checks['login sukses meregenerasi sesi dan membuka dashboard'] = static function () use (
        $baseUrl,
        $db,
        $adminIds,
        $superUsername,
        $adminPassword,
        &$admin
    ): void {
        $page = http_admin_request('GET', $baseUrl . '/admin/login', null, $admin['superJar']);
        assert_status($page, 200, 'Login');
        $preSessionId = cookie_value_from_jar($admin['superJar'], 'cdk_admin_session');
        if ($preSessionId === null || $preSessionId === '') {
            throw new RuntimeException('Sesi awal login tidak ditemukan pada cookie jar.');
        }

        $response = http_admin_request('POST', $baseUrl . '/admin/login', [
            '_csrf' => extract_csrf_token($page['body']),
            'username' => $superUsername,
            'password' => $adminPassword,
        ], $admin['superJar']);
        assert_status($response, 302, 'Login sukses');
        if (!str_ends_with((string) $response['location'], '/admin')) {
            throw new RuntimeException("Login sukses harus mengarah ke /admin, dapat '" . (string) $response['location'] . "'.");
        }
        assert_no_php_errors($response['body'], 'Login sukses');

        $postSessionId = '';
        if (preg_match('/Set-Cookie:\s*cdk_admin_session=([^;]+)/i', $response['raw_headers'], $match) === 1) {
            $postSessionId = trim($match[1]);
        }
        if ($postSessionId === '' || $postSessionId === $preSessionId) {
            throw new RuntimeException('ID sesi harus diregenerasi setelah login.');
        }
        assert_same($postSessionId, cookie_value_from_jar($admin['superJar'], 'cdk_admin_session'));

        $lastLoginStmt = $db->prepare('SELECT last_login_at FROM admin_users WHERE id = :id');
        $lastLoginStmt->execute(['id' => $adminIds['super']]);
        $lastLogin = $lastLoginStmt->fetchColumn();
        if ($lastLogin === false || $lastLogin === null || (string) $lastLogin === '') {
            throw new RuntimeException('login terakhir harus tercatat di database.');
        }

        $dashboard = http_admin_request('GET', $baseUrl . '/admin', null, $admin['superJar']);
        assert_status($dashboard, 200, 'Dashboard');
        assert_no_php_errors($dashboard['body'], 'Dashboard');
        assert_body_contains('Dashboard', $dashboard['body'], 'Dashboard');
        assert_body_contains('Pesan kontak belum dibaca', $dashboard['body'], 'Dashboard');
        assert_body_contains('Super Admin Uji HTTP', $dashboard['body'], 'Dashboard');
        if (substr_count($dashboard['body'], '<h1') !== 1) {
            throw new RuntimeException('Dashboard: jumlah heading h1 harus satu.');
        }
        $admin['token'] = extract_csrf_token($dashboard['body']);

        foreach ([
            '/admin/berita',
            '/admin/kategori',
            '/admin/dokumen',
            '/admin/statistik',
            '/admin/akun',
            '/admin/akun/tambah',
            '/admin/berita/tambah',
            '/admin/kategori/tambah',
            '/admin/dokumen/tambah',
            '/admin/statistik/tambah',
            '/admin/berita/999999/ubah',
        ] as $path) {
            $pageResponse = http_admin_request('GET', $baseUrl . $path, null, $admin['superJar']);
            if ($path === '/admin/berita/999999/ubah') {
                assert_status($pageResponse, 404, $path);
            } else {
                assert_status($pageResponse, 200, $path);
                assert_no_php_errors($pageResponse['body'], $path);
            }
        }
    };

    $checks['semua formulir POST admin menolak CSRF tidak valid'] = static function () use (
        $baseUrl,
        $categoryId,
        $token,
        $adminPassword,
        &$admin
    ): void {
        $targets = [
            '/admin/berita' => [
                'title' => 'CSRF Berita',
                'category_id' => (string) $categoryId,
                'status' => 'draft',
            ],
            '/admin/kategori' => [
                'name' => 'CSRF Kategori ' . $token,
                'color' => '#166534',
                'is_active' => '1',
                'sort_order' => '0',
            ],
            '/admin/dokumen' => [
                'title' => 'CSRF Dokumen',
                'type' => 'Laporan',
                'status' => 'draft',
            ],
            '/admin/statistik' => [
                'indicator' => 'CSRF Statistik ' . $token,
                'status' => 'draft',
            ],
            '/admin/akun' => [
                'name' => 'CSRF Akun',
                'username' => 'uji-http-csrf-' . $token,
                'role' => 'admin',
                'is_active' => '1',
                'password' => $adminPassword,
                'password_confirm' => $adminPassword,
            ],
            '/admin/logout' => [],
        ];

        foreach ($targets as $path => $fields) {
            $response = http_admin_request(
                'POST',
                $baseUrl . $path,
                array_merge(['_csrf' => 'token-tidak-valid'], $fields),
                $admin['superJar']
            );
            assert_status($response, 403, 'CSRF ' . $path);
            assert_body_contains('Token keamanan (CSRF) tidak valid', $response['body'], 'CSRF ' . $path);
        }

        $missing = http_admin_request('POST', $baseUrl . '/admin/berita', $targets['/admin/berita'], $admin['superJar']);
        assert_status($missing, 403, 'CSRF tanpa token');
    };

    $checks['berita admin dibuat sebagai draf dan pratinjau dilindungi'] = static function () use (
        $baseUrl,
        $db,
        $categoryId,
        $adminIds,
        $token,
        &$admin
    ): void {
        $title = 'Uji HTTP Admin Berita ' . $token;
        $response = http_admin_request('POST', $baseUrl . '/admin/berita', [
            '_csrf' => $admin['token'],
            'title' => $title,
            'category_id' => (string) $categoryId,
            'excerpt' => '',
            'content' => '',
            'status' => 'draft',
            'published_at' => '',
            'is_external' => '0',
            'source_name' => '',
            'source_url' => '',
            'image_alt' => '',
            'image_decorative' => '',
            'remove_image' => '',
        ], $admin['superJar'], true);
        assert_status($response, 302, 'Buat berita draf');
        if (preg_match('#/admin/berita/(\d+)/ubah$#', (string) $response['location'], $match) !== 1) {
            throw new RuntimeException('Redirect berita tersimpan tidak valid: ' . (string) $response['location']);
        }
        $newsId = (int) $match[1];
        $admin['newsId'] = $newsId;

        $stmt = $db->prepare('SELECT * FROM news WHERE id = :id');
        $stmt->execute(['id' => $newsId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            throw new RuntimeException('Berita draf tidak tersimpan di database.');
        }
        if (preg_match('/^uji-http-admin-berita-[a-z0-9-]+$/', (string) $row['slug']) !== 1) {
            throw new RuntimeException('Slug berita admin tidak aman atau tidak unik: ' . (string) $row['slug']);
        }
        assert_same('draft', (string) $row['status']);
        assert_same($adminIds['super'], (int) $row['created_by']);
        assert_same($adminIds['super'], (int) $row['updated_by']);
        assert_same(null, $row['excerpt']);
        $admin['newsSlug'] = (string) $row['slug'];

        $publicDraft = http_get($baseUrl . '/publikasi/berita/' . rawurlencode($admin['newsSlug']));
        assert_status($publicDraft, 404, 'Draf di publik');
        assert_body_not_contains($title, $publicDraft['body'], 'Draf di publik');

        $preview = http_admin_request('GET', $baseUrl . '/admin/berita/' . $newsId . '/pratinjau', null, $admin['superJar']);
        assert_status($preview, 200, 'Pratinjau draf');
        assert_no_php_errors($preview['body'], 'Pratinjau draf');
        assert_body_contains($title, $preview['body'], 'Pratinjau draf');
        assert_body_contains('Pratinjau internal', $preview['body'], 'Pratinjau draf');

        $anonymousPreview = http_admin_request('GET', $baseUrl . '/admin/berita/' . $newsId . '/pratinjau', null, $admin['anonJar']);
        assert_status($anonymousPreview, 302, 'Pratinjau tanpa sesi');
        if (!str_contains((string) $anonymousPreview['location'], '/admin/login')) {
            throw new RuntimeException('Pratinjau tanpa sesi harus diarahkan ke login.');
        }
        assert_body_not_contains($title, $anonymousPreview['body'], 'Pratinjau tanpa sesi');
    };

    $checks['berita draf menolak publikasi tidak lengkap dan unggahan gambar tidak valid'] = static function () use (
        $baseUrl,
        $db,
        $categoryId,
        $token,
        &$admin
    ): void {
        $newsId = (int) ($admin['newsId'] ?? 0);
        if ($newsId < 1) {
            throw new RuntimeException('Fixture berita draf belum tersedia.');
        }

        $baseFields = [
            '_csrf' => $admin['token'],
            'title' => 'Uji HTTP Admin Berita ' . $token,
            'category_id' => (string) $categoryId,
            'excerpt' => '',
            'content' => '',
            'status' => 'published',
            'published_at' => '',
            'is_external' => '0',
            'source_name' => '',
            'source_url' => '',
            'image_alt' => '',
            'image_decorative' => '',
            'remove_image' => '',
        ];

        $incomplete = http_admin_request(
            'POST',
            $baseUrl . '/admin/berita/' . $newsId,
            $baseFields,
            $admin['superJar'],
            true
        );
        assert_status($incomplete, 200, 'Terbit tidak lengkap');
        assert_no_php_errors($incomplete['body'], 'Terbit tidak lengkap');
        assert_body_contains('Ringkasan wajib diisi untuk berita yang diterbitkan.', $incomplete['body'], 'Terbit tidak lengkap');
        assert_body_contains('Isi berita wajib diisi untuk berita yang diterbitkan.', $incomplete['body'], 'Terbit tidak lengkap');
        assert_body_contains('Tanggal terbit wajib diisi untuk berita yang diterbitkan.', $incomplete['body'], 'Terbit tidak lengkap');

        $statusStmt = $db->prepare('SELECT status, image_path FROM news WHERE id = :id');
        $statusStmt->execute(['id' => $newsId]);
        $current = $statusStmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($current) || (string) $current['status'] !== 'draft') {
            throw new RuntimeException('Berita tidak lengkap tidak boleh berubah menjadi terbit.');
        }

        $fakeUpload = STORAGE_PATH . '/logs/uji-http-upload-palsu-' . $token . '.png';
        file_put_contents($fakeUpload, 'bukan berkas gambar PNG, hanya teks biasa');
        $draftFields = $baseFields;
        $draftFields['status'] = 'draft';
        $draftFields['image'] = new CURLFile($fakeUpload, 'image/png', 'gambar-palsu.png');

        $invalidUpload = http_admin_request(
            'POST',
            $baseUrl . '/admin/berita/' . $newsId,
            $draftFields,
            $admin['superJar'],
            true
        );
        assert_status($invalidUpload, 200, 'Unggah gambar MIME salah');
        assert_no_php_errors($invalidUpload['body'], 'Unggah gambar MIME salah');
        assert_body_contains(
            'Format gambar tidak didukung. Gunakan berkas JPEG, PNG, atau WebP yang valid.',
            $invalidUpload['body'],
            'Unggah gambar MIME salah'
        );

        $maxBytes = max(1, (int) config('app.uploads.image_max_mb', 5)) * 1024 * 1024;
        $bigUpload = STORAGE_PATH . '/logs/uji-http-upload-besar-' . $token . '.png';
        file_put_contents($bigUpload, str_repeat('x', $maxBytes + 1));
        $bigFields = $baseFields;
        $bigFields['status'] = 'draft';
        $bigFields['image'] = new CURLFile($bigUpload, 'image/png', 'gambar-besar.png');

        try {
            $oversize = http_admin_request(
                'POST',
                $baseUrl . '/admin/berita/' . $newsId,
                $bigFields,
                $admin['superJar'],
                true
            );
            assert_status($oversize, 200, 'Unggah gambar terlalu besar');
            assert_body_contains(
                'Ukuran gambar melebihi batas ' . format_ukuran_file($maxBytes) . '.',
                $oversize['body'],
                'Unggah gambar terlalu besar'
            );
        } finally {
            @unlink($bigUpload);
            @unlink($fakeUpload);
        }

        $statusStmt->execute(['id' => $newsId]);
        $current = $statusStmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($current) || (string) $current['status'] !== 'draft' || $current['image_path'] !== null) {
            throw new RuntimeException('Unggahan gambar yang ditolak tidak boleh mengubah berita.');
        }
    };

    $checks['berita terbit dengan gambar aman tampil di publik lewat media terkontrol'] = static function () use (
        $baseUrl,
        $db,
        $categoryId,
        $adminIds,
        $token,
        &$admin
    ): void {
        $newsId = (int) ($admin['newsId'] ?? 0);
        if ($newsId < 1) {
            throw new RuntimeException('Fixture berita draf belum tersedia.');
        }

        $title = 'Uji HTTP Admin Berita ' . $token;
        $imagePath = STORAGE_PATH . '/logs/uji-http-upload-gambar-' . $token . '.png';
        $image = imagecreatetruecolor(4, 4);
        if ($image === false) {
            throw new RuntimeException('Gambar uji PNG tidak dapat dibuat.');
        }
        ob_start();
        imagepng($image);
        $pngBytes = (string) ob_get_clean();
        imagedestroy($image);
        file_put_contents($imagePath, $pngBytes);

        $imageDir = STORAGE_PATH . '/uploads/images';
        $countImages = static fn (): int => is_dir($imageDir) ? count(glob($imageDir . '/*') ?: []) : 0;
        $countBefore = $countImages();

        $fields = [
            '_csrf' => $admin['token'],
            'title' => $title,
            'category_id' => (string) $categoryId,
            'excerpt' => 'Ringkasan uji HTTP admin.',
            'content' => "Isi <script>alert('x')</script> & aman.\n\nParagraf kedua uji HTTP.",
            'status' => 'published',
            'published_at' => '2026-03-01T09:00',
            'is_external' => '0',
            'source_name' => '',
            'source_url' => '',
            'image_alt' => '',
            'image_decorative' => '',
            'remove_image' => '',
            'image' => new CURLFile($imagePath, 'image/png', 'ilustrasi.png'),
        ];

        try {
            $missingAlt = http_admin_request(
                'POST',
                $baseUrl . '/admin/berita/' . $newsId,
                $fields,
                $admin['superJar'],
                true
            );
            assert_status($missingAlt, 200, 'Terbit tanpa alt');
            assert_no_php_errors($missingAlt['body'], 'Terbit tanpa alt');
            assert_body_contains(
                'Teks alternatif gambar wajib diisi untuk gambar informatif.',
                $missingAlt['body'],
                'Terbit tanpa alt'
            );
            assert_same($countBefore, $countImages(), 'Berkas gambar yang gagal validasi harus dibersihkan.');

            $fields['image_alt'] = 'Ilustrasi uji HTTP';
            $published = http_admin_request(
                'POST',
                $baseUrl . '/admin/berita/' . $newsId,
                $fields,
                $admin['superJar'],
                true
            );
            assert_status($published, 302, 'Terbitkan berita');
            if (!str_ends_with((string) $published['location'], '/admin/berita/' . $newsId . '/ubah')) {
                throw new RuntimeException('Redirect publikasi berita tidak sesuai.');
            }
        } finally {
            @unlink($imagePath);
        }

        $stmt = $db->prepare('SELECT * FROM news WHERE id = :id');
        $stmt->execute(['id' => $newsId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            throw new RuntimeException('Berita terbit tidak ditemukan.');
        }
        assert_same('published', (string) $row['status']);
        assert_same('2026-03-01 09:00:00', (string) $row['published_at']);
        assert_same('Ilustrasi uji HTTP', (string) $row['image_alt']);
        assert_same('Ringkasan uji HTTP admin.', (string) $row['excerpt']);
        assert_same($adminIds['super'], (int) $row['updated_by']);
        if (preg_match('#^uploads/images/[a-f0-9]{32}\.png$#', (string) $row['image_path']) !== 1) {
            throw new RuntimeException('Nama berkas gambar harus acak dengan ekstensi sesuai isi.');
        }
        if (!str_contains((string) $row['content'], '<script>')) {
            throw new RuntimeException('Konten berita harus disimpan sebagai teks biasa.');
        }
        $admin['newsImagePath'] = (string) $row['image_path'];
        $storedImage = STORAGE_PATH . '/' . $admin['newsImagePath'];
        if (!is_file($storedImage)) {
            throw new RuntimeException('Berkas gambar tersimpan tidak ditemukan di storage.');
        }
        assert_same($pngBytes, (string) file_get_contents($storedImage));

        $mediaUrl = $baseUrl . '/media/images/' . basename($admin['newsImagePath']);
        $media = http_get($mediaUrl);
        assert_status($media, 200, 'Media gambar');
        assert_same('image/png', strtolower((string) header_value($media['headers'], 'Content-Type')));
        assert_same('nosniff', strtolower((string) header_value($media['headers'], 'X-Content-Type-Options')));
        $cache = strtolower((string) header_value($media['headers'], 'Cache-Control'));
        if (!str_contains($cache, 'immutable')) {
            throw new RuntimeException("Cache-Control media harus immutable: '{$cache}'.");
        }
        assert_same($pngBytes, $media['body']);

        $public = http_get($baseUrl . '/publikasi/berita/' . rawurlencode((string) $row['slug']));
        assert_status($public, 200, 'Berita terbit publik');
        assert_no_php_errors($public['body'], 'Berita terbit publik');
        assert_public_shell($public['body'], 'Berita terbit publik');
        assert_body_contains($title, $public['body'], 'Berita terbit publik');
        assert_body_contains('Kategori Uji HTTP', $public['body'], 'Berita terbit publik');
        assert_body_contains(format_tanggal('2026-03-01 09:00:00'), $public['body'], 'Berita terbit publik');
        assert_body_contains('alt="Ilustrasi uji HTTP"', $public['body'], 'Berita terbit publik');
        assert_body_contains('src="' . e(url('/media/images/' . basename($admin['newsImagePath']))) . '"', $public['body'], 'Berita terbit publik');
        assert_body_contains('&lt;script&gt;', $public['body'], 'Berita terbit publik');
        assert_body_not_contains('<script>alert(\'x\')</script>', $public['body'], 'Berita terbit publik');
    };

    $checks['berita admin dapat dihapus beserta gambarnya'] = static function () use (
        $baseUrl,
        $db,
        &$admin
    ): void {
        $newsId = (int) ($admin['newsId'] ?? 0);
        $imagePath = (string) ($admin['newsImagePath'] ?? '');
        if ($newsId < 1 || $imagePath === '') {
            throw new RuntimeException('Fixture berita terbit belum tersedia.');
        }

        $confirm = http_admin_request('GET', $baseUrl . '/admin/berita/' . $newsId . '/hapus', null, $admin['superJar']);
        assert_status($confirm, 200, 'Konfirmasi hapus berita');
        assert_no_php_errors($confirm['body'], 'Konfirmasi hapus berita');
        assert_body_contains('Hapus berita', $confirm['body'], 'Konfirmasi hapus berita');
        assert_body_contains('Uji HTTP Admin Berita', $confirm['body'], 'Konfirmasi hapus berita');

        $deleted = http_admin_request('POST', $baseUrl . '/admin/berita/' . $newsId . '/hapus', [
            '_csrf' => $admin['token'],
        ], $admin['superJar']);
        assert_status($deleted, 302, 'Hapus berita');
        if (!str_ends_with((string) $deleted['location'], '/admin/berita')) {
            throw new RuntimeException('Redirect hapus berita tidak sesuai.');
        }

        $stmt = $db->prepare('SELECT COUNT(*) FROM news WHERE id = :id');
        $stmt->execute(['id' => $newsId]);
        assert_same(0, (int) $stmt->fetchColumn(), 'Berita harus terhapus dari database.');

        clearstatcache(true, STORAGE_PATH . '/' . $imagePath);
        if (is_file(STORAGE_PATH . '/' . $imagePath)) {
            throw new RuntimeException('Berkas gambar berita harus ikut dihapus.');
        }
        $media = http_get($baseUrl . '/media/images/' . basename($imagePath));
        assert_status($media, 404, 'Media terhapus');
    };

    $checks['kategori admin divalidasi dan terpakai wajib pindah berita'] = static function () use (
        $baseUrl,
        $db,
        $categoryId,
        $token,
        &$admin
    ): void {
        $name = 'Uji HTTP Kategori Admin ' . $token;
        $created = http_admin_request('POST', $baseUrl . '/admin/kategori', [
            '_csrf' => $admin['token'],
            'name' => $name,
            'color' => '#166534',
            'is_active' => '1',
            'sort_order' => '42',
        ], $admin['superJar']);
        assert_status($created, 302, 'Buat kategori');
        if (!str_ends_with((string) $created['location'], '/admin/kategori')) {
            throw new RuntimeException('Redirect kategori tersimpan tidak sesuai.');
        }

        $stmt = $db->prepare('SELECT * FROM news_categories WHERE name = :name');
        $stmt->execute(['name' => $name]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($category)) {
            throw new RuntimeException('Kategori admin tidak tersimpan.');
        }
        if (preg_match('/^uji-http-kategori-admin-[a-z0-9-]+$/', (string) $category['slug']) !== 1) {
            throw new RuntimeException('Slug kategori admin tidak aman: ' . (string) $category['slug']);
        }
        assert_same('#166534', (string) $category['color']);
        assert_same(1, (int) $category['is_active']);
        assert_same(42, (int) $category['sort_order']);
        $newCategoryId = (int) $category['id'];

        $duplicate = http_admin_request('POST', $baseUrl . '/admin/kategori', [
            '_csrf' => $admin['token'],
            'name' => $name,
            'color' => '#166534',
            'is_active' => '1',
            'sort_order' => '0',
        ], $admin['superJar']);
        assert_status($duplicate, 200, 'Kategori ganda');
        assert_no_php_errors($duplicate['body'], 'Kategori ganda');
        assert_body_contains('Nama kategori sudah digunakan.', $duplicate['body'], 'Kategori ganda');

        $badColor = http_admin_request('POST', $baseUrl . '/admin/kategori', [
            '_csrf' => $admin['token'],
            'name' => 'Uji HTTP Kategori Warna ' . $token,
            'color' => '#123456',
            'is_active' => '1',
            'sort_order' => '0',
        ], $admin['superJar']);
        assert_status($badColor, 200, 'Kategori warna salah');
        assert_body_contains('Pilih warna dari daftar warna yang telah diuji kontrasnya.', $badColor['body'], 'Kategori warna salah');

        $transferNews = 'Uji HTTP Berita Pindah Kategori ' . $token;
        $newsStmt = $db->prepare(
            'INSERT INTO news (category_id, title, slug, status)
             VALUES (:category_id, :title, :slug, :status)'
        );
        $newsStmt->execute([
            'category_id' => $newCategoryId,
            'title' => $transferNews,
            'slug' => 'uji-http-pindah-kategori-' . $token,
            'status' => 'draft',
        ]);
        $transferNewsId = (int) $db->lastInsertId();

        $confirm = http_admin_request(
            'GET',
            $baseUrl . '/admin/kategori/' . $newCategoryId . '/hapus',
            null,
            $admin['superJar']
        );
        assert_status($confirm, 200, 'Konfirmasi hapus kategori');
        assert_no_php_errors($confirm['body'], 'Konfirmasi hapus kategori');
        assert_body_contains('Pilih kategori tujuan untuk memindahkan berita tersebut.', $confirm['body'], 'Konfirmasi hapus kategori');
        assert_body_contains('name="transfer_to"', $confirm['body'], 'Konfirmasi hapus kategori');

        $withoutTransfer = http_admin_request('POST', $baseUrl . '/admin/kategori/' . $newCategoryId . '/hapus', [
            '_csrf' => $admin['token'],
        ], $admin['superJar']);
        assert_status($withoutTransfer, 302, 'Hapus kategori tanpa pemindahan');
        if (!str_ends_with((string) $withoutTransfer['location'], '/admin/kategori/' . $newCategoryId . '/hapus')) {
            throw new RuntimeException('Penolakan hapus kategori harus kembali ke halaman konfirmasi.');
        }
        $errorPage = http_admin_request('GET', $baseUrl . '/admin/kategori/' . $newCategoryId . '/hapus', null, $admin['superJar']);
        assert_status($errorPage, 200, 'Pesan galat hapus kategori');
        assert_body_contains(
            'Pilih kategori tujuan pemindahan berita terlebih dahulu.',
            $errorPage['body'],
            'Pesan galat hapus kategori'
        );

        $stillThere = $db->prepare('SELECT COUNT(*) FROM news_categories WHERE id = :id');
        $stillThere->execute(['id' => $newCategoryId]);
        assert_same(1, (int) $stillThere->fetchColumn(), 'Kategori terpakai tidak boleh terhapus tanpa pemindahan.');

        $withTransfer = http_admin_request('POST', $baseUrl . '/admin/kategori/' . $newCategoryId . '/hapus', [
            '_csrf' => $admin['token'],
            'transfer_to' => (string) $categoryId,
        ], $admin['superJar']);
        assert_status($withTransfer, 302, 'Hapus kategori dengan pemindahan');
        if (!str_ends_with((string) $withTransfer['location'], '/admin/kategori')) {
            throw new RuntimeException('Redirect hapus kategori tidak sesuai.');
        }

        $stillThere->execute(['id' => $newCategoryId]);
        assert_same(0, (int) $stillThere->fetchColumn(), 'Kategori harus terhapus setelah pemindahan.');
        $newsCategory = $db->prepare('SELECT category_id FROM news WHERE id = :id');
        $newsCategory->execute(['id' => $transferNewsId]);
        assert_same($categoryId, (int) $newsCategory->fetchColumn(), 'Berita harus dipindahkan ke kategori tujuan.');
        $db->prepare('DELETE FROM news WHERE id = :id')->execute(['id' => $transferNewsId]);
    };

    $checks['dokumen admin menolak berkas bukan PDF dan menyimpan metadata lengkap'] = static function () use (
        $baseUrl,
        $db,
        $pdfBytes,
        $adminIds,
        $token,
        &$admin
    ): void {
        $fakePdfPath = STORAGE_PATH . '/logs/uji-http-pdf-palsu-' . $token . '.pdf';
        file_put_contents($fakePdfPath, 'ini teks biasa yang diberi ekstensi pdf');
        $fakeNumber = 'UJI-HTTP/ADM-PALSU-' . $token;

        try {
            $invalid = http_admin_request('POST', $baseUrl . '/admin/dokumen', [
                '_csrf' => $admin['token'],
                'title' => 'Uji HTTP Dokumen Palsu ' . $token,
                'type' => 'Laporan',
                'number' => $fakeNumber,
                'published_at' => '2026-03-02',
                'uploaded_at' => '2026-03-03T08:30',
                'description' => 'Deskripsi dokumen palsu.',
                'status' => 'published',
                'file' => new CURLFile($fakePdfPath, 'application/pdf', 'palsu.pdf'),
            ], $admin['superJar'], true);
            assert_status($invalid, 200, 'Unggah PDF palsu');
            assert_no_php_errors($invalid['body'], 'Unggah PDF palsu');
            assert_body_contains(
                'Berkas dokumen harus berupa PDF yang valid dan tidak rusak.',
                $invalid['body'],
                'Unggah PDF palsu'
            );
        } finally {
            @unlink($fakePdfPath);
        }

        $countFake = $db->prepare('SELECT COUNT(*) FROM documents WHERE number = :number');
        $countFake->execute(['number' => $fakeNumber]);
        assert_same(0, (int) $countFake->fetchColumn(), 'Dokumen dengan berkas palsu tidak boleh tersimpan.');

        $noNumber = 'UJI-HTTP/ADM-NOFILE-' . $token;
        $withoutFile = http_admin_request('POST', $baseUrl . '/admin/dokumen', [
            '_csrf' => $admin['token'],
            'title' => 'Uji HTTP Dokumen Tanpa Berkas ' . $token,
            'type' => 'Laporan',
            'number' => $noNumber,
            'published_at' => '2026-03-02',
            'uploaded_at' => '2026-03-03T08:30',
            'description' => '',
            'status' => 'published',
        ], $admin['superJar'], true);
        assert_status($withoutFile, 200, 'Terbit dokumen tanpa berkas');
        assert_body_contains(
            'Berkas PDF wajib diunggah untuk dokumen yang diterbitkan.',
            $withoutFile['body'],
            'Terbit dokumen tanpa berkas'
        );
        $countFake->execute(['number' => $noNumber]);
        assert_same(0, (int) $countFake->fetchColumn(), 'Dokumen terbit tanpa berkas tidak boleh tersimpan.');

        $validPdfPath = STORAGE_PATH . '/logs/uji-http-pdf-valid-' . $token . '.pdf';
        file_put_contents($validPdfPath, $pdfBytes);
        $number = 'UJI-HTTP/ADM-' . $token;
        $title = 'Uji HTTP Dokumen Admin ' . $token;

        try {
            $stored = http_admin_request('POST', $baseUrl . '/admin/dokumen', [
                '_csrf' => $admin['token'],
                'title' => $title,
                'type' => 'Laporan',
                'number' => $number,
                'published_at' => '2026-03-02',
                'uploaded_at' => '2026-03-03T08:30',
                'description' => 'Deskripsi dokumen uji HTTP admin.',
                'status' => 'published',
                'file' => new CURLFile($validPdfPath, 'application/pdf', 'laporan uji http.pdf'),
            ], $admin['superJar'], true);
            assert_status($stored, 302, 'Unggah dokumen valid');
            if (preg_match('#/admin/dokumen/(\d+)/ubah$#', (string) $stored['location'], $match) !== 1) {
                throw new RuntimeException('Redirect dokumen tersimpan tidak valid: ' . (string) $stored['location']);
            }
            $docId = (int) $match[1];
            $admin['docId'] = $docId;
        } finally {
            @unlink($validPdfPath);
        }

        $stmt = $db->prepare('SELECT * FROM documents WHERE id = :id');
        $stmt->execute(['id' => $admin['docId']]);
        $doc = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($doc)) {
            throw new RuntimeException('Dokumen admin tidak tersimpan.');
        }
        if (preg_match('/^[a-f0-9]{32}\.pdf$/', (string) $doc['file_path']) !== 1) {
            throw new RuntimeException('Nama berkas dokumen harus acak dengan ekstensi .pdf.');
        }
        assert_same($title, (string) $doc['title']);
        assert_same('Laporan', (string) $doc['type']);
        assert_same($number, (string) $doc['number']);
        assert_same('2026-03-02', (string) $doc['published_at']);
        assert_same('2026-03-03 08:30:00', (string) $doc['uploaded_at']);
        assert_same('laporan uji http.pdf', (string) $doc['original_name']);
        assert_same('application/pdf', (string) $doc['mime_type']);
        assert_same(strlen($pdfBytes), (int) $doc['file_size']);
        assert_same('published', (string) $doc['status']);
        assert_same($adminIds['super'], (int) $doc['created_by']);
        assert_same($adminIds['super'], (int) $doc['updated_by']);

        $storedFile = STORAGE_PATH . '/documents/' . $doc['file_path'];
        if (!is_file($storedFile)) {
            throw new RuntimeException('Berkas PDF tersimpan tidak ditemukan.');
        }
        assert_same($pdfBytes, (string) file_get_contents($storedFile));

        $download = http_get($baseUrl . '/publikasi/dokumen/' . $admin['docId'] . '/unduh');
        assert_status($download, 200, 'Unduh dokumen admin');
        assert_same('application/pdf', strtolower((string) header_value($download['headers'], 'Content-Type')));
        $disposition = (string) header_value($download['headers'], 'Content-Disposition');
        if (!str_starts_with($disposition, 'attachment;')) {
            throw new RuntimeException('Content-Disposition dokumen admin harus attachment.');
        }
        assert_body_contains('filename="laporan uji http.pdf"', $disposition, 'Content-Disposition dokumen admin');
        assert_same($pdfBytes, $download['body']);

        $publicList = http_get($baseUrl . '/publikasi/dokumen?q=' . rawurlencode($title));
        assert_status($publicList, 200, 'Daftar dokumen publik');
        assert_body_contains($title, $publicList['body'], 'Daftar dokumen publik');

        $confirm = http_admin_request('GET', $baseUrl . '/admin/dokumen/' . $admin['docId'] . '/hapus', null, $admin['superJar']);
        assert_status($confirm, 200, 'Konfirmasi hapus dokumen');
        assert_no_php_errors($confirm['body'], 'Konfirmasi hapus dokumen');
        assert_body_contains($title, $confirm['body'], 'Konfirmasi hapus dokumen');

        $deleted = http_admin_request('POST', $baseUrl . '/admin/dokumen/' . $admin['docId'] . '/hapus', [
            '_csrf' => $admin['token'],
        ], $admin['superJar']);
        assert_status($deleted, 302, 'Hapus dokumen');
        if (!str_ends_with((string) $deleted['location'], '/admin/dokumen')) {
            throw new RuntimeException('Redirect hapus dokumen tidak sesuai.');
        }
        $stmt->execute(['id' => $admin['docId']]);
        assert_same(false, $stmt->fetch(PDO::FETCH_ASSOC), 'Dokumen harus terhapus dari database.');
        clearstatcache(true, $storedFile);
        if (is_file($storedFile)) {
            throw new RuntimeException('Berkas dokumen harus ikut dihapus.');
        }
    };

    $checks['statistik admin menolak terbit tanpa periode dan sumber'] = static function () use (
        $baseUrl,
        $db,
        $token,
        &$admin
    ): void {
        $indicator = 'UJI-HTTP-' . $token . ' Indikator';

        $invalid = http_admin_request('POST', $baseUrl . '/admin/statistik', [
            '_csrf' => $admin['token'],
            'indicator' => $indicator,
            'region' => '',
            'numeric_value' => '1.23456',
            'unit' => 'ha',
            'period_label' => '',
            'source_name' => '',
            'updated_date' => '',
            'status' => 'published',
            'display_on_home' => '0',
            'sort_order' => '0',
            'notes' => '',
        ], $admin['superJar']);
        assert_status($invalid, 200, 'Statistik tidak lengkap');
        assert_no_php_errors($invalid['body'], 'Statistik tidak lengkap');

        foreach ([
            'Wilayah wajib diisi untuk statistik yang diterbitkan.',
            'Periode wajib diisi untuk statistik yang diterbitkan.',
            'Sumber wajib diisi untuk statistik yang diterbitkan.',
            'Tanggal pembaruan wajib diisi untuk statistik yang diterbitkan.',
            'Nilai harus berupa angka yang valid (maksimal 4 angka desimal).',
        ] as $message) {
            assert_body_contains($message, $invalid['body'], 'Statistik tidak lengkap');
        }

        $stmt = $db->prepare('SELECT COUNT(*) FROM statistics WHERE indicator = :indicator');
        $stmt->execute(['indicator' => $indicator]);
        assert_same(0, (int) $stmt->fetchColumn(), 'Statistik tidak lengkap tidak boleh tersimpan.');

        $draft = http_admin_request('POST', $baseUrl . '/admin/statistik', [
            '_csrf' => $admin['token'],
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
        ], $admin['superJar']);
        assert_status($draft, 302, 'Buat statistik draf');
        if (preg_match('#/admin/statistik/(\d+)/ubah$#', (string) $draft['location'], $match) !== 1) {
            throw new RuntimeException('Redirect statistik tersimpan tidak valid: ' . (string) $draft['location']);
        }
        $statId = (int) $match[1];

        $stmt = $db->prepare('SELECT * FROM statistics WHERE id = :id');
        $stmt->execute(['id' => $statId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            throw new RuntimeException('Statistik draf tidak tersimpan.');
        }
        assert_same('draft', (string) $row['status']);
        assert_same(null, $row['numeric_value']);
        assert_same(null, $row['period_label']);
        assert_same(null, $row['source_name']);
        assert_same(null, $row['updated_date']);

        $stillIncomplete = http_admin_request('POST', $baseUrl . '/admin/statistik/' . $statId, [
            '_csrf' => $admin['token'],
            'indicator' => $indicator,
            'region' => 'Kabupaten Uji HTTP',
            'numeric_value' => '',
            'unit' => '',
            'period_label' => '',
            'source_name' => '',
            'updated_date' => '2026-02-16',
            'status' => 'published',
            'display_on_home' => '0',
            'sort_order' => '0',
            'notes' => '',
        ], $admin['superJar']);
        assert_status($stillIncomplete, 200, 'Terbit statistik tanpa periode');
        assert_body_contains('Periode wajib diisi untuk statistik yang diterbitkan.', $stillIncomplete['body'], 'Terbit statistik tanpa periode');
        assert_body_contains('Sumber wajib diisi untuk statistik yang diterbitkan.', $stillIncomplete['body'], 'Terbit statistik tanpa periode');

        $stmt->execute(['id' => $statId]);
        assert_same('draft', (string) (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['status'] ?? ''), 'Statistik tanpa periode harus tetap draf.');

        $published = http_admin_request('POST', $baseUrl . '/admin/statistik/' . $statId, [
            '_csrf' => $admin['token'],
            'indicator' => $indicator,
            'region' => 'Kabupaten Uji HTTP',
            'numeric_value' => '12,5',
            'unit' => 'hektare',
            'period_label' => 'Tahun 2026',
            'source_name' => 'UJI-HTTP-Sumber',
            'updated_date' => '2026-02-16',
            'status' => 'published',
            'display_on_home' => '1',
            'sort_order' => '3',
            'notes' => 'Catatan uji HTTP.',
        ], $admin['superJar']);
        assert_status($published, 302, 'Terbitkan statistik');

        $stmt->execute(['id' => $statId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            throw new RuntimeException('Statistik terbit tidak ditemukan.');
        }
        assert_same('published', (string) $row['status']);
        assert_same(12.5, (float) $row['numeric_value']);
        assert_same('hektare', (string) $row['unit']);
        assert_same('Tahun 2026', (string) $row['period_label']);
        assert_same('UJI-HTTP-Sumber', (string) $row['source_name']);
        assert_same('2026-02-16', (string) $row['updated_date']);
        assert_same(1, (int) $row['display_on_home']);
        assert_same(3, (int) $row['sort_order']);

        $listing = http_admin_request('GET', $baseUrl . '/admin/statistik?q=' . rawurlencode($token), null, $admin['superJar']);
        assert_status($listing, 200, 'Daftar statistik admin');
        assert_body_contains($indicator, $listing['body'], 'Daftar statistik admin');

        $confirm = http_admin_request('GET', $baseUrl . '/admin/statistik/' . $statId . '/hapus', null, $admin['superJar']);
        assert_status($confirm, 200, 'Konfirmasi hapus statistik');
        assert_no_php_errors($confirm['body'], 'Konfirmasi hapus statistik');
        assert_body_contains($indicator, $confirm['body'], 'Konfirmasi hapus statistik');

        $deleted = http_admin_request('POST', $baseUrl . '/admin/statistik/' . $statId . '/hapus', [
            '_csrf' => $admin['token'],
        ], $admin['superJar']);
        assert_status($deleted, 302, 'Hapus statistik');
        if (!str_ends_with((string) $deleted['location'], '/admin/statistik')) {
            throw new RuntimeException('Redirect hapus statistik tidak sesuai.');
        }
        $stmt->execute(['id' => $statId]);
        assert_same(false, $stmt->fetch(PDO::FETCH_ASSOC), 'Statistik harus terhapus dari database.');
    };

    $checks['kontrol peran akun admin, nonaktifkan akun, dan logout'] = static function () use (
        $baseUrl,
        $db,
        $adminIds,
        $superUsername,
        $editorUsername,
        $adminPassword,
        $token,
        &$admin
    ): void {
        $editorLogin = admin_login($baseUrl, $admin['editorJar'], $editorUsername, $adminPassword);
        assert_status($editorLogin['response'], 302, 'Login admin biasa');

        $editorDashboard = http_admin_request('GET', $baseUrl . '/admin', null, $admin['editorJar']);
        assert_status($editorDashboard, 200, 'Dashboard admin biasa');
        $editorToken = extract_csrf_token($editorDashboard['body']);

        $forbiddenPage = http_admin_request('GET', $baseUrl . '/admin/akun', null, $admin['editorJar']);
        assert_status($forbiddenPage, 403, 'Akun oleh admin biasa');
        assert_body_contains('hanya dapat diakses oleh Super Admin', $forbiddenPage['body'], 'Akun oleh admin biasa');

        $newAccountUsername = 'uji-http-akun-' . $token;
        $forbiddenAction = http_admin_request('POST', $baseUrl . '/admin/akun', [
            '_csrf' => $editorToken,
            'name' => 'Akun Tidak Boleh Dibuat',
            'username' => $newAccountUsername,
            'role' => 'admin',
            'is_active' => '1',
            'password' => $adminPassword,
            'password_confirm' => $adminPassword,
        ], $admin['editorJar']);
        assert_status($forbiddenAction, 403, 'Buat akun oleh admin biasa');

        $accountsPage = http_admin_request('GET', $baseUrl . '/admin/akun', null, $admin['superJar']);
        assert_status($accountsPage, 200, 'Daftar akun');
        assert_no_php_errors($accountsPage['body'], 'Daftar akun');
        assert_body_contains($superUsername, $accountsPage['body'], 'Daftar akun');

        $createPage = http_admin_request('GET', $baseUrl . '/admin/akun/tambah', null, $admin['superJar']);
        assert_status($createPage, 200, 'Tambah akun');
        assert_body_contains('Tambah Akun Admin', $createPage['body'], 'Tambah akun');

        $newPassword = 'Rahasia-Baru-12345!';
        $created = http_admin_request('POST', $baseUrl . '/admin/akun', [
            '_csrf' => $admin['token'],
            'name' => 'Admin Uji HTTP Baru',
            'username' => $newAccountUsername,
            'role' => 'admin',
            'is_active' => '1',
            'password' => $newPassword,
            'password_confirm' => $newPassword,
        ], $admin['superJar']);
        assert_status($created, 302, 'Buat akun admin');
        if (!str_ends_with((string) $created['location'], '/admin/akun')) {
            throw new RuntimeException('Redirect buat akun tidak sesuai.');
        }

        $accountStmt = $db->prepare('SELECT * FROM admin_users WHERE username = :username');
        $accountStmt->execute(['username' => $newAccountUsername]);
        $newAccount = $accountStmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($newAccount)) {
            throw new RuntimeException('Akun admin baru tidak tersimpan.');
        }
        $newAccountId = (int) $newAccount['id'];
        assert_same('admin', (string) $newAccount['role']);
        assert_same(1, (int) $newAccount['is_active']);
        if ((string) $newAccount['password_hash'] === $newPassword || !password_verify($newPassword, (string) $newAccount['password_hash'])) {
            throw new RuntimeException('Kata sandi akun harus disimpan sebagai hash.');
        }

        $selfDemote = http_admin_request('POST', $baseUrl . '/admin/akun/' . $adminIds['super'], [
            '_csrf' => $admin['token'],
            'name' => 'Super Admin Uji HTTP',
            'username' => $superUsername,
            'role' => 'admin',
            'is_active' => '0',
            'password' => '',
            'password_confirm' => '',
        ], $admin['superJar']);
        assert_status($selfDemote, 200, 'Nonaktifkan diri sendiri');
        assert_no_php_errors($selfDemote['body'], 'Nonaktifkan diri sendiri');
        assert_body_contains(
            'Anda tidak dapat menonaktifkan atau menurunkan peran akun Anda sendiri.',
            $selfDemote['body'],
            'Nonaktifkan diri sendiri'
        );
        $superStmt = $db->prepare('SELECT role, is_active FROM admin_users WHERE id = :id');
        $superStmt->execute(['id' => $adminIds['super']]);
        $superRow = $superStmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($superRow) || (string) $superRow['role'] !== 'super_admin' || (int) $superRow['is_active'] !== 1) {
            throw new RuntimeException('Super Admin aktif tidak boleh menonaktifkan dirinya sendiri.');
        }

        $deactivated = http_admin_request('POST', $baseUrl . '/admin/akun/' . $newAccountId, [
            '_csrf' => $admin['token'],
            'name' => 'Admin Uji HTTP Baru',
            'username' => $newAccountUsername,
            'role' => 'admin',
            'is_active' => '0',
            'password' => '',
            'password_confirm' => '',
        ], $admin['superJar']);
        assert_status($deactivated, 302, 'Nonaktifkan akun baru');
        $accountStmt->execute(['username' => $newAccountUsername]);
        $newAccount = $accountStmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($newAccount) || (int) $newAccount['is_active'] !== 0) {
            throw new RuntimeException('Akun admin baru harus dapat dinonaktifkan.');
        }

        $inactiveLogin = admin_login($baseUrl, $admin['loginJar'], $newAccountUsername, $newPassword);
        assert_status($inactiveLogin['response'], 200, 'Login akun baru nonaktif');
        assert_body_contains(
            'Nama pengguna atau kata sandi tidak cocok.',
            $inactiveLogin['response']['body'],
            'Login akun baru nonaktif'
        );
        $blocked = http_admin_request('GET', $baseUrl . '/admin', null, $admin['loginJar']);
        assert_status($blocked, 302, 'Dashboard akun nonaktif');
        if (!str_contains((string) $blocked['location'], '/admin/login')) {
            throw new RuntimeException('Akun nonaktif tidak boleh memiliki sesi admin.');
        }

        $logoutNoCsrf = http_admin_request('POST', $baseUrl . '/admin/logout', [], $admin['superJar']);
        assert_status($logoutNoCsrf, 403, 'Logout tanpa CSRF');
        assert_body_contains('Token keamanan (CSRF) tidak valid', $logoutNoCsrf['body'], 'Logout tanpa CSRF');

        $stillLoggedIn = http_admin_request('GET', $baseUrl . '/admin', null, $admin['superJar']);
        assert_status($stillLoggedIn, 200, 'Sesi tetap aktif setelah logout gagal');

        $logout = http_admin_request('POST', $baseUrl . '/admin/logout', [
            '_csrf' => $admin['token'],
        ], $admin['superJar']);
        assert_status($logout, 302, 'Logout');
        if (!str_contains((string) $logout['location'], '/admin/login?keluar=1')) {
            throw new RuntimeException('Logout harus mengarah ke halaman login dengan penanda keluar.');
        }

        $afterLogout = http_admin_request('GET', $baseUrl . '/admin', null, $admin['superJar']);
        assert_status($afterLogout, 302, 'Dashboard setelah logout');
        if (!str_contains((string) $afterLogout['location'], '/admin/login')) {
            throw new RuntimeException('Setelah logout, panel admin harus mengarahkan ke login.');
        }

        $loginPage = http_admin_request('GET', $baseUrl . '/admin/login?keluar=1', null, $admin['superJar']);
        assert_status($loginPage, 200, 'Halaman login setelah keluar');
        assert_no_php_errors($loginPage['body'], 'Halaman login setelah keluar');
        assert_body_contains('Anda telah keluar dari panel admin.', $loginPage['body'], 'Halaman login setelah keluar');

        $editorLogout = http_admin_request('POST', $baseUrl . '/admin/logout', [
            '_csrf' => $editorToken,
        ], $admin['editorJar']);
        assert_status($editorLogout, 302, 'Logout admin biasa');
    };

    foreach ($checks as $name => $check) {
        try {
            $check();
            $passed++;
            fwrite(STDOUT, "  OK       {$name}\n");
        } catch (Throwable $exception) {
            $failures[] = "{$name}: {$exception->getMessage()}";
            fwrite(STDERR, "  GAGAL    {$name}\n           {$exception->getMessage()}\n");
        }
    }
} catch (Throwable $exception) {
    $failures[] = 'Persiapan fixture: ' . $exception->getMessage();
    fwrite(STDERR, "  GAGAL    persiapan fixture\n           {$exception->getMessage()}\n");
} finally {
    try {
        cleanup_fixtures($db);
    } catch (Throwable $exception) {
        $failures[] = 'Pembersihan fixture: ' . $exception->getMessage();
        fwrite(STDERR, "  GAGAL    pembersihan fixture\n           {$exception->getMessage()}\n");
    }
}

fwrite(STDOUT, "\nHasil HTTP: {$passed} lulus, " . count($failures) . " gagal.\n");

if ($failures !== []) {
    exit(1);
}

exit(0);
