<?php

declare(strict_types=1);

/*
 * Pengisi data contoh (dummy) khusus lingkungan pengembangan.
 *
 * Skrip ini TIDAK dijalankan otomatis oleh migration atau seed dasar. Gunakan
 * hanya untuk melihat tampilan beranda ketika sudah berisi data, lalu hapus
 * kembali sebelum peluncuran.
 *
 *   php database/seed-dummy.php          # isi data contoh
 *   php database/seed-dummy.php --clear  # hapus data contoh
 *
 * Seluruh konten contoh memakai penanda yang jelas. Halaman publik juga
 * menampilkan spanduk "Mode pratinjau pengembangan" selama data contoh aktif.
 */

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Skrip ini hanya dapat dijalankan dari CLI.\n");
    exit(1);
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

$clearMode = in_array('--clear', $argv, true);

try {
    $db = Database::connection();
    $db->beginTransaction();

    if ($clearMode) {
        clearDummyData($db);
        $db->commit();

        fwrite(STDOUT, "Data contoh dihapus. Halaman kembali menampilkan \"Data belum tersedia\".\n");
        exit(0);
    }

    removeDummyContent($db);
    seedDummySettings($db);
    seedDummyNews($db);
    seedDummyStatistics($db);
    seedDummyPrograms($db);
    seedDummyServices($db);
    seedDummyDocuments($db);

    $db->commit();

    fwrite(STDOUT, "Data contoh berhasil diisi.\n");
    fwrite(STDOUT, "  settings         : 1 penanda pratinjau\n");
    fwrite(STDOUT, "  kategori berita  : 3\n");
    fwrite(STDOUT, "  berita           : 10 terbit + 1 draf (3 terbit tampil di beranda)\n");
    fwrite(STDOUT, "  statistik        : 4\n");
    fwrite(STDOUT, "  program          : 3\n");
    fwrite(STDOUT, "  layanan          : 4\n");
    fwrite(STDOUT, "  dokumen          : 4\n\n");
    fwrite(STDOUT, "Buka beranda untuk melihat tampilan. Hapus dengan:\n");
    fwrite(STDOUT, "  php database/seed-dummy.php --clear\n");
} catch (Throwable $exception) {
    if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }

    fwrite(STDERR, "Gagal memproses data contoh: {$exception->getMessage()}\n");
    exit(1);
}

function dummyTimezone(): DateTimeZone
{
    return new DateTimeZone((string) config('app.timezone', 'Asia/Jakarta'));
}

function removeDummyContent(PDO $db): void
{
    $db->exec("DELETE FROM documents WHERE number LIKE 'CONTOH/%'");
    $db->exec("DELETE FROM news WHERE slug LIKE 'dummy-%'");
    $db->exec("DELETE FROM news_categories WHERE slug LIKE 'dummy-%'");
    $db->exec("DELETE FROM statistics WHERE source_name = 'Data contoh pengembangan'");
    $db->exec("DELETE FROM programs WHERE slug LIKE 'dummy-%'");
    $db->exec("DELETE FROM services WHERE slug LIKE 'dummy-%'");
}

function clearDummyData(PDO $db): void
{
    removeDummyContent($db);

    $db->exec("DELETE FROM settings WHERE setting_key = 'preview_notice'");
}

/** @return array<int, array{0: string, 1: string, 2: string}> */
function dummySettings(): array
{
    return [
        ['preview_notice', 'Mode pratinjau pengembangan: konten pada halaman ini adalah data contoh, bukan data resmi Cabang Dinas.', 'umum'],
    ];
}

function seedDummySettings(PDO $db): void
{
    $upsert = $db->prepare(
        <<<'SQL'
        INSERT INTO settings (setting_key, setting_value, setting_group)
        VALUES (:setting_key, :setting_value, :setting_group)
        ON DUPLICATE KEY UPDATE
            setting_value = VALUES(setting_value),
            setting_group = VALUES(setting_group)
        SQL
    );

    foreach (dummySettings() as [$key, $value, $group]) {
        $upsert->execute([
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_group' => $group,
        ]);
    }
}

