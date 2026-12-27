# Website CDK Kehutanan Wilayah Kabupaten Bojonegoro

Website resmi **Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro, Dinas Kehutanan
Provinsi Jawa Timur**. Proyek ini dibangun dengan PHP native, MySQL/PDO, Apache,
Tailwind CSS, dan Alpine.js, tanpa framework PHP besar.

Dokumen kebutuhan utama ada di [`docs/PRD-CDK-Bojonegoro.MD`](docs/PRD-CDK-Bojonegoro.MD).
Rencana dan catatan Tahap 1, Tahap 2, serta Tahap 3 ada di
[`docs/IMPLEMENTATION-PLAN.md`](docs/IMPLEMENTATION-PLAN.md).

## Status implementasi

Tahap 1 (Fondasi dan Beranda Berbasis Database) mencakup:

- fondasi aplikasi, konfigurasi `.env`, PDO, router, view, logger, dan helper;
- skema database dasar untuk pengaturan, unit organisasi, kategori berita, berita,
  dokumen, statistik, program, dan layanan;
- seed identitas instansi serta lima unit organisasi sesuai Pergub Jawa Timur
  Nomor 44 Tahun 2025;
- layout publik, header resmi, navigasi responsif, footer, beranda berbasis database,
  halaman 404 dan 500;
- Tailwind CSS dan Alpine.js sebagai aset lokal;
- Chart.js sudah terpasang sebagai dependensi dan disalin ke `public/assets/vendor/`,
  tetapi belum dimuat pada halaman mana pun.

Tahap 2 (Profil dan Publikasi) mencakup:

- halaman profil kelembagaan: sejarah singkat, kedudukan dan dasar hukum, tugas dan
  fungsi, struktur organisasi, wilayah kerja, dan pimpinan;
- struktur organisasi hanya menampilkan unit resmi dari `config/institution.php`
  sesuai Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025;
- daftar berita terbit dengan pencarian, filter kategori, dan pagination yang dapat
  digunakan bersamaan;
- halaman detail berita dan daftar dokumen publik;
- unduhan dokumen PDF terkontrol melalui endpoint aplikasi: hanya dokumen
  berstatus `published` dengan berkas tersedia di `storage/documents/` yang dapat
  diunduh, memakai header `Content-Type` dan `Content-Disposition` yang aman;
- data yang belum diverifikasi (nama/NIP/pangkat pimpinan, wilayah kerja, alamat,
  telepon, email, jam layanan, dan sejarah singkat) sengaja dikosongkan dan
  ditampilkan sebagai **“Data belum tersedia”** sampai diisi pengelola.

Tahap 3 (Panel Admin dan Keamanan) mencakup:

- autentikasi admin dengan sesi terpisah (`cdk_admin_session`), cookie `HttpOnly`,
  `SameSite=Lax`, dan `Secure` saat HTTPS, regenerasi ID sesi setelah login, batas
  waktu idle 120 menit, serta logout yang menghapus sesi;
- pembatasan percobaan login gagal per kombinasi username dan IP dalam jendela waktu
  yang dapat dikonfigurasi, pesan gagal generik (termasuk untuk akun nonaktif dan
  pengguna yang tidak ada), serta pencatatan waktu dan alamat IP percobaan;
- dashboard admin yang menampilkan jumlah berita, dokumen, statistik, dan pesan
  kontak belum dibaca langsung dari database;
- CRUD berita dengan status draf/terbit, slug aman unik, pratinjau draf internal,
  alt text wajib untuk gambar informatif (atau penanda dekoratif), kewajiban sumber
  bagi berita luar wilayah, serta unggah gambar JPEG/PNG/WebP maksimal 5 MB yang
  diverifikasi dengan `finfo` dan disimpan dengan nama acak di `storage/uploads/images/`;
  gambar dilayani melalui `/media/images/{file}` dengan header aman dan cache immutable;
- CRUD kategori berita dengan slug unik, warna dari daftar teruji kontras, status
  aktif, urutan, dan kewajiban memindahkan berita sebelum kategori terpakai dihapus;
- CRUD dokumen dengan unggah PDF maksimal 10 MB yang diverifikasi dengan `finfo`,
  nama berkas acak di `storage/documents/`, metadata tanggal terbit dan tanggal unggah
  terpisah, serta unduhan aman melalui endpoint publik;
