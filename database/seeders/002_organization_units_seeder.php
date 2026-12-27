<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $legalReference = 'Pergub Jawa Timur Nomor 44 Tahun 2025';

    $rehabilitationDuties = [
        'Rehabilitasi di luar kawasan hutan negara.',
        'Pemberdayaan, pengembangan, dan penguatan kelompok tani hutan rakyat, LMDH, dan kelompok pengelola perhutanan sosial.',
        'Penyuluhan dan pemberdayaan masyarakat.',
        'Pembinaan pengelolaan kawasan ekosistem esensial di luar kawasan hutan negara.',
        'Pembinaan generasi muda pecinta alam dan kader konservasi alam.',
        'Pembinaan kegiatan konservasi tanah dan air.',
        'Pembinaan dan pengembangan hutan hak.',
    ];

    $governanceDuties = [
        'Penyusunan perencanaan kegiatan.',
        'Pendampingan perizinan industri primer hasil hutan.',
        'Pendampingan sertifikasi hutan hak dan industri primer hasil hutan kayu.',
        'Pembinaan dan pengendalian pemanfaatan tumbuhan dan satwa liar tidak dilindungi.',
        'Pembinaan dan pengembangan aneka usaha kehutanan.',
        'Monitoring dan evaluasi rencana teknik tahunan di hutan produksi.',
        'Monitoring produksi hasil hutan hak dan hutan negara.',
        'Monitoring industri hasil hutan.',
        'Monitoring perlindungan hutan.',
    ];

    $units = [
        [
            'name' => 'Subbagian Tata Usaha',
            'slug' => 'subbagian-tata-usaha',
            'unit_type' => 'subbagian',
            'duties' => null,
            'functions' => null,
            'leader_title' => 'Kepala Subbagian Tata Usaha',
            'sort_order' => 10,
            'parent_slug' => null,
            'legal_reference' => "Pasal 11 dan Lampiran Bagan Struktur {$legalReference}",
        ],
        [
            'name' => 'Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat',
            'slug' => 'seksi-rehabilitasi-lahan-dan-pemberdayaan-masyarakat',
            'unit_type' => 'seksi',
            'duties' => implode("\n", $rehabilitationDuties),
            'functions' => null,
            'leader_title' => 'Kepala Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat',
            'sort_order' => 20,
            'parent_slug' => null,
            'legal_reference' => "Pasal 13 ayat (2) {$legalReference}",
        ],
        [
            'name' => 'Seksi Tata Kelola dan Usaha Kehutanan',
            'slug' => 'seksi-tata-kelola-dan-usaha-kehutanan',
            'unit_type' => 'seksi',
            'duties' => implode("\n", $governanceDuties),
            'functions' => null,
            'leader_title' => 'Kepala Seksi Tata Kelola dan Usaha Kehutanan',
            'sort_order' => 30,
            'parent_slug' => null,
            'legal_reference' => "Pasal 13 ayat (3) {$legalReference}",
        ],
        [
            'name' => 'Kelompok Jabatan Fungsional',
            'slug' => 'kelompok-jabatan-fungsional',
            'unit_type' => 'kelompok_jabatan_fungsional',
            'duties' => null,
            'functions' => null,
            'leader_title' => null,
            'sort_order' => 40,
            'parent_slug' => 'subbagian-tata-usaha',
            'legal_reference' => "Pasal 11 dan Lampiran Bagan Struktur {$legalReference}",
        ],
        [
            'name' => 'Jabatan Pelaksana',
            'slug' => 'jabatan-pelaksana',
            'unit_type' => 'jabatan_pelaksana',
            'duties' => null,
            'functions' => null,
            'leader_title' => null,
            'sort_order' => 50,
            'parent_slug' => 'subbagian-tata-usaha',
            'legal_reference' => "Pasal 11 dan Lampiran Bagan Struktur {$legalReference}",
        ],
    ];

    $upsert = $db->prepare(
        <<<'SQL'
        INSERT INTO organization_units
            (name, slug, unit_type, duties, functions, leader_title, sort_order, parent_id, legal_reference)
        VALUES
            (:name, :slug, :unit_type, :duties, :functions, :leader_title, :sort_order, :parent_id, :legal_reference)
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            unit_type = VALUES(unit_type),
            duties = VALUES(duties),
            functions = VALUES(functions),
            leader_title = VALUES(leader_title),
            sort_order = VALUES(sort_order),
            parent_id = VALUES(parent_id),
            legal_reference = VALUES(legal_reference)
        SQL
    );

    $find = $db->prepare('SELECT id FROM organization_units WHERE slug = :slug LIMIT 1');

    foreach ($units as $unit) {
        $parentId = null;

        if ($unit['parent_slug'] !== null) {
            $find->execute(['slug' => $unit['parent_slug']]);
            $parentId = $find->fetchColumn();
            $parentId = $parentId === false ? null : (int) $parentId;
        }

        $upsert->execute([
            'name' => $unit['name'],
            'slug' => $unit['slug'],
            'unit_type' => $unit['unit_type'],
            'duties' => $unit['duties'],
            'functions' => $unit['functions'],
            'leader_title' => $unit['leader_title'],
            'sort_order' => $unit['sort_order'],
            'parent_id' => $parentId,
            'legal_reference' => $unit['legal_reference'],
        ]);
    }
};