function seedDummyNews(PDO $db): void
{
    $categories = [
        ['Kegiatan (Contoh)', 'dummy-kegiatan', '#166534', 10],
        ['Pengumuman (Contoh)', 'dummy-pengumuman', '#b45309', 20],
        ['Publikasi (Contoh)', 'dummy-publikasi', '#1d4ed8', 30],
    ];

    $categoryStmt = $db->prepare(
        <<<'SQL'
        INSERT INTO news_categories (name, slug, color, is_active, sort_order)
        VALUES (:name, :slug, :color, 1, :sort_order)
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            color = VALUES(color),
            is_active = 1,
            sort_order = VALUES(sort_order)
        SQL
    );

    foreach ($categories as [$name, $slug, $color, $sortOrder]) {
        $categoryStmt->execute([
            'name' => $name,
            'slug' => $slug,
            'color' => $color,
            'sort_order' => $sortOrder,
        ]);
    }

    /** @var array<string, int> $categoryIds */
    $categoryIds = $db->query(
        "SELECT slug, id FROM news_categories WHERE slug LIKE 'dummy-%'"
    )->fetchAll(PDO::FETCH_KEY_PAIR);

    $now = new DateTimeImmutable('now', dummyTimezone());
    $publishedAt = static fn (int $daysAgo, string $time): string =>
        $now->modify('-' . $daysAgo . ' days')->format('Y-m-d') . ' ' . $time . ':00';

    $items = [
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-penanaman-pohon-bersama',
            'title' => 'Penanaman Pohon Bersama di Kawasan Hutan Bojonegoro',
            'excerpt' => 'Penanaman pohon bersama melibatkan kelompok tani hutan, LMDH, dan masyarakat sekitar kawasan hutan.',
            'content' => 'Kegiatan penanaman pohon bersama dilaksanakan sebagai bagian dari upaya rehabilitasi lahan dan hutan. Peserta mendapat penjelasan mengenai jenis bibit, jarak tanam, serta perawatan lanjutan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 1,
            'time' => '09:00',
        ],
        [
            'category' => 'dummy-pengumuman',
            'slug' => 'dummy-jadwal-layanan-konsultasi',
            'title' => 'Jadwal Layanan Konsultasi Kehutanan Bulan Ini',
            'excerpt' => 'Layanan konsultasi kehutanan dibuka pada hari kerja dengan jadwal dan lokasi yang telah ditentukan.',
            'content' => 'Masyarakat dapat memanfaatkan layanan konsultasi pada hari kerja sesuai jam layanan. Pemohon disarankan membawa dokumen pendukung yang relevan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 3,
            'time' => '10:30',
        ],
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-pelatihan-agroforestri',
            'title' => 'Pelatihan Kelompok Tani Hutan tentang Agroforestri',
            'excerpt' => 'Pelatihan membahas pola tanam agroforestri untuk meningkatkan produktivitas lahan tanpa mengurangi fungsi hutan.',
            'content' => 'Pelatihan diikuti perwakilan kelompok tani hutan dari beberapa kecamatan. Materi mencakup pemilihan komoditas, pengaturan jarak tanam, dan praktik konservasi tanah. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 5,
            'time' => '08:30',
        ],
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-perawatan-bibit-persemaian',
            'title' => 'Perawatan Bibit di Persemaian Dinas Kehutanan',
            'excerpt' => 'Bibit di persemaian dirawat secara berkala agar siap digunakan pada kegiatan penanaman berikutnya.',
            'content' => 'Perawatan meliputi penyiraman, penyiangan, pengendalian hama, dan seleksi bibit sehat. Kegiatan dilakukan bersama petugas persemaian. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 7,
            'time' => '07:30',
        ],
        [
            'category' => 'dummy-pengumuman',
            'slug' => 'dummy-sosialisasi-perizinan-usaha-kehutanan',
            'title' => 'Sosialisasi Perizinan Usaha Kehutanan bagi Pelaku Usaha',
            'excerpt' => 'Sosialisasi membahas tahapan, persyaratan, dan pendampingan perizinan usaha kehutanan.',
            'content' => 'Pelaku usaha memperoleh penjelasan mengenai alur perizinan, dokumen yang diperlukan, serta pendampingan teknis. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 9,
            'time' => '09:30',
        ],
        [
            'category' => 'dummy-publikasi',
            'slug' => 'dummy-laporan-monitoring-rehabilitasi',
            'title' => 'Laporan Monitoring Rehabilitasi Lahan Triwulan III',
            'excerpt' => 'Laporan memuat hasil pemantauan kegiatan rehabilitasi lahan pada triwulan III.',
            'content' => 'Pemantauan mencakup progres penanaman, tingkat tumbuh bibit, dan kondisi lahan. Hasil pemantauan digunakan sebagai bahan evaluasi kegiatan berikutnya. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 12,
            'time' => '11:00',
        ],
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-penyuluhan-hutan-rakyat',
            'title' => 'Penyuluhan Pengelolaan Hutan Rakyat bagi Kelompok Tani',
            'excerpt' => 'Penyuluhan membahas pengelolaan hutan rakyat agar produktif dan tetap lestari.',
            'content' => 'Kelompok tani memperoleh materi mengenai pemilihan jenis tanaman, pemeliharaan, dan pencatatan hasil. Kegiatan ini merupakan bagian dari contoh pratinjau tampilan.',
            'days' => 15,
            'time' => '08:00',
        ],
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-pemeliharaan-tanaman-rehabilitasi',
            'title' => 'Pemeliharaan Tanaman Hutan pada Lahan Rehabilitasi',
            'excerpt' => 'Pemeliharaan tanaman hutan dilakukan untuk memastikan bibit tumbuh dengan baik.',
            'content' => 'Kegiatan pemeliharaan mencakup penyiangan, pemupukan, dan penggantian bibit yang tidak tumbuh. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 18,
            'time' => '09:15',
        ],
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-pembinaan-hutan-hak',
            'title' => 'Pembinaan Hutan Hak di Wilayah Kabupaten Bojonegoro',
            'excerpt' => 'Pembinaan hutan hak membahas pengelolaan dan pendataan hutan milik masyarakat.',
            'content' => 'Pemilik hutan hak memperoleh penjelasan mengenai pengelolaan hutan hak dan pendataan yang diperlukan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 22,
            'time' => '10:00',
        ],
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-konservasi-tanah-air',
            'title' => 'Konservasi Tanah dan Air di Kawasan Hutan Rakyat',
            'excerpt' => 'Kegiatan konservasi tanah dan air bertujuan menjaga fungsi lahan dan sumber air.',
            'content' => 'Peserta mempelajari teknik konservasi tanah dan air yang dapat diterapkan pada lahan hutan rakyat. Konten ini hanya contoh untuk pratinjau tampilan.',
            'days' => 25,
            'time' => '08:45',
        ],
        [
            'category' => 'dummy-kegiatan',
            'slug' => 'dummy-draf-belum-terbit',
            'title' => 'Contoh Berita Draf yang Belum Diterbitkan',
            'excerpt' => 'Berita contoh ini berstatus draf dan tidak boleh tampil di halaman publik.',
            'content' => 'Berita draf hanya untuk pengujian bahwa halaman publik tidak menampilkan konten berstatus draf.',
            'days' => null,
            'time' => null,
            'status' => 'draft',
        ],
    ];

    $insert = $db->prepare(
        <<<'SQL'
        INSERT INTO news
            (category_id, title, slug, excerpt, content, image_path, image_alt,
             source_name, source_url, published_at, status)
        VALUES
            (:category_id, :title, :slug, :excerpt, :content, NULL, NULL,
             :source_name, NULL, :published_at, :status)
        SQL
    );

    foreach ($items as $item) {
        $insert->execute([
            'category_id' => $categoryIds[$item['category']],
            'title' => $item['title'],
            'slug' => $item['slug'],
            'excerpt' => $item['excerpt'],
            'content' => $item['content'],
            'source_name' => 'Data contoh pengembangan',
            'published_at' => $item['days'] !== null ? $publishedAt($item['days'], $item['time']) : null,
            'status' => $item['status'] ?? 'published',
        ]);
    }
}

