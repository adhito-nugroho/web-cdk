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
    //
    // Sesuai catatan validasi PRD, nama pimpinan, wilayah kerja, alamat kantor,
    // telepon, email, dan jam layanan belum tersedia. Nilainya sengaja kosong
    // agar halaman publik menampilkan "Data belum tersedia" sampai diverifikasi
    // pengelola dan diisi melalui panel admin.
    $editable = [
        ['meta_description', 'Situs resmi Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro, Dinas Kehutanan Provinsi Jawa Timur.', 'identitas'],
        ['profile_history', null, 'profil'],
        ['head_name', null, 'identitas'],
        ['head_nip', null, 'identitas'],
        ['head_rank', null, 'identitas'],
        ['working_area', null, 'identitas'],
        ['address', null, 'kontak'],
        ['phone', null, 'kontak'],
        ['email', null, 'kontak'],
        ['service_hours', null, 'kontak'],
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
