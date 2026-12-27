# Rencana Implementasi Tahap 1 dan Catatan Tahap 2

Dokumen ini merangkum rencana kerja Tahap 1 (Fondasi dan Beranda Berbasis Database)
serta pelaksanaan Tahap 2 (Profil dan Publikasi) untuk website Cabang Dinas
Kehutanan Wilayah Kabupaten Bojonegoro. Sumber kebutuhan utama tetap
`docs/PRD-CDK-Bojonegoro.MD`.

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

Seluruh butir Tahap 1 pada dokumen ini sudah diterapkan. Verifikasi yang dijalankan
pada akhir Tahap 1:

| Pemeriksaan | Hasil |
|---|---|
| `php tests/run.php` | 10 lulus, 0 gagal |
| `php tests/http_check.php` | 6 lulus, 0 gagal |
| `npm run test:browser` | tidak ada overflow horizontal; menu seluler berfungsi pada 360px, 768px, dan 1280px |
| Lighthouse lokal beranda | Accessibility 100, Best Practices 100, SEO 100 |

Pada akhir Tahap 1, seed dasar mengisi 24 pengaturan dan 5 unit organisasi resmi.
Tidak ada berita, statistik, program, layanan, atau dokumen contoh.

Untuk pratinjau tampilan dengan data, tersedia seeder terpisah
`database/seed-dummy.php`. Seeder tersebut menandai seluruh konten contoh,
menampilkan spanduk pratinjau, dan dapat dibersihkan dengan
`php database/seed-dummy.php --clear` sebelum produksi.

Catatan: pemeriksaan Lighthouse dijalankan pada lingkungan lokal. Audit ulang wajib
dilakukan setelah konten dan komponen tahap berikutnya ditambahkan.

## 7. Tahap 2: Profil dan Publikasi

### 7.1 Ruang lingkup yang dikerjakan

- Route publik baru:
  - `GET /profil`;
  - `GET /publikasi` (daftar berita terbit);
  - `GET /publikasi/berita/{slug}` (detail berita terbit);
  - `GET /publikasi/dokumen` (daftar dokumen terbit);
  - `GET /publikasi/dokumen/{id}/unduh` (unduhan PDF aman).
- Navigasi `profil` dan `publikasi` diarahkan ke route sebenarnya; menu lain tetap
  berupa anchor beranda sampai halamannya dibangun.
- Halaman profil memuat sejarah singkat (dari pengaturan `profile_history`), kedudukan
  dan dasar hukum (Pasal 2 huruf c angka 2, Pasal 3 ayat (2), Pasal 16 ayat (1)),
  tugas dan fungsi (Pasal 12 ayat (1)–(2), Pasal 13 ayat (2)–(3)), struktur
  organisasi (Pasal 11 dan Lampiran Bagan Struktur), wilayah kerja, dan pimpinan.
- Struktur hanya memuat unit resmi pada `config/institution.php` →
  `official_unit_slugs`: Kepala Cabang Dinas, Subbagian Tata Usaha, Seksi
  Rehabilitasi Lahan dan Pemberdayaan Masyarakat, Seksi Tata Kelola dan Usaha
  Kehutanan, Kelompok Jabatan Fungsional, dan Jabatan Pelaksana.
- Daftar berita mendukung pencarian `q` (maks. 100 karakter), filter `kategori`, dan
  `page` secara bersamaan. Pencarian memakai `LIKE` dengan escape `%`, `_`, dan `!`.
  Pagination mempertahankan `q` dan `kategori`; halaman/nomor tidak valid dinormalkan.
- Berita draf, berita dengan `published_at` mendatang, slug tidak ada, dokumen draf,
  dokumen tanpa berkas, dokumen dengan path di luar `storage/documents/`, dan ID tidak
  valid menghasilkan 404 yang ramah (tanpa membuka path internal).