function seedDummyStatistics(PDO $db): void
{
    $now = new DateTimeImmutable('now', dummyTimezone());
    $year = $now->format('Y');

    $items = [
        ['Luas Rehabilitasi Lahan', 1250.5000, 'Hektare', 'Tahun ' . $year, 2, 10],
        ['Jumlah Bibit Siap Tanam', 48500.0000, 'Batang', 'Desember ' . $year, 5, 20],
        ['Kelompok Tani Hutan Binaan', 72.0000, 'Kelompok', 'Tahun ' . $year, 8, 30],
        ['Luas Kawasan Hutan', 43900.0000, 'Hektare', 'Tahun ' . $year, 12, 40],
    ];

    $insert = $db->prepare(
        <<<'SQL'
        INSERT INTO statistics
            (region, indicator, numeric_value, unit, period_label, source_name,
             updated_date, status, display_on_home, sort_order, notes)
        VALUES
            (:region, :indicator, :numeric_value, :unit, :period_label, :source_name,
             :updated_date, 'published', 1, :sort_order, :notes)
        SQL
    );

    foreach ($items as [$indicator, $value, $unit, $period, $daysAgo, $sortOrder]) {
        $insert->execute([
            'region' => 'Kabupaten Bojonegoro',
            'indicator' => $indicator,
            'numeric_value' => $value,
            'unit' => $unit,
            'period_label' => $period,
            'source_name' => 'Data contoh pengembangan',
            'updated_date' => $now->modify('-' . $daysAgo . ' days')->format('Y-m-d'),
            'sort_order' => $sortOrder,
            'notes' => 'Nilai contoh untuk pratinjau tampilan, bukan data resmi.',
        ]);
    }
}

