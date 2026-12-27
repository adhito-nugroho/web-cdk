<?php

declare(strict_types=1);

/*
 * Identitas dan teks kelembagaan yang bersumber langsung dari dokumen resmi.
 * Nilai pada berkas ini sengaja tidak dapat diubah dari panel admin agar nama
 * instansi dan rujukan hukum tetap sesuai Pergub Jawa Timur Nomor 44 Tahun 2025.
 */
return [
    'official_name' => 'Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro',
    'agency_name' => 'Dinas Kehutanan Provinsi Jawa Timur',
    'government_name' => 'Pemerintah Provinsi Jawa Timur',
    'short_name' => 'CDK Kehutanan Bojonegoro',

    'legal_basis' => [
        'name' => 'Peraturan Gubernur Jawa Timur Nomor 44 Tahun 2025',
        'title' => 'tentang Nomenklatur, Kedudukan, Susunan Organisasi, Uraian Tugas dan Fungsi serta Tata Kerja Cabang Dinas',
        'enacted_at' => '2025-12-31',
        'gazette' => 'Berita Daerah Provinsi Jawa Timur Tahun 2025 Nomor 44 Seri E',
        'reference' => 'Pergub Jawa Timur Nomor 44 Tahun 2025',
    ],

    'position' => [
        'summary' => 'Cabang Dinas berkedudukan di bawah dan bertanggung jawab kepada Kepala Dinas Kehutanan Provinsi Jawa Timur.',
        'reference' => 'Pasal 3 ayat (2) Pergub Jawa Timur Nomor 44 Tahun 2025',
    ],

    'head' => [
        'title' => 'Kepala Cabang Dinas',
        'level' => 'Jabatan administrator, setara eselon III.b',
        'reference' => 'Pasal 16 ayat (1) Pergub Jawa Timur Nomor 44 Tahun 2025',
    ],

    'task' => [
        'summary' => 'Membantu Kepala Dinas Kehutanan melaksanakan sebagian urusan pemerintahan yang menjadi kewenangan provinsi di wilayah kerjanya.',
        'reference' => 'Pasal 12 ayat (1) Pergub Jawa Timur Nomor 44 Tahun 2025',
    ],

    'functions' => [
        'Pelayanan, pemantauan, penilaian, dan pengawasan administrasi dalam urusan bidang kehutanan.',
        'Pembinaan dan pengembangan hutan hak.',
        'Pelaksanaan rehabilitasi di luar kawasan hutan negara.',
        'Pembinaan kegiatan konservasi tanah dan air.',
        'Pembinaan pemanfaatan dan pengolahan hasil hutan.',
        'Pendampingan sertifikasi hutan hak dan industri primer hasil hutan kayu.',
        'Penyuluhan dan pemberdayaan masyarakat di bidang kehutanan.',
        'Pelaksanaan dan pembinaan program perhutanan sosial.',
        'Pembinaan aneka usaha kehutanan.',
        'Ketatausahaan dan pelayanan masyarakat.',
    ],
    'functions_reference' => 'Pasal 12 ayat (2) Pergub Jawa Timur Nomor 44 Tahun 2025',

    'structure_reference' => 'Pasal 11 dan Lampiran Bagan Struktur Pergub Jawa Timur Nomor 44 Tahun 2025',

    /*
     * Daftar slug unit organisasi yang boleh ditampilkan pada struktur publik.
     * Struktur mengikuti Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025;
     * unit lain di luar daftar ini tidak ditampilkan meskipun ada di database.
     */
    'official_unit_slugs' => [
        'subbagian-tata-usaha',
        'seksi-rehabilitasi-lahan-dan-pemberdayaan-masyarakat',
        'seksi-tata-kelola-dan-usaha-kehutanan',
        'kelompok-jabatan-fungsional',
        'jabatan-pelaksana',
    ],
];