- CRUD statistik: draf boleh belum lengkap, sedangkan status terbit mewajibkan
  indikator, wilayah, periode, sumber, tanggal pembaruan, dan satuan bila nilai ada;
  nilai numerik menerima format koma Indonesia dan maksimal 4 angka desimal;
- pengelolaan akun admin khusus peran Super Admin (buat/ubah akun, reset kata sandi
  opsional, nonaktifkan tanpa menghapus, serta pencegahan menonaktifkan atau
  menurunkan peran diri sendiri/Super Admin aktif terakhir);
- seluruh formulir perubahan admin dilindungi CSRF, seluruh query memakai prepared
  statement, dan seluruh output database di-escape; konten berita disimpan sebagai
  teks biasa; halaman admin memakai `noindex, nofollow` dan tidak ada tautan admin
  pada navigasi atau halaman publik.

Fitur Tahap 4 (program, layanan, pesan kontak, pengaturan umum, grafik statistik, dan
modul pengelolaan lainnya) belum dibangun.

## Persyaratan

- Windows dengan Laragon (atau Apache + PHP + MySQL setara);
- PHP 8.1 atau lebih baru dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, dan
  `intl` (sangat disarankan; tersedia fallback tanggal Indonesia);
- MySQL 5.7+/8.0+ atau MariaDB yang kompatibel;
- Node.js 18+ dan npm untuk membangun aset;
- browser modern.

Proyek ini diuji pada PHP 8.3.6, MySQL 8.0.30, Node 24, dan Laragon di Windows.

## Struktur folder

```text
app/
  Controllers/    # Controller HTTP
  Core/           # Env, Config, Database, Router, View, Logger
  Helpers/        # escape, URL, tanggal, angka, ukuran file
  Repositories/   # Query database terpusat
  Services/       # Logika beranda, publikasi, autentikasi, CRUD admin, dan berkas unggahan
  Views/          # Layout publik/admin, partial, halaman, dan error
config/           # Konfigurasi aplikasi, database, navigasi, kelembagaan
database/
  migrations/     # Migration bernomor versi
  seeders/        # Data dasar resmi dan pengaturan teknis
docs/             # PRD dan rencana implementasi
public/           # Document root; berisi index.php dan aset
resources/css/    # Sumber Tailwind
routes/           # Definisi route
scripts/          # Skrip build/aset, bukan runtime publik
storage/
  documents/      # Berkas PDF terkontrol di luar document root
  logs/           # Log aplikasi
  sessions/       # Sesi panel admin
  uploads/images/ # Gambar berita dengan nama acak di luar document root
tests/            # Pengujian unit, HTTP, responsif, dan fixture akun admin
```

## Instalasi lokal di Laragon

1. **Siapkan berkas lingkungan.**

   ```powershell
   Copy-Item .env.example .env
   ```

   Sesuaikan `APP_URL` dan kredensial database pada `.env`. Contoh bawaan memakai
   MySQL lokal Laragon dengan pengguna `root` tanpa kata sandi. Jangan gunakan
   konfigurasi itu untuk produksi.

2. **Pasang dependensi frontend dan bangun aset.**

   ```powershell
   npm install
   npm run build
   ```

   Perintah build menghasilkan `public/assets/css/app.css`, menyalin Alpine.js, dan
   menyalin Chart.js. Chart.js belum dimuat oleh layout.

3. **Jalankan migration dan seed.**

   ```powershell
   php database/migrate.php
   php database/seed.php
   ```

   `database/migrate.php` membuat database `DB_DATABASE` jika belum ada, lalu
   menerapkan seluruh migration yang belum tercatat. `database/seed.php` mengisi
   pengaturan teknis, unit organisasi resmi, dan akun admin awal bila
   `ADMIN_USERNAME` dan `ADMIN_PASSWORD` diisi di `.env`. Seeder akun
   (`003_admin_user_seeder.php`) dilewati bila kedua variabel kosong, memvalidasi
   format username dan panjang kata sandi (minimal `ADMIN_PASSWORD_MIN_LENGTH`),
   serta tidak mengubah kata sandi akun yang sudah ada. Seeder tidak membuat berita,
   statistik, program, layanan, atau dokumen contoh.

   Contoh pengisian `.env` untuk membuat Super Admin pertama:

   ```dotenv
   ADMIN_USERNAME=admin.utama
   ADMIN_PASSWORD=kata-sandi-kuat-anda
   ADMIN_NAME="Administrator"
   ADMIN_ROLE=super_admin
   ```

   Setelah akun dibuat, kosongkan kembali `ADMIN_PASSWORD` di `.env`.

