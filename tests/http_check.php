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
    $db->exec("DELETE FROM documents WHERE number LIKE 'UJI-HTTP/%'");
    $db->exec("DELETE FROM news WHERE slug LIKE 'uji-http-%'");
    $db->exec("DELETE FROM news_categories WHERE slug = 'uji-http-kategori'");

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