- Daftar dokumen menampilkan tanggal terbit dan tanggal unggah secara terpisah, ukuran
  berkas satu desimal MB (`format_ukuran_file()`), serta label “Berkas belum tersedia”
  bila `file_path` kosong.
- Unduhan dokumen memeriksa status `published`, memvalidasi path dengan
  `DocumentFileService::resolve()` (menolak path absolut, drive letter, `..`, NUL, dan
  berkas di luar direktori; memverifikasi hasil `realpath()`), memverifikasi MIME PDF,
  lalu mengirim `Content-Type: application/pdf`, `Content-Disposition: attachment`
  (nama ASCII dan `filename*`), `X-Content-Type-Options: nosniff`, dan
  `Content-Length`.
- Semua tanggal publik memakai `format_tanggal()` (tanggal absolut bahasa Indonesia);
  seluruh output database di-escape dengan `e()`.
- Pengaturan baru `profile_history` (nullable) ditambahkan melalui seeder; total seed
  dasar menjadi 25 pengaturan.
- Sesuai PRD (baris 10, 4.1.2, 9.4, PUB-09/PUB-10), nilai `head_name`, `head_nip`,
  `head_rank`, `working_area`, `address`, `phone`, `email`, `service_hours`, dan
  `map_url` pada seeder dasar diisi `NULL` dan baris DB yang sudah ada dikosongkan.
  Halaman publik menampilkan “Data belum tersedia” sampai pengelola mengisi data yang
  terverifikasi. Tautan media sosial tetap dipertahankan dari seeder awal.
- `ErrorController::notFound()` menerima `mixed` agar parameter array dari Router
  tidak memicu `TypeError` (sebelumnya berujung 500).

### 7.2 Data contoh dan pengujian

- `database/seed-dummy.php` kini mengisi 10 berita terbit dan 1 berita draf
  (`dummy-draf-belum-terbit`), 3 kategori, 4 statistik, 3 program, 4 layanan, dan
  4 dokumen tanpa berkas. Sepuluh berita terbit membuat pagination `/publikasi`
  terlihat (6 + 4).
- `tests/run.php` diperluas: helper `url_dengan_query()`, `halaman_valid()`,
  `paragraf_teks()`, `daftar_baris()`, keamanan path dan nama unduhan dokumen,
  unit resmi profil, serta pengaturan yang belum terverifikasi harus kosong.
- `tests/http_check.php` diperluas: halaman profil dan rujukan pasal, form
  pencarian/filter, pencarian, filter kategori, kombinasi filter + pagination,
  detail berita (escape, tanggal, sumber), 404 draf/mendatang/slug acak, daftar
  dokumen (tanggal terpisah, ukuran, label berkas), unduhan PDF nyata (status 200,
  header, isi sama), 404 dokumen tanpa berkas/draf/jalur luar/ID invalid, serta
  pemeriksaan kerangka aksesibilitas dan tidak adanya tautan admin. Fixture uji
  memakai awalan `uji-http-` / `UJI-HTTP/` dan dibersihkan di blok `finally`.
- `tests/responsive-check.mjs` memeriksa beranda, `/profil`, `/publikasi`,
  `/publikasi/dokumen`, dan satu halaman detail berita pada 360px, 768px, dan 1280px,
  termasuk overflow horizontal dan menu seluler.

### 7.3 Status verifikasi Tahap 2

| Pemeriksaan | Hasil |
|---|---|
| `php tests/run.php` | 17 lulus, 0 gagal |
| `php tests/http_check.php` | 21 lulus, 0 gagal |
| `npm run test:browser` | lulus untuk 5 halaman pada 360px, 768px, dan 1280px |

Catatan: Tahap 2 belum memiliki panel admin. Nilai pengaturan yang sudah diverifikasi
pengelola dapat diisi melalui database hingga panel admin Tahap 3 tersedia. Audit
Lighthouse perlu diulang setelah seluruh halaman Tahap 2 terisi konten resmi.