4. **Buka website.**

   Pilihan A — tanpa virtual host, memakai `.htaccess` root:

   - Jika Laragon memakai port 80: `http://localhost/website`
   - Jika Laragon memakai port 8000: `http://localhost:8000/website`
   - Pastikan `APP_URL` di `.env` sama dengan alamat yang dipakai.

   Pilihan B — virtual host dengan document root `public/` (disarankan):

   - Arahkan document root ke `D:\laragon\www\website\public`.
   - Gunakan `APP_URL=http://website.test` atau domain yang berlaku.
   - Dengan document root `public/`, folder internal tidak dapat diakses langsung.

   `.htaccess` root meneruskan permintaan ke `public/` dan memblokir akses langsung ke
   `app/`, `config/`, `database/`, `storage/`, `tests/`, dan berkas tersembunyi seperti
   `.env`. Apache harus mengizinkan `AllowOverride` untuk direktori proyek.

5. **Periksa hasil.**

   ```powershell
   php tests/run.php
   php tests/http_check.php
   npm run test:browser
   ```

## Halaman publik Tahap 2

| Route | Halaman |
|---|---|
| `GET /profil` | Profil kelembagaan, tugas dan fungsi, struktur, wilayah kerja, pimpinan |
| `GET /publikasi` | Daftar berita terbit dengan `q` (pencarian), `kategori`, dan `page` |
| `GET /publikasi/berita/{slug}` | Detail berita terbit; draf, berita mendatang, atau slug tidak ada → 404 |
| `GET /publikasi/dokumen` | Daftar dokumen terbit beserta tanggal terbit, tanggal unggah, dan ukuran berkas |
| `GET /publikasi/dokumen/{id}/unduh` | Unduhan PDF aman untuk dokumen terbit yang berkasnya tersedia |

Pagination berita mempertahankan `q` dan `kategori`; jumlah berita per halaman diatur
pada `config/app.php` bagian `publication` (bawaan 6 berita dan 10 dokumen). Unduhan
dokumen hanya dilayani bila status dokumen `published` dan berkas benar-benar ada di
`storage/documents/`. Bila berkas tidak tersedia atau berada di luar direktori
tersebut, pengguna menerima halaman 404 yang ramah tanpa path internal. Dokumen yang
belum memiliki berkas ditampilkan dengan label **“Berkas belum tersedia”**.

## Data contoh untuk pratinjau (khusus pengembangan)

Untuk melihat tampilan beranda dan halaman publik saat sudah berisi data, jalankan
seeder data contoh:

```powershell
php database/seed-dummy.php
```

Seeder ini mengisi 10 berita terbit, 1 berita draf, 4 statistik, 3 program,
4 layanan, dan 4 dokumen (tanpa berkas PDF nyata). Berita terbit cukup untuk
menampilkan pagination pada `/publikasi` (6 berita halaman pertama, 4 berita halaman
kedua), sedangkan berita draf dipakai untuk memastikan `/publikasi/berita/{slug}`
mengembalikan 404. Selama data contoh aktif, halaman publik menampilkan spanduk
**“Mode pratinjau pengembangan”** dan berita/statistik bersumber
“Data contoh pengembangan”. Data contoh bukan data resmi dan tidak boleh dipakai
sebagai capaian atau publikasi. Informasi kontak, pimpinan, dan wilayah kerja tidak
diubah oleh seeder ini.

Hapus seluruh data contoh dan kembalikan keadaan kosong dengan:

```powershell
php database/seed-dummy.php --clear
```

Seeder ini idempoten: menjalankannya ulang akan mengganti data contoh lama tanpa
menyentuh data lain. Data contoh tidak dibuat oleh `database/seed.php`, sehingga
instalasi baru tetap kosong kecuali perintah di atas dijalankan. **Jalankan
`--clear` sebelum peluncuran produksi.**

## Konfigurasi lingkungan

Variabel penting pada `.env`:

| Variabel | Keterangan |
|---|---|
| `APP_ENV` | `local` untuk pengembangan, `production` untuk produksi |
| `APP_DEBUG` | `true` hanya di lokal; wajib `false` di produksi |
| `APP_URL` | URL dasar tanpa garis miring akhir; harus sesuai alamat akses |
| `APP_TIMEZONE` | Default `Asia/Jakarta` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Koneksi MySQL/PDO |
| `UPLOAD_IMAGE_MAX_MB`, `UPLOAD_DOCUMENT_MAX_MB` | Batas yang disiapkan untuk tahap upload |

