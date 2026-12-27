<?php

declare(strict_types=1);

/*
 * Konfigurasi panel admin. Nilai batas percobaan login dapat diubah melalui
 * variabel lingkungan ADMIN_LOGIN_MAX_ATTEMPTS dan ADMIN_LOGIN_DECAY_MINUTES.
 */
return [
    'session_name' => 'cdk_admin_session',
    'idle_timeout_minutes' => 120,
    'login_max_attempts' => max(1, (int) env('ADMIN_LOGIN_MAX_ATTEMPTS', 5)),
    'login_decay_minutes' => max(1, (int) env('ADMIN_LOGIN_DECAY_MINUTES', 15)),
    'password_min_length' => max(8, (int) env('ADMIN_PASSWORD_MIN_LENGTH', 12)),

    'per_page' => [
        'news' => 10,
        'documents' => 10,
        'statistics' => 10,
    ],

    /*
     * Warna kategori yang telah diuji kontras teksnya terhadap warna teks
     * otomatis (lihat warna_teks_kontras()). Admin hanya dapat memilih warna
     * dari daftar ini agar tampilan publik tetap konsisten dan aksesibel.
     */
    'category_colors' => [
        '#166534' => 'Hijau hutan',
        '#b45309' => 'Cokelat tua',
        '#1d4ed8' => 'Biru tua',
        '#9f1239' => 'Merah tua',
        '#6d28d9' => 'Ungu tua',
        '#0f766e' => 'Hijau kebiruan tua',
        '#334155' => 'Abu kebiruan tua',
    ],

    'roles' => [
        'admin' => 'Admin',
        'super_admin' => 'Super Admin',
    ],
];