function seedDummyPrograms(PDO $db): void
{
    /** @var array<string, int> $unitIds */
    $unitIds = $db->query(
        'SELECT slug, id FROM organization_units'
    )->fetchAll(PDO::FETCH_KEY_PAIR);

    $items = [
        [
            'name' => 'Rehabilitasi Lahan dan Hutan',
            'slug' => 'dummy-rehabilitasi-lahan-dan-hutan',
            'description' => 'Kegiatan rehabilitasi lahan dan hutan melalui penanaman, pemeliharaan bibit, serta pendampingan kelompok tani hutan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'unit' => 'seksi-rehabilitasi-lahan-dan-pemberdayaan-masyarakat',
            'sort' => 10,
        ],
        [
            'name' => 'Pemberdayaan Masyarakat Sekitar Hutan',
            'slug' => 'dummy-pemberdayaan-masyarakat',
            'description' => 'Penguatan kelompok tani hutan, LMDH, dan kelompok pengelola perhutanan sosial melalui penyuluhan dan pendampingan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'unit' => 'seksi-rehabilitasi-lahan-dan-pemberdayaan-masyarakat',
            'sort' => 20,
        ],
        [
            'name' => 'Tata Kelola dan Usaha Kehutanan',
            'slug' => 'dummy-tata-kelola-usaha-kehutanan',
            'description' => 'Pendampingan perizinan, sertifikasi, dan pembinaan usaha kehutanan sesuai kewenangan unit organisasi. Konten ini hanya contoh untuk pratinjau tampilan.',
            'unit' => 'seksi-tata-kelola-dan-usaha-kehutanan',
            'sort' => 30,
        ],
    ];

    $insert = $db->prepare(
        <<<'SQL'
        INSERT INTO programs
            (name, slug, description, image_path, image_alt, sort_order,
             organization_unit_id, legal_reference, status)
        VALUES
            (:name, :slug, :description, NULL, NULL, :sort_order,
             :organization_unit_id, :legal_reference, 'published')
        SQL
    );

    foreach ($items as $item) {
        $insert->execute([
            'name' => $item['name'],
            'slug' => $item['slug'],
            'description' => $item['description'],
            'sort_order' => $item['sort'],
            'organization_unit_id' => $unitIds[$item['unit']],
            'legal_reference' => 'Data contoh pengembangan — bukan rujukan resmi',
        ]);
    }
}