`.env` tidak boleh dimasukkan ke repositori. Berkas contoh hanya berisi nilai umum
tanpa kredensial produksi.

## Database dan konten

- Seluruh query aplikasi memakai PDO prepared statement.
- Status konten dibedakan menjadi `draft` dan `published`.
- Beranda hanya mengambil konten terbit. Berita juga harus memiliki
  `published_at` yang tidak melewati waktu sekarang.
- Nilai atau metadata yang kosong ditampilkan sebagai **“Data belum tersedia”**,
  bukan nol atau angka contoh.
- “Terakhir diperbarui” pada beranda dihitung dari `updated_at` konten terbit yang
  benar-benar ditampilkan. Jika tidak ada konten, label “Data belum tersedia” tampil.
- Nama resmi, nama instansi induk, dasar hukum, dan judul jabatan Kepala Cabang Dinas
  disimpan terkunci di `config/institution.php` serta diselaraskan oleh seeder.
- Lima unit organisasi di-seed dari Pergub 44/2025. Aplikasi tidak menyediakan
  penambahan unit baru dari antarmuka.
- Alamat, telepon, email, jam layanan, wilayah kerja, nama/NIP/pangkat kepala cabang
  dinas, sejarah singkat, serta tautan Instagram dan YouTube disimpan sebagai
  pengaturan database. Seeder dasar mengisi nilai yang belum terverifikasi dengan
  kosong (`NULL`) agar halaman publik menampilkan “Data belum tersedia” sesuai PRD;
  pengelola mengisinya setelah ada penetapan atau konfirmasi resmi.
- Berita draf, berita dengan `published_at` di masa depan, dan slug yang tidak ada
  tidak dapat diakses publik. Dokumen hanya dapat diunduh bila berstatus `published`
  dan berkasnya tersedia di `storage/documents/`.
- Seed dasar mengisi 25 pengaturan dan 5 unit organisasi resmi. Seeder tambahan
  `seed-dummy.php` menambahkan 1 pengaturan penanda pratinjau (`preview_notice`).
- Secara bawaan tidak ada berita, statistik, program, layanan, atau dokumen agar tidak
  ada data contoh yang tampak resmi. Data contoh hanya diisi melalui
  `database/seed-dummy.php` dan wajib dihapus sebelum produksi.

Menambah migration baru:

1. Buat berkas bernomor, misalnya `database/migrations/009_create_admin_users_table.php`.
2. Kembalikan array berisi pernyataan SQL.
3. Jalankan `php database/migrate.php`.

Migration bersifat maju (*forward-only*). Untuk rollback database, pulihkan backup.
Jangan mengubah migration yang sudah diterapkan pada lingkungan yang sudah berisi data.

## Aset dan build

```powershell
npm run build        # Tailwind + salin Alpine.js/Chart.js
npm run dev:css      # Tailwind dalam mode watch
```

- Sumber CSS: `resources/css/app.css`.
- Aset hasil build: `public/assets/css/app.css`.
- Alpine.js dan Chart.js disalin oleh `scripts/copy-vendor.mjs`.
- Chart.js **tidak** dimuat di layout. Muat hanya pada halaman statistik yang
  membutuhkan grafik, beserta tabel alternatif.
- Logo disiapkan dari aset resmi yang telah tersedia di lingkungan pengembangan
  melalui `scripts/prepare-logo.php`, lalu diperkecil. Hak penggunaan, versi resmi,
  dan pedoman identitas visual tetap perlu dikonfirmasi pengelola sebelum peluncuran.
- Hero belum memakai foto. Visual netral diberi label jujur “Visual sementara.
  Foto dokumentasi resmi belum tersedia.” Jangan menggantinya dengan foto stok.

## Pengujian

| Perintah | Cakupan |
|---|---|
| `php tests/run.php` | escape, label data kosong, tanggal, angka, ukuran file, ringkasan, kontras, router, helper URL/query/paragraf, keamanan path & nama unduhan dokumen, unit resmi profil, pengaturan belum terverifikasi, skema/seed |
| `php tests/http_check.php [URL]` | beranda, profil, pencarian/filter/pagination berita, detail berita & 404 draf, daftar dokumen, unduhan PDF aman (header & isi), 404 dokumen tanpa berkas/di luar folder, aksesibilitas dasar, proteksi `.env` dan folder internal |
| `npm run test:browser` | tidak ada overflow horizontal serta menu seluler pada 360px, 768px, dan 1280px untuk beranda, profil, publikasi, detail berita, dan dokumen |
| `npm test` | pengujian unit dan HTTP (server harus berjalan) |

