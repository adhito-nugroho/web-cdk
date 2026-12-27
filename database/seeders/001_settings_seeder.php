<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $institution = (array) config('institution');
    $legalBasis = (array) ($institution['legal_basis'] ?? []);

    // Nilai identitas dikunci dan diselaraskan dengan konfigurasi kode.
    $locked = [
        'official_name' => (string) ($institution['official_name'] ?? ''),
        'agency_name' => (string) ($institution['agency_name'] ?? ''),
        'government_name' => (string) ($institution['government_name'] ?? ''),
        'legal_basis_name' => (string) ($legalBasis['name'] ?? ''),
        'head_title' => (string) ($institution['head']['title'] ?? 'Kepala Cabang Dinas'),
        'logo_path' => 'assets/img/logo-jawa-timur.png',
    ];

    $upsert = $db->prepare(
        <<<'SQL'
        INSERT INTO settings (setting_key, setting_value, setting_group)
        VALUES (:setting_key, :setting_value, :setting_group)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = VALUES(setting_group)
        SQL
    );

    $groups = [
        'official_name' => 'identitas',
        'agency_name' => 'identitas',
        'government_name' => 'identitas',
        'legal_basis_name' => 'identitas',
        'head_title' => 'identitas',
        'logo_path' => 'tampilan',
    ];

    foreach ($locked as $key => $value) {
        $upsert->execute([
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_group' => $groups[$key] ?? 'umum',
        ]);
    }

    // Nilai berikut boleh diubah pengelola pada tahap berikutnya. Seeder tidak
    // menimpa nilai yang sudah ada agar perubahan admin tidak hilang.
    $editable = [
        ['meta_description', 'Situs resmi Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro, Dinas Kehutanan Provinsi Jawa Timur.', 'identitas'],
        ['head_name', 'ENDANG HANDAYANI, S.P., M.Si.', 'identitas'],
        ['head_nip', '19760328 200003 2 003', 'identitas'],
        ['head_rank', 'Pembina/IVa', 'identitas'],
        ['working_area', 'Kabupaten Bojonegoro, Kabupaten Tuban, Kabupaten Lamongan, Kabupaten Gresik, Kabupaten Sidoarjo, dan Kota Surabaya', 'identitas'],
        ['address', 'Jl. Hayamwuruk No. 9, Karang Pacar, Kec. Bojonegoro, Kabupaten Bojonegoro, Jawa Timur 62119', 'kontak'],
        ['phone', '(0353) 2899046', 'kontak'],
        ['email', null, 'kontak'],
        ['service_hours', 'Senin–Kamis 07.30–16.00 WIB, Jumat 07.30–16.30 WIB', 'kontak'],
        ['map_url', null, 'kontak'],
        ['hero_title', (string) ($institution['official_name'] ?? ''), 'beranda'],
        ['hero_subtitle', 'Kanal informasi resmi mengenai tugas, layanan, program, dan publikasi kehutanan.', 'beranda'],
        ['hero_image', null, 'beranda'],
        ['hero_image_alt', null, 'beranda'],
        ['hero_image_credit', null, 'beranda'],
        ['footer_note', null, 'umum'],
        ['instagram_url', 'https://www.instagram.com/cabdinkehutananbojonegoro/', 'media_sosial'],
        ['youtube_url', 'https://www.youtube.com/@CDKWilayahBojonegoro-sw7du', 'media_sosial'],
    ];

    $insert = $db->prepare(
        'INSERT IGNORE INTO settings (setting_key, setting_value, setting_group) VALUES (:setting_key, :setting_value, :setting_group)'
    );

    foreach ($editable as [$key, $value, $group]) {
        $insert->execute([
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_group' => $group,
        ]);
    }
};