function seedDummyServices(PDO $db): void
{
    /** @var array<string, int> $unitIds */
    $unitIds = $db->query(
        'SELECT slug, id FROM organization_units'
    )->fetchAll(PDO::FETCH_KEY_PAIR);

    $items = [
        [
            'name' => 'Konsultasi Perizinan Usaha Kehutanan',
            'slug' => 'dummy-konsultasi-perizinan',
            'description' => 'Konsultasi tahapan dan persyaratan perizinan usaha kehutanan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'unit' => 'seksi-tata-kelola-dan-usaha-kehutanan',
            'sort' => 10,
        ],
        [
            'name' => 'Pendampingan Kelompok Tani Hutan',
            'slug' => 'dummy-pendampingan-kelompok-tani',
            'description' => 'Pendampingan teknis dan kelembagaan bagi kelompok tani hutan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'unit' => 'seksi-rehabilitasi-lahan-dan-pemberdayaan-masyarakat',
            'sort' => 20,
        ],
        [
            'name' => 'Rekomendasi Kegiatan Rehabilitasi Lahan',
            'slug' => 'dummy-rekomendasi-rehabilitasi',
            'description' => 'Layanan permohonan rekomendasi kegiatan rehabilitasi lahan. Konten ini hanya contoh untuk pratinjau tampilan.',
            'unit' => 'seksi-rehabilitasi-lahan-dan-pemberdayaan-masyarakat',
            'sort' => 30,
        ],
        [
            'name' => 'Layanan Informasi Publik',
            'slug' => 'dummy-layanan-informasi-publik',
            'description' => 'Permohonan informasi publik dan dokumen yang dapat diakses masyarakat. Konten ini hanya contoh untuk pratinjau tampilan.',
            'unit' => 'subbagian-tata-usaha',
            'sort' => 40,
        ],
    ];

    $insert = $db->prepare(
        <<<'SQL'
        INSERT INTO services
            (name, slug, description, target_users, requirements, flow,
             how_to_access, sort_order, organization_unit_id, legal_reference, status)
        VALUES
            (:name, :slug, :description, :target_users, :requirements, :flow,
             :how_to_access, :sort_order, :organization_unit_id, :legal_reference, 'published')
        SQL
    );

    foreach ($items as $item) {
        $insert->execute([
            'name' => $item['name'],
            'slug' => $item['slug'],
            'description' => $item['description'],
            'target_users' => 'Masyarakat, kelompok tani hutan, dan pelaku usaha kehutanan.',
            'requirements' => 'Dokumen pendukung sesuai jenis layanan. Data contoh untuk pratinjau.',
            'flow' => 'Pemohon menyampaikan permohonan, petugas memverifikasi dokumen, lalu memberikan tanggapan.',
            'how_to_access' => 'Datang ke kantor pada hari dan jam layanan atau hubungi kanal resmi.',
            'sort_order' => $item['sort'],
            'organization_unit_id' => $unitIds[$item['unit']],
            'legal_reference' => 'Data contoh pengembangan — bukan rujukan resmi',
        ]);
    }
}

function seedDummyDocuments(PDO $db): void
{
    $now = new DateTimeImmutable('now', dummyTimezone());

    $items = [
        [
            'title' => 'Contoh Dokumen: Rencana Kerja Tahunan',
            'type' => 'Rencana',
            'number' => 'CONTOH/001/' . $now->format('Y'),
            'published_days' => 4,
            'size' => 2411724,
        ],
        [
            'title' => 'Contoh Dokumen: Laporan Kegiatan Semester I',
            'type' => 'Laporan',
            'number' => 'CONTOH/002/' . $now->format('Y'),
            'published_days' => 10,
            'size' => 3848294,
        ],
        [
            'title' => 'Contoh Dokumen: Keputusan Pembentukan Tim Kerja',
            'type' => 'Keputusan',
            'number' => 'CONTOH/003/' . $now->format('Y'),
            'published_days' => 20,
            'size' => 812345,
        ],
        [
            'title' => 'Contoh Dokumen: Panduan Layanan Informasi Publik',
            'type' => 'Panduan',
            'number' => 'CONTOH/004/' . $now->format('Y'),
            'published_days' => 35,
            'size' => 1572864,
        ],
    ];

    $insert = $db->prepare(
        <<<'SQL'
        INSERT INTO documents
            (title, type, number, published_at, uploaded_at, file_path, original_name,
             mime_type, file_size, description, status)
        VALUES
            (:title, :type, :number, :published_at, :uploaded_at, NULL, :original_name,
             'application/pdf', :file_size, :description, 'published')
        SQL
    );

    foreach ($items as $item) {
        $insert->execute([
            'title' => $item['title'],
            'type' => $item['type'],
            'number' => $item['number'],
            'published_at' => $now->modify('-' . $item['published_days'] . ' days')->format('Y-m-d'),
            'uploaded_at' => $now->modify('-' . $item['published_days'] . ' days')->format('Y-m-d') . ' 10:00:00',
            'original_name' => 'contoh-dokumen-' . $item['published_days'] . '.pdf',
            'file_size' => $item['size'],
            'description' => 'Metadata contoh untuk pratinjau tampilan. Berkas tidak disertakan.',
        ]);
    }
}