`tests/http_check.php` menyisipkan fixture sementara (berita terbit/draf/mendatang,
kategori, dokumen, dan berkas PDF uji) lalu menghapusnya kembali di blok `finally`.
Fixture memakai awalan `uji-http-` / `UJI-HTTP/` sehingga tidak mengubah data asli.

`tests/responsive-check.mjs` memakai Chrome/Edge yang sudah terpasang. Atur
`CHROME_PATH` bila lokasi browser berbeda. Tangkapan layar hasil uji disimpan di
`storage/logs/`.

Audit Lighthouse lokal pada beranda menghasilkan skor 100 untuk Accessibility,
Best Practices, dan SEO saat implementasi ini diperiksa. Jalankan ulang audit setelah
perubahan UI atau konten.

## Keamanan

- Document root produksi wajib diarahkan ke `public/`, bukan ke akar proyek.
- `.env` berada di luar document root dan juga diblokir oleh aturan Apache.
- Folder `storage/` berada di luar document root dan tidak boleh mengeksekusi skrip.
- `APP_DEBUG=false` di produksi agar detail error tidak tampil ke publik; detail tetap
  masuk ke `storage/logs/app-YYYY-MM-DD.log`.
- Seluruh output dari database di-escape dengan `e()` sesuai konteks HTML.
- Gunakan HTTPS di produksi.
- Sampai Tahap 2 belum ada login, sesi admin, formulir publik, atau upload. Aturan
  CSRF, pembatasan percobaan login, validasi MIME, dan nama file acak harus diterapkan
  saat fitur tersebut dibangun pada tahap berikutnya.
- Endpoint unduhan dokumen memeriksa status `published`, membatasi path di dalam
  `storage/documents/` (menolak path absolut, `..`, dan symlink yang keluar folder),
  memverifikasi berkas PDF, serta mengirim `Content-Type: application/pdf`,
  `Content-Disposition: attachment`, `X-Content-Type-Options: nosniff`, dan
  `Content-Length`.
- Jangan memakai kredensial pengembangan pada produksi.

## Deployment produksi (ringkas)

1. Salin proyek dan jalankan `npm ci && npm run build` (atau unggah aset hasil build).
2. Buat `.env` produksi dengan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`
   HTTPS, dan kredensial database produksi.
3. Arahkan document root Apache ke `public/`.
4. Pastikan `storage/logs`, `storage/uploads`, dan `storage/documents` dapat ditulis
   oleh proses PHP, tetapi tidak dapat diakses langsung dari web.
5. Jalankan `php database/migrate.php` dan `php database/seed.php`.
6. Aktifkan HTTPS, uji halaman 404/500, dan jalankan pemeriksaan HTTP.
7. Nonaktifkan indeks direktori dan pastikan `.env` tidak dapat diakses.

## Backup dan rollback

Backup rutin:

```powershell
mysqldump -u <pengguna> -p cdk_bojonegoro_website > backup-db.sql
```

Cadangkan juga `storage/uploads/` dan `storage/documents/`. Simpan backup di lokasi
terpisah dengan akses terbatas.

Rollback kode dilakukan dengan mengembalikan folder rilis sebelumnya. Migration tidak
memiliki langkah `down`; untuk rollback data, pulihkan backup database yang sesuai.
Uji prosedur ini di lingkungan staging sebelum produksi.

## Catatan tahap berikutnya

- Halaman program, layanan, statistik, dan kontak akan menggantikan tautan jangkar
  pada navigasi. Tautan `profil` dan `publikasi` sudah memakai route Tahap 2.
- Panel admin, autentikasi, CRUD, dan upload dokumen terkontrol mengikuti Tahap 3
  PRD. Sampai panel admin tersedia, nilai pengaturan diverifikasi dan diisi melalui
  database atau seeder baru.
- Berkas dokumen yang diunggah nantinya wajib disimpan di `storage/documents/`
  dengan nama acak, dan path relatifnya dicatat pada kolom `documents.file_path`.
- Chart.js dimuat hanya di halaman statistik dan selalu disertai tabel alternatif.
- Semua konten baru wajib memakai unit organisasi resmi dan rujukan pasal yang sesuai
  Pergub 44/2025.
