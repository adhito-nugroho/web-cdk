<?php

declare(strict_types=1);

/*
 * Navigasi publik. Profil dan Publikasi sudah memiliki halaman mandiri;
 * program, layanan, statistik, dan kontak masih mengarah ke bagian beranda
 * sampai halamannya dibangun pada tahap berikutnya.
 */
return [
    ['key' => 'beranda', 'label' => 'Beranda', 'href' => '/#beranda'],
    ['key' => 'profil', 'label' => 'Profil', 'href' => '/profil'],
    ['key' => 'program', 'label' => 'Program', 'href' => '/#program'],
    ['key' => 'layanan', 'label' => 'Layanan', 'href' => '/#layanan'],
    ['key' => 'statistik', 'label' => 'Statistik', 'href' => '/#statistik'],
    ['key' => 'publikasi', 'label' => 'Publikasi', 'href' => '/publikasi'],
    ['key' => 'kontak', 'label' => 'Kontak', 'href' => '/#kontak'],
];
