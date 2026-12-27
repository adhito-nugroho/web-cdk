# Rencana Implementasi Tahap 1

Dokumen ini merangkum rencana kerja Tahap 1 (Fondasi dan Beranda Berbasis Database)
untuk website Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro. Sumber kebutuhan
utama tetap `docs/PRD-CDK-Bojonegoro.MD`.

## 1. Ruang lingkup yang dikerjakan

- Struktur folder aplikasi PHP native dengan pemisahan controller, repository,
  service, view, helper, dan konfigurasi.
- Konfigurasi lingkungan berbasis `.env` di luar document root, dengan contoh
  konfigurasi tanpa kredensial.
- Koneksi MySQL melalui PDO dan migration runner bernomor versi.
- Router sederhana, front controller, serta halaman error 404 dan 500.
- Helper terpusat untuk escape, URL, aset, tanggal Indonesia, angka Indonesia,
  ukuran file, dan label "Data belum tersedia".
- Skema dasar konten: pengaturan, unit organisasi, kategori berita, berita,
  dokumen, statistik, program, dan layanan.
- Seed data dasar yang resmi dan tidak menyerupai data capaian: nama instansi,
  dasar hukum, lima unit organisasi sesuai Pergub 44/2025, dan pengaturan teknis.
- Layout publik, header identitas resmi, navigasi responsif, footer, dan beranda
  yang seluruh kontennya diambil dari database.
- Tailwind CSS dan Alpine.js dibangun secara lokal. Chart.js dipasang sebagai
  dependensi dan disiapkan sebagai aset, tetapi belum dimuat di halaman.
- README instalasi Laragon, pengujian helper, dan pemeriksaan kelayakan dasar.

## 2. Yang sengaja tidak dikerjakan pada tahap ini

- Halaman profil, program, layanan, statistik, publikasi, dan kontak lengkap.
- Login, panel admin, CRUD, upload, dan formulir kontak.
- Endpoint unduhan dokumen.
- Grafik Chart.js pada antarmuka.
- Migrasi konten dari website lama.

Navbar tahap ini memakai tautan jangkar ke bagian beranda agar tidak ada tautan
mati. Saat halaman tahap berikutnya tersedia, tautan diganti ke route sebenarnya.

## 3. Asumsi teknis

1. Lingkungan pengembangan adalah Laragon di Windows dengan Apache, PHP 8.3,
   MySQL 8, ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, dan `intl`.
2. Basis data baru bernama `cdk_bojonegoro_website`. Basis data lain yang sudah ada
   tidak diubah dan tidak dihapus.
3. `APP_URL` lokal mengikuti alamat Apache Laragon yang aktif. Pada lingkungan
   pengembangan ini Apache memakai port 8000, sehingga nilainya
   `http://localhost:8000/website`. Jika Laragon memakai port 80, nilainya
   `http://localhost/website`; jika virtual host dipakai, nilainya
   `http://website.test`.
4. Document root produksi diarahkan ke folder `public/`. Untuk kenyamanan Laragon
   tanpa virtual host, `.htaccess` di root meneruskan permintaan ke `public/` dan
   memblokir folder internal.
5. Zona waktu aplikasi `Asia/Jakarta`. Format tanggal memakai `intl` bila tersedia
   dan memiliki fallback nama hari/bulan Indonesia.
6. Logo Jawa Timur diambil dari aset website resmi yang sudah ada di lingkungan
   pengembang, lalu diperkecil dan dioptimalkan. Hak dan pedoman penggunaan logo
   tetap perlu dikonfirmasi pengelola sebelum peluncuran.
7. Foto hero, statistik, berita, program, layanan, dan dokumen tidak diisi data
   contoh. Seluruh bagian menampilkan "Data belum tersedia" bila kosong.
8. Teks kelembagaan yang bersumber langsung dari Pergub 44/2025 disimpan sebagai
   konfigurasi kode yang terkunci, bukan konten karangan. Konten yang dikelola
   admin akan masuk ke database pada tahap berikutnya.
9. Tidak memakai Composer atau framework. Autoloader PSR-4 sederhana disediakan.
10. Tailwind CSS, Alpine.js, dan Chart.js dipasang melalui npm dan dibangun menjadi
    aset lokal agar situs tidak bergantung pada CDN.

## 4. Urutan pekerjaan

1. Inisialisasi struktur folder, `.gitignore`, `.env.example`, konfigurasi aplikasi
   dan database.
2. Buat migration runner, skema tabel, dan seeder data dasar.
3. Bangun bootstrap, autoloader, router, view renderer, logger, dan helper.
4. Buat repository dan service beranda, termasuk perhitungan "Terakhir diperbarui".
5. Bangun layout publik, navigasi responsif, beranda, komponen status kosong, dan
   halaman error.
6. Pasang dependensi npm, build aset, dan optimalkan logo.
7. Jalankan migration, seed, pengujian helper, dan uji HTTP beranda.
8. Tulis README instalasi, operasional, dan catatan keamanan.

## 5. Kriteria selesai tahap ini

- Aplikasi berjalan di Laragon dan dapat diakses melalui `public/`.
- Koneksi database memakai PDO dan kredensial berada di `.env`.
- Header menampilkan logo dan nama resmi sesuai Pasal 2 huruf c angka 2.
- Navigasi dapat dipakai pada 360px, 768px, dan 1280px, termasuk dengan keyboard.
- Beranda mengambil berita, statistik, layanan, program, dan dokumen dari database.
- Semua keadaan kosong menampilkan "Data belum tersedia", bukan nol atau data palsu.
- Tanggal, angka, dan ukuran file memakai format Indonesia yang teruji.
- Halaman 404 dan 500 tersedia; detail teknis hanya masuk log.
- README menjelaskan instalasi lokal, migration, seed, dan build aset.

## 6. Status implementasi

Seluruh butir Tahap 1 pada dokumen ini sudah diterapkan. Verifikasi yang dijalankan:

| Pemeriksaan | Hasil |
|---|---|
| `php tests/run.php` | 10 lulus, 0 gagal |
| `php tests/http_check.php` | 6 lulus, 0 gagal |
| `npm run test:browser` | tidak ada overflow horizontal; menu seluler berfungsi pada 360px, 768px, dan 1280px |
| Lighthouse lokal beranda | Accessibility 100, Best Practices 100, SEO 100 |

Seed dasar mengisi 24 pengaturan dan 5 unit organisasi resmi.
Tidak ada berita, statistik, program, layanan, atau dokumen contoh.

Untuk pratinjau tampilan dengan data, tersedia seeder terpisah
`database/seed-dummy.php`. Seeder tersebut menandai seluruh konten contoh,
menampilkan spanduk pratinjau, dan dapat dibersihkan dengan
`php database/seed-dummy.php --clear` sebelum produksi.

Catatan: pemeriksaan Lighthouse dijalankan pada lingkungan lokal. Audit ulang wajib
dilakukan setelah konten dan komponen tahap berikutnya ditambahkan.
