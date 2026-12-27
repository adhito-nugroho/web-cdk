Product Requirements Document (PRD)
Pembangunan Ulang Website Resmi Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro
Instansi: Dinas Kehutanan Provinsi Jawa Timur
Nama resmi unit: Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro
Versi dokumen: 1.0
Status: Draf untuk validasi pengelola
Target pengembang: Satu pengembang
Stack: PHP native, MySQL/PDO, Tailwind CSS, Alpine.js, Chart.js

Catatan validasi: Alamat kantor, kontak resmi, nama pimpinan, dan daftar kabupaten/kota dalam wilayah kerja belum diberikan. Seluruh bagian tersebut harus ditampilkan sebagai “Data belum tersedia” sampai diverifikasi oleh pengelola dan disetujui pihak berwenang.

1. Ringkasan
Website ini akan menjadi kanal informasi publik resmi Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro. Website dibangun ulang untuk:

memperjelas identitas resmi instansi;
menampilkan kedudukan, tugas, fungsi, dan struktur organisasi berdasarkan Peraturan Gubernur Jawa Timur Nomor 44 Tahun 2025;
menyediakan informasi layanan dan program kehutanan dengan bahasa yang mudah dipahami;
menyajikan statistik yang selalu memiliki periode dan sumber;
memudahkan publik menemukan berita, pengumuman, dan dokumen;
menyediakan panel admin sederhana agar pengelola dapat memperbarui konten tanpa mengubah kode.
Solusi dirancang untuk satu pengembang tanpa tim IT khusus. Arsitektur harus sederhana, menggunakan server-rendered PHP, sedikit dependensi JavaScript, dan proses deployment yang dapat dijalankan pada lingkungan Apache, PHP, dan MySQL.

Website terdiri atas dua area:

Area publik: beranda, profil, program, layanan, statistik, publikasi, dan kontak.
Panel admin /admin: pengelolaan berita, dokumen, statistik, program, layanan, pesan kontak, serta pengaturan umum.
Nama yang digunakan pada identitas utama website adalah:

Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro

Nama tersebut sesuai Pasal 2 huruf c angka 2 Pergub Jawa Timur Nomor 44 Tahun 2025.

2. Latar Belakang
2.1 Kondisi dan kebutuhan
Website yang sudah ada perlu dibangun ulang agar:

lebih kredibel sebagai website instansi pemerintah;
memuat struktur organisasi yang sesuai ketentuan terbaru;
mudah diperbarui oleh pengelola nonteknis;
tidak bergantung pada pengeditan HTML;
menyajikan sumber dan periode untuk setiap statistik;
responsif dan dapat diakses melalui perangkat seluler;
memiliki pengamanan dasar yang memadai;
dapat dipelihara oleh satu pengembang.
Pengunjung utama website meliputi:

masyarakat umum;
Kelompok Tani Hutan atau KTH;
Lembaga Masyarakat Desa Hutan atau LMDH;
kelompok pengelola perhutanan sosial;
pelaku dan mitra usaha kehutanan;
media;
pegawai instansi.
2.2 Dasar hukum
Dasar hukum utama website adalah:

Peraturan Gubernur Jawa Timur Nomor 44 Tahun 2025 tentang Nomenklatur, Kedudukan, Susunan Organisasi, Uraian Tugas dan Fungsi serta Tata Kerja Cabang Dinas, ditetapkan pada 31 Desember 2025 dan diundangkan dalam Berita Daerah Provinsi Jawa Timur Tahun 2025 Nomor 44 Seri E.

Peraturan tersebut mencabut Peraturan Gubernur Nomor 48 Tahun 2018. Aturan yang telah dicabut tidak boleh ditampilkan sebagai dasar hukum yang masih berlaku dan tidak boleh digunakan untuk membentuk struktur website.

2.3 Nama dan kedudukan
Nama resmi unit adalah Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro sesuai Pasal 2 huruf c angka 2 Pergub 44/2025.

Cabang Dinas berkedudukan di bawah dan bertanggung jawab kepada Kepala Dinas Kehutanan Provinsi Jawa Timur sesuai Pasal 3 ayat (2) Pergub 44/2025.

Cabang Dinas dipimpin oleh Kepala Cabang Dinas yang setara jabatan eselon III.b dan jabatan administrator sesuai Pasal 16 ayat (1) Pergub 44/2025.

Nama pejabat yang sedang menjabat belum tersedia dan harus ditampilkan sebagai “Data belum tersedia” sampai diperoleh konfirmasi resmi.

2.4 Struktur organisasi resmi
Struktur organisasi yang boleh ditampilkan terdiri atas:

Kepala Cabang Dinas;
Subbagian Tata Usaha, yang membawahkan kelompok jabatan fungsional dan pelaksana;
Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat;
Seksi Tata Kelola dan Usaha Kehutanan;
Kelompok jabatan fungsional dan jabatan pelaksana.
Struktur tersebut mengacu pada Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025.

Website tidak boleh menambahkan bidang, seksi, jabatan, atau unit lain yang tidak tercantum dalam Pergub 44/2025.

2.5 Tugas Cabang Dinas
Cabang Dinas bertugas membantu Kepala Dinas Kehutanan melaksanakan sebagian urusan pemerintahan yang menjadi kewenangan provinsi di wilayah kerjanya sesuai Pasal 12 ayat (1) Pergub 44/2025.

2.6 Fungsi yang relevan untuk publik
Fungsi yang dapat disajikan pada website meliputi:

pelayanan, pemantauan, penilaian, dan pengawasan administrasi dalam urusan bidang kehutanan;
pembinaan dan pengembangan hutan hak;
pelaksanaan rehabilitasi di luar kawasan hutan negara;
pembinaan kegiatan konservasi tanah dan air;
pembinaan pemanfaatan dan pengolahan hasil hutan;
pendampingan sertifikasi hutan hak dan industri primer hasil hutan kayu;
penyuluhan dan pemberdayaan masyarakat di bidang kehutanan;
pelaksanaan dan pembinaan program perhutanan sosial;
pembinaan aneka usaha kehutanan;
ketatausahaan dan pelayanan masyarakat.
Seluruh fungsi tersebut mengacu pada Pasal 12 ayat (2) Pergub 44/2025.

2.7 Tugas seksi
A. Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat
Informasi program pada seksi ini hanya boleh mengacu pada tugas berikut:

rehabilitasi di luar kawasan hutan negara;
pemberdayaan, pengembangan, dan penguatan kelompok tani hutan rakyat, LMDH, dan kelompok pengelola perhutanan sosial;
penyuluhan dan pemberdayaan masyarakat;
pembinaan pengelolaan kawasan ekosistem esensial di luar kawasan hutan negara;
pembinaan generasi muda pecinta alam dan kader konservasi alam;
pembinaan kegiatan konservasi tanah dan air;
pembinaan dan pengembangan hutan hak.
Daftar tersebut mengacu pada Pasal 13 ayat (2) Pergub 44/2025.

B. Seksi Tata Kelola dan Usaha Kehutanan
Informasi layanan dan program pada seksi ini hanya boleh mengacu pada tugas berikut:

penyusunan perencanaan kegiatan;
pendampingan perizinan industri primer hasil hutan;
pendampingan sertifikasi hutan hak dan industri primer hasil hutan kayu;
pembinaan dan pengendalian pemanfaatan tumbuhan dan satwa liar tidak dilindungi;
pembinaan dan pengembangan aneka usaha kehutanan;
monitoring dan evaluasi rencana teknik tahunan di hutan produksi;
monitoring produksi hasil hutan hak dan hutan negara;
monitoring industri hasil hutan;
monitoring perlindungan hutan.
Daftar tersebut mengacu pada Pasal 13 ayat (3) Pergub 44/2025.

3. Tujuan dan Metrik
3.1 Tujuan produk
Menjadi sumber informasi resmi dan terpercaya tentang Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro.
Menampilkan struktur, tugas, dan fungsi sesuai Pergub 44/2025.
Menyajikan statistik dengan periode, wilayah, satuan, dan sumber yang jelas.
Memudahkan masyarakat menemukan program, layanan, dokumen, berita, dan kontak.
Memungkinkan pengelola memperbarui konten tanpa mengedit kode.
Mengurangi risiko tampilnya informasi lama yang tidak sesuai dengan Pergub 44/2025.
Menyediakan website yang aman, responsif, aksesibel, dan mudah dipelihara oleh satu pengembang.
3.2 Metrik keberhasilan
[BA] berarti metrik memerlukan data awal/baseline dari pengelola sebelum target final disepakati.

ID	Metrik	Target awal	Cara ukur	Kebutuhan baseline
M-01	Waktu muat halaman publik utama	Di bawah 3 detik	Pengujian beranda, berita, dan statistik pada koneksi standar	Tidak
M-02	Skor aksesibilitas otomatis	Minimal 90 pada Lighthouse Accessibility	Pengujian halaman utama dan template detail	Tidak
M-03	Kepatuhan WCAG	Tidak ada masalah kritis WCAG 2.1 AA pada pemeriksaan manual dasar	Audit keyboard, label, kontras, fokus, dan alt text	Tidak
M-04	Responsif	Tidak ada overflow horizontal pada 360px, 768px, dan 1280px	Pengujian browser	Tidak
M-05	Frekuensi pembaruan konten	Minimal satu pembaruan konten publik setiap bulan	Log updated_at konten terbit	Ya [BA]
M-06	Berita terbit	Target awal minimal dua berita per bulan, setelah kapasitas pengelola disetujui	Jumlah berita berstatus terbit per bulan	Ya [BA]
M-07	Kelengkapan metadata statistik	100% statistik terbit memiliki periode, sumber, satuan, dan tanggal pembaruan	Validasi database/admin	Tidak
M-08	Kelengkapan dokumen	100% dokumen terbit memiliki tanggal terbit, tanggal unggah, jenis, dan ukuran file	Validasi database/admin	Tidak
M-09	Keberhasilan pencarian berita	Hasil atau status kosong ditampilkan tanpa error untuk seluruh kata kunci valid	Pengujian fungsional	Tidak
M-10	Waktu publikasi berita oleh admin	Maksimal 15 menit untuk berita yang materi dan gambarnya sudah siap	Uji tugas admin	Ya [BA]
M-11	Waktu pembaruan statistik	Maksimal 10 menit per satu data statistik	Uji tugas admin	Ya [BA]
M-12	Ketersediaan informasi kontak	Seluruh data resmi tampil atau diberi label “Data belum tersedia”	Audit halaman kontak	Ya [BA]
M-13	Kesalahan server	Tidak ada error HTTP 500 dalam skenario uji penerimaan	Log aplikasi dan pengujian	Tidak
M-14	Keberhasilan formulir kontak	Pesan valid tersimpan dan pesan tidak valid ditolak dengan penjelasan	Pengujian fungsional	Tidak
M-15	Konten yang memakai struktur lama	Nol konten terbit yang bertentangan dengan Pergub 44/2025	Audit substansi	Ya [BA]
Target jumlah berita dapat disesuaikan setelah kapasitas pengelola diketahui. Target bukan klaim tentang kondisi saat ini.

4. Ruang Lingkup
4.1 Ruang lingkup halaman publik
4.1.1 Beranda
Beranda memuat:

header dengan logo Pemerintah Provinsi Jawa Timur;
nama resmi Cabang Dinas;
navigasi publik;
hero dengan foto dokumentasi asli;
ringkasan identitas dan tugas;
angka statistik utama;
layanan singkat;
program prioritas;
berita terbaru;
dokumen penting;
informasi “Terakhir diperbarui”;
footer dengan kontak dan tautan utama.
Semua angka, berita, program, layanan, dan dokumen diambil dari database.

Jika foto dokumentasi belum tersedia, gunakan area visual netral dengan label internal placeholder, bukan foto stok yang seolah-olah merupakan dokumentasi resmi.

4.1.2 Profil
Halaman profil memuat:

sejarah singkat yang telah diverifikasi;
kedudukan dan dasar hukum;
tugas dan fungsi;
struktur organisasi;
wilayah kerja;
informasi pimpinan jika telah disetujui untuk ditampilkan.
Kedudukan mengacu pada Pasal 3 ayat (2), tugas dan fungsi pada Pasal 12, struktur organisasi pada Pasal 11 dan Lampiran Bagan Struktur, serta kedudukan Kepala Cabang Dinas pada Pasal 16 ayat (1) Pergub 44/2025.

Daftar kabupaten/kota dalam wilayah kerja dan nama pimpinan ditampilkan sebagai “Data belum tersedia” sampai ada penetapan atau konfirmasi resmi.

4.1.3 Program
Program yang dapat ditampilkan meliputi:

Perhutanan Sosial;
Rehabilitasi di Luar Kawasan Hutan Negara;
Pemberdayaan KTH, LMDH, dan Kelompok Pengelola Perhutanan Sosial;
Penyuluhan Kehutanan;
Pembinaan Hutan Hak;
Konservasi Tanah dan Air;
kegiatan penghijauan apabila secara substansi telah diverifikasi sebagai bagian pelaksanaan rehabilitasi atau konservasi, bukan sebagai unit/fungsi organisasi baru.
Program-program tersebut ditempatkan di bawah tanggung jawab Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat sesuai Pasal 13 ayat (2) Pergub 44/2025.

4.1.4 Layanan
Layanan publik meliputi:

pendampingan perizinan industri primer hasil hutan;
pendampingan sertifikasi industri primer hasil hutan kayu;
pendampingan sertifikasi hutan hak;
pemantauan dan pelayanan administrasi kehutanan;
pengaduan dan pelayanan masyarakat.
Pendampingan perizinan dan sertifikasi yang terkait industri primer serta sertifikasi hutan hak mengacu pada Pasal 13 ayat (3) Pergub 44/2025. Pelayanan administrasi dan pelayanan masyarakat mengacu pada Pasal 12 ayat (2) Pergub 44/2025.

Setiap layanan minimal memuat:

nama layanan;
penjelasan singkat;
sasaran pengguna;
syarat;
alur;
unit/seksi penanggung jawab;
cara memperoleh layanan;
catatan jika data belum tersedia.
Website tidak boleh menyatakan bahwa suatu layanan menghasilkan izin apabila kewenangannya hanya berupa pendampingan.

4.1.5 Statistik
Halaman statistik memuat:

indikator;
nilai;
satuan;
wilayah;
periode;
sumber;
tanggal pembaruan;
grafik;
tabel sebagai alternatif grafik;
informasi “Terakhir diperbarui”.
Jika nilai atau metadata belum tersedia, tampilkan “Data belum tersedia” dan jangan mengisi dengan angka contoh yang terlihat resmi.

4.1.6 Publikasi
Publikasi terdiri atas:

daftar berita;
pencarian sederhana;
filter kategori;
pagination;
detail berita;
daftar dokumen;
unduh dokumen PDF;
pengumuman melalui kategori atau jenis publikasi yang sesuai.
4.1.7 Kontak
Halaman kontak memuat:

alamat;
telepon;
email;
jam layanan;
peta sederhana;
formulir pesan.
Sebelum diverifikasi, alamat, telepon, email, dan jam layanan harus ditampilkan sebagai “Data belum tersedia”.

4.2 Ruang lingkup panel admin
Panel /admin meliputi:

login dan logout;
dashboard ringkas;
CRUD berita;
CRUD kategori berita;
CRUD dokumen;
CRUD statistik;
CRUD program;
CRUD layanan;
membaca dan menandai pesan kontak;
mengubah pengaturan umum;
pengelolaan akun admin oleh super admin apabila peran tersebut diaktifkan.
Tidak ada tautan admin pada navigasi publik.

4.3 Di luar ruang lingkup tahap ini
mode gelap;
multibahasa penuh;
chatbot atau integrasi WhatsApp;
sistem pembayaran;
pengajuan perizinan end-to-end;
disposisi pengaduan kompleks;
migrasi otomatis dari website lama;
aplikasi seluler;
single sign-on;
API publik;
analitik lanjutan;
workflow persetujuan berita bertingkat, kecuali kemudian ditetapkan sebagai kebutuhan wajib.
Struktur kode sebaiknya disiapkan agar label antarmuka dapat dipisahkan dari logika untuk mendukung multibahasa pada tahap berikutnya.

5. Pengguna dan Peran
Peran	Hak utama	Batasan
Pengunjung publik	Membaca profil, program, layanan, statistik, dan berita; mencari berita; mengunduh dokumen; mengirim pesan	Tidak dapat mengakses panel admin atau mengubah data
Admin/pengelola konten	Login; mengelola berita, kategori, dokumen, statistik, program, layanan, pesan kontak, dan pengaturan sesuai hak akses	Tidak mengelola akun admin kecuali diberi peran super admin
Super admin — opsional	Seluruh hak admin serta membuat, menonaktifkan, dan mengubah peran akun admin	Hanya diaktifkan jika terdapat lebih dari satu akun atau kebutuhan pemisahan kewenangan
Pejabat/pemeriksa substansi — proses di luar sistem	Memeriksa kebenaran substansi sebelum publikasi	Tidak harus memiliki akun pada tahap awal
Untuk menjaga kesederhanaan, tahap awal dapat memakai dua level teknis:

admin;
super_admin, jika benar-benar diperlukan.
Mekanisme persetujuan substansi dapat dilakukan di luar sistem sebelum admin menekan tombol Terbitkan.

6. Alur Pengguna
6.1 Pengunjung mencari layanan
Pengunjung membuka beranda.
Pengunjung memilih menu Layanan atau kartu layanan singkat.
Sistem menampilkan daftar layanan yang berstatus terbit.
Pengunjung memilih satu layanan.
Sistem menampilkan deskripsi, sasaran, syarat, alur, dan seksi penanggung jawab.
Jika informasi belum lengkap, sistem menampilkan “Data belum tersedia” pada bagian terkait.
Pengunjung dapat menuju halaman kontak untuk meminta informasi lanjutan.
6.2 Pengunjung membaca dan mengunduh dokumen
Pengunjung membuka menu Publikasi lalu memilih tab atau bagian Dokumen.
Sistem menampilkan judul, jenis, nomor jika tersedia, tanggal terbit, tanggal unggah, dan ukuran file.
Pengunjung memilih satu dokumen.
Sistem memeriksa bahwa dokumen berstatus terbit dan file tersedia.
Sistem mengirim file melalui endpoint unduhan yang aman.
Jika file tidak tersedia, sistem menampilkan pesan yang jelas tanpa membuka lokasi penyimpanan internal.
6.3 Pengunjung mengirim pesan
Pengunjung membuka halaman Kontak.
Pengunjung mengisi nama, email, dan isi pesan.
Sistem memvalidasi input dan token CSRF.
Jika input tidak valid, sistem menampilkan kesalahan pada kolom terkait.
Jika valid, sistem menyimpan pesan dengan status belum dibaca.
Sistem menampilkan konfirmasi bahwa pesan telah diterima tanpa menjanjikan waktu respons yang belum ditetapkan.
Admin membaca dan menandai pesan melalui panel admin.
6.4 Pengunjung memahami struktur dan tugas CDK
Pengunjung membuka menu Profil.
Pengunjung membaca nama resmi dan kedudukan Cabang Dinas.
Sistem menampilkan dasar hukum Pergub 44/2025.
Sistem menampilkan tugas dan fungsi sesuai Pasal 12 Pergub 44/2025.
Sistem menampilkan bagan struktur sesuai Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025.
Pengunjung dapat memilih unit organisasi untuk membaca ringkasan tugasnya.
Jika nama pimpinan atau wilayah kerja belum terverifikasi, sistem menampilkan “Data belum tersedia”.
6.5 Admin menerbitkan berita baru
Admin membuka /admin/login.
Admin memasukkan username dan kata sandi.
Sistem memverifikasi akun, status aktif, batas percobaan login, dan kata sandi.
Setelah berhasil, sistem meregenerasi ID sesi.
Admin membuka menu Berita dan memilih Tambah Berita.
Admin mengisi judul, kategori, ringkasan, isi, gambar, dan tanggal terbit.
Sistem memvalidasi kolom, panjang judul, gambar, dan token CSRF.
Admin menyimpan sebagai draf atau memilih status terbit.
Sistem membuat slug unik dan menyimpan data.
Berita berstatus terbit muncul pada halaman publik sesuai tanggal terbit.
Sistem menampilkan tanggal absolut, bukan tanggal relatif.
6.6 Admin memperbarui statistik
Admin login dan membuka menu Statistik.
Admin memilih data yang ada atau membuat statistik baru.
Admin mengisi wilayah, indikator, nilai, satuan, periode, sumber, dan tanggal pembaruan.
Sistem menolak penyimpanan sebagai data terbit jika metadata wajib belum lengkap.
Admin menyimpan perubahan.
Sistem memperbarui grafik dan tabel publik.
Sistem menghitung ulang informasi “Terakhir diperbarui” berdasarkan tanggal pembaruan statistik terbaru yang terbit.
7. Persyaratan Fungsional
7.1 Fitur publik
ID	Nama	Deskripsi	Aktor	Kriteria penerimaan Given/When/Then	Prioritas
PUB-01	Header identitas resmi	Menampilkan logo Jawa Timur dan nama resmi Cabang Dinas	Publik	Given halaman publik dibuka, When header tampil, Then logo memiliki alt text dan nama “Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro” terbaca jelas sesuai Pasal 2 huruf c angka 2 Pergub 44/2025	Must
PUB-02	Navigasi publik	Navigasi maksimal satu tingkat dropdown dan tanpa menu admin	Publik	Given pengunjung memakai desktop atau seluler, When navigasi dibuka, Then seluruh menu publik dapat diakses dengan mouse dan keyboard serta tidak terdapat tautan admin	Must
PUB-03	Beranda berbasis database	Berita, statistik, layanan, program, dan dokumen beranda berasal dari database	Publik	Given konten berstatus terbit tersedia, When beranda dibuka, Then sistem menampilkan data terbaru dari database dan tidak memakai data konten yang ditulis langsung di template	Must
PUB-04	Hero dokumentasi	Hero memakai dokumentasi asli yang disetujui	Publik	Given foto resmi tersedia, When beranda dibuka, Then foto tampil dengan alt text; Given foto belum tersedia, Then sistem memakai visual netral dan tidak memakai foto stok seolah dokumentasi resmi	Must
PUB-05	Statistik utama	Menampilkan angka utama beserta periode dan sumber	Publik	Given statistik utama tersedia, When kartu tampil, Then nilai, satuan, periode, dan sumber terbaca; Given data kosong, Then tampil “Data belum tersedia”	Must
PUB-06	Terakhir diperbarui beranda	Menampilkan tanggal pembaruan konten publik terbaru	Publik	Given terdapat konten terbit, When beranda dibuka, Then tampil tanggal absolut pembaruan terbaru; Given tidak ada data, Then tampil “Data belum tersedia”	Must
PUB-07	Profil dan dasar hukum	Menampilkan kedudukan, dasar hukum, tugas, dan fungsi	Publik	Given halaman profil dibuka, When bagian kelembagaan tampil, Then kedudukan merujuk Pasal 3 ayat (2), tugas/fungsi merujuk Pasal 12, dan tidak menggunakan aturan yang telah dicabut sebagai dasar aktif	Must
PUB-08	Struktur organisasi	Menampilkan struktur sesuai Pergub	Publik	Given halaman struktur dibuka, When bagan tampil, Then hanya ada Kepala Cabang Dinas, Subbagian Tata Usaha, dua seksi resmi, serta kelompok jabatan fungsional dan jabatan pelaksana sesuai Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025	Must
PUB-09	Wilayah kerja	Menampilkan wilayah kerja yang terverifikasi	Publik	Given daftar wilayah belum diverifikasi, When bagian wilayah kerja dibuka, Then tampil “Data belum tersedia”; Given data disahkan, Then hanya data tersebut yang tampil	Must
PUB-10	Informasi pimpinan	Menampilkan nama dan jabatan jika tersedia	Publik	Given nama pimpinan belum disetujui, When profil dibuka, Then tampil “Data belum tersedia”; Given disetujui, Then jabatan ditampilkan sesuai ketentuan Kepala Cabang Dinas pada Pasal 16 ayat (1) Pergub 44/2025	Must
PUB-11	Daftar program	Menampilkan program terbit dari database	Publik	Given program berstatus terbit, When halaman program dibuka, Then program tampil menurut urutan yang ditetapkan admin	Must
PUB-12	Penanggung jawab program	Mengaitkan program dengan unit resmi	Publik	Given program terkait rehabilitasi, perhutanan sosial, KTH/LMDH, penyuluhan, konservasi tanah dan air, atau hutan hak, When detail program dibuka, Then penanggung jawab menggunakan nama “Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat” sesuai Pasal 13 ayat (2) Pergub 44/2025	Must
PUB-13	Daftar layanan	Menampilkan layanan dengan bahasa sederhana	Publik	Given layanan berstatus terbit, When halaman layanan dibuka, Then nama, deskripsi, syarat, alur, dan penanggung jawab tampil tanpa jargon yang tidak dijelaskan	Must
PUB-14	Batas kewenangan layanan	Tidak mengubah pendampingan menjadi penerbitan izin	Publik	Given layanan terkait industri primer hasil hutan, When detail tampil, Then istilah yang digunakan adalah pendampingan perizinan/sertifikasi sesuai Pasal 13 ayat (3), bukan klaim bahwa Cabang Dinas menerbitkan izin	Must
PUB-15	Statistik lengkap	Menampilkan statistik berdasarkan wilayah dan periode	Publik	Given statistik tersedia, When halaman statistik dibuka, Then setiap nilai memiliki indikator, wilayah, satuan, periode, sumber, dan tanggal pembaruan	Must
PUB-16	Format angka Indonesia	Memformat nilai statistik sesuai format Indonesia	Publik	Given nilai 1234.5, When ditampilkan, Then format yang tampil adalah “1.234,5” sesuai jumlah desimal yang ditetapkan	Must
PUB-17	Grafik dan tabel	Grafik Chart.js memiliki tabel data alternatif	Publik	Given statistik tersedia, When grafik tampil, Then data yang sama tersedia dalam tabel yang dapat dibaca tanpa mengandalkan warna	Must
PUB-18	Terakhir diperbarui statistik	Menampilkan tanggal pembaruan statistik terbaru	Publik	Given statistik terbit tersedia, When halaman statistik dibuka, Then tanggal absolut terbaru ditampilkan; jika kosong tampil “Data belum tersedia”	Must
PUB-19	Daftar berita	Menampilkan berita terbit dan pagination	Publik	Given jumlah berita melebihi batas per halaman, When daftar dibuka, Then berita dibagi dalam halaman dan navigasi pagination dapat digunakan	Must
PUB-20	Pencarian berita	Mencari judul dan ringkasan secara sederhana	Publik	Given kata kunci dimasukkan, When pencarian dijalankan, Then hasil yang relevan ditampilkan; jika tidak ada hasil, tampil pesan kosong yang jelas	Must
PUB-21	Filter kategori	Memfilter berita berdasarkan kategori	Publik	Given kategori dipilih, When filter diterapkan, Then hanya berita terbit pada kategori itu yang tampil dan pagination mempertahankan filter	Must
PUB-22	Detail berita	Menampilkan isi berita, kategori, gambar, dan tanggal	Publik	Given slug berita terbit valid, When URL dibuka, Then detail tampil; Given berita draf atau slug tidak ada, Then sistem mengembalikan halaman 404	Must
PUB-23	Format tanggal absolut	Seluruh tanggal publik memakai format absolut Indonesia	Publik	Given tanggal 2026-02-16, When ditampilkan, Then tampil “Senin, 16 Februari 2026” dan tidak menggunakan “hari ini”, “kemarin”, atau bentuk relatif	Must
PUB-24	Kartu berita	Gambar 16:9, tanggal, kategori, judul, dan ringkasan	Publik	Given kartu berita tampil, When diperiksa, Then gambar memakai rasio 16:9, tanggal berada di atas judul, judul maksimal 80 karakter untuk input, dan ringkasan dipotong pada akhir kalimat jika memungkinkan	Should
PUB-25	Sumber berita luar wilayah	Memberi label sumber yang jelas	Publik	Given berita berasal dari luar wilayah kerja, When akan diterbitkan, Then sumber wajib diisi dan ditampilkan; jika tidak, berita tidak boleh diterbitkan	Must
PUB-26	Daftar dokumen	Menampilkan metadata dokumen	Publik	Given dokumen terbit tersedia, When daftar dibuka, Then judul, jenis, nomor jika ada, tanggal terbit, tanggal unggah, dan ukuran file tampil terpisah	Must
PUB-27	Ukuran dokumen	Menampilkan ukuran dalam MB satu desimal	Publik	Given file berukuran sesuai hasil perhitungan 3,6 MB, When metadata tampil, Then ukuran ditulis “3,6 MB”	Must
PUB-28	Unduh dokumen aman	Mengunduh file tanpa membuka jalur penyimpanan	Publik	Given dokumen terbit dan file tersedia, When tombol unduh dipilih, Then file dikirim dengan header yang benar melalui pengendali unduhan	Must
PUB-29	Kontak resmi	Menampilkan kontak terverifikasi	Publik	Given kontak belum tersedia, When halaman kontak dibuka, Then setiap data kosong tampil “Data belum tersedia” dan tidak diganti data contoh	Must
PUB-30	Formulir kontak	Menyimpan pesan dengan validasi dan CSRF	Publik	Given formulir valid dan token CSRF benar, When dikirim, Then pesan tersimpan; Given token salah atau input tidak valid, Then pesan ditolak dengan keterangan aman	Must
PUB-31	Peta sederhana	Menampilkan peta setelah alamat disahkan	Publik	Given alamat/koordinat belum tersedia, When halaman kontak dibuka, Then tampil “Data belum tersedia”; setelah diverifikasi, peta atau tautan peta ditampilkan tanpa menghambat pemuatan halaman	Should
PUB-32	Halaman kosong konsisten	Menampilkan status data kosong	Publik	Given data tidak tersedia, When komponen dibuka, Then sistem menampilkan “Data belum tersedia”, bukan angka nol atau data buatan	Must
7.2 Autentikasi dan panel admin
ID	Nama	Deskripsi	Aktor	Kriteria penerimaan Given/When/Then	Prioritas
ADM-01	Login admin	Autentikasi menggunakan username dan kata sandi	Admin	Given akun aktif dan kredensial benar, When login, Then password diverifikasi dengan password_verify, sesi diregenerasi, dan admin masuk ke dashboard	Must
ADM-02	Penolakan login	Menolak akun tidak aktif atau kredensial salah	Admin	Given kredensial salah atau akun nonaktif, When login, Then akses ditolak dengan pesan umum yang tidak mengungkap keberadaan username	Must
ADM-03	Pembatasan login	Membatasi percobaan login	Admin	Given percobaan gagal melebihi batas konfigurasi, When login diulang, Then sistem menerapkan jeda atau penguncian sementara dan mencatat waktu percobaan	Must
ADM-04	Logout	Mengakhiri sesi admin	Admin	Given admin sudah login, When logout dipilih, Then data sesi dihapus dan halaman admin tidak lagi dapat diakses	Must
ADM-05	Proteksi akses admin	Seluruh /admin memerlukan sesi valid	Admin	Given pengguna belum login, When membuka halaman admin, Then sistem mengarahkan ke login tanpa menampilkan data admin	Must
ADM-06	Dashboard	Menampilkan ringkasan konten dan pesan	Admin	Given admin login, When dashboard dibuka, Then jumlah berita, dokumen, statistik, dan pesan belum dibaca ditampilkan dari database	Should
ADM-07	CRUD berita	Membuat, membaca, mengubah, dan menghapus berita	Admin	Given formulir valid dan CSRF benar, When berita disimpan, Then data tersimpan sebagai draf/terbit; penghapusan meminta konfirmasi	Must
ADM-08	Slug berita unik	Membentuk slug aman dan unik	Admin	Given judul berita dimasukkan, When disimpan, Then slug dinormalisasi dan dibuat unik tanpa menimpa berita lain	Must
ADM-09	CRUD kategori	Mengelola kategori dan warna tetap	Admin	Given nama dan warna valid, When kategori disimpan, Then kategori dapat dipakai berita dan warnanya konsisten pada tampilan publik	Must
ADM-10	CRUD dokumen	Mengelola metadata dan file dokumen	Admin	Given PDF valid dan metadata wajib lengkap, When disimpan, Then ukuran file dicatat dalam byte serta tanggal terbit dan unggah disimpan terpisah	Must
ADM-11	CRUD statistik	Mengelola statistik dan metadata	Admin	Given wilayah, indikator, nilai, satuan, periode, sumber, dan tanggal pembaruan valid, When disimpan, Then statistik tersedia untuk tabel dan grafik publik	Must
ADM-12	CRUD program	Mengelola program dan urutannya	Admin	Given program valid, When disimpan, Then program tampil sesuai status dan urutan; penanggung jawab hanya dapat dipilih dari unit resmi	Must
ADM-13	CRUD layanan	Mengelola layanan, syarat, dan alur	Admin	Given layanan valid, When disimpan, Then layanan tampil sesuai status dan urutan serta tidak membuat unit organisasi baru	Must
ADM-14	Pesan kontak	Membaca dan menandai status pesan	Admin	Given pesan tersimpan, When admin membukanya, Then admin dapat menandai sebagai dibaca tanpa mengubah isi asli	Must
ADM-15	Pengaturan umum	Mengelola kontak, hero, dan informasi umum	Admin	Given admin mengubah pengaturan dan CSRF valid, When disimpan, Then data publik berubah tanpa mengedit kode	Must
ADM-16	Upload terkontrol	Memvalidasi file berdasarkan MIME, ukuran, dan ekstensi	Admin	Given file tidak sesuai tipe atau melebihi batas, When diunggah, Then file ditolak; file valid disimpan dengan nama acak pada lokasi tanpa eksekusi skrip	Must
ADM-17	Alt text wajib	Meminta teks alternatif untuk gambar informatif	Admin	Given gambar berita/program diunggah, When disimpan sebagai terbit, Then alt text wajib diisi kecuali gambar ditandai dekoratif berdasarkan aturan antarmuka	Must
ADM-18	CSRF panel admin	Melindungi semua perubahan data	Admin	Given formulir tambah, ubah, hapus, login sensitif, atau pengaturan, When token CSRF tidak valid, Then operasi ditolak	Must
ADM-19	Pratinjau konten	Menampilkan pratinjau sebelum terbit	Admin	Given berita masih draf, When admin memilih pratinjau, Then tampilan mendekati halaman publik tetapi tidak dapat diakses pengunjung umum	Could
ADM-20	Pengelolaan akun	Membuat dan menonaktifkan admin	Super admin	Given fitur super admin diaktifkan, When akun dikelola, Then hanya super admin yang dapat membuat, mengubah peran, atau menonaktifkan akun	Should
ADM-21	Validasi publikasi	Mencegah terbitnya metadata tidak lengkap	Admin	Given statistik/dokumen/berita belum memenuhi kolom wajib, When status diubah menjadi terbit, Then sistem menolak dan menampilkan kolom yang harus diperbaiki	Must
8. Persyaratan Non-Fungsional
8.1 Arsitektur dan stack
Stack yang digunakan:

PHP native;
MySQL;
PDO;
Tailwind CSS;
Alpine.js;
Chart.js;
Apache pada Laragon untuk pengembangan Windows.
Pendekatan arsitektur:

server-rendered pages;
pola sederhana seperti front controller atau pemisahan controller–service/repository–view;
tidak menggunakan framework besar;
dependensi eksternal dibatasi;
konfigurasi lingkungan dipisahkan dari kode;
query database terpusat pada repository atau model;
komponen layout digunakan ulang.
Struktur folder yang disarankan:

text
Copy
/app
  /Controllers
  /Models atau Repositories
  /Services
  /Views
  /Helpers
/config
/database
/public
  /assets
  index.php
/routes
/storage
  /documents
  /uploads
  /logs
/tests
Folder storage tidak boleh dapat mengeksekusi skrip. Dokumen privat atau terkontrol sebaiknya berada di luar document root dan diakses melalui endpoint unduhan.

8.2 Keamanan
NFR keamanan wajib
Semua query yang menerima input menggunakan PDO prepared statement.
Kata sandi disimpan menggunakan password_hash().
Verifikasi kata sandi menggunakan password_verify().
Semua formulir perubahan data dan formulir kontak menggunakan token CSRF.
Output teks yang berasal dari pengguna atau database di-escape dengan htmlspecialchars() sesuai konteks.
Konten rich text hanya mengizinkan daftar elemen HTML aman atau disimpan dalam format yang dapat disanitasi.
ID sesi diregenerasi setelah login berhasil.
Cookie sesi menggunakan:
HttpOnly;
SameSite=Lax atau lebih ketat;
Secure pada lingkungan HTTPS.
Percobaan login dibatasi berdasarkan kombinasi username/IP dan jangka waktu yang dapat dikonfigurasi.
Pesan login gagal tidak boleh membedakan username yang ada dan tidak ada.
Konfigurasi database berada di luar repositori atau dalam file environment yang masuk .gitignore.
Kredensial produksi tidak boleh sama dengan pengembangan.
Seluruh operasi admin memeriksa autentikasi dan peran pada server, bukan hanya menyembunyikan tombol.
Upload divalidasi menggunakan MIME sebenarnya melalui finfo, bukan hanya ekstensi.
Nama file hasil upload dibuat acak.
Nama file asli hanya disimpan sebagai metadata yang telah dibersihkan.
Direktori upload tidak boleh mengizinkan eksekusi PHP atau skrip.
Dokumen unduhan harus dikirim dengan Content-Type dan Content-Disposition yang sesuai.
Formulir kontak diberi perlindungan spam sederhana, misalnya honeypot dan pembatasan frekuensi.
Error teknis tidak ditampilkan kepada publik pada produksi; detail masuk ke log.
Seluruh deployment produksi wajib menggunakan HTTPS.
Batas upload awal yang disarankan
Batas berikut merupakan konfigurasi teknis awal dan dapat diubah setelah kapasitas hosting diketahui:

gambar: maksimal 5 MB;
dokumen PDF: maksimal 10 MB;
tipe gambar: JPEG, PNG, atau WebP;
dokumen publik: PDF.
SVG tidak diterima pada tahap awal untuk mengurangi risiko konten aktif.

8.3 Aksesibilitas
Target adalah WCAG 2.1 tingkat AA.

Persyaratan:

isi teks minimal 16px;
setiap gambar informatif memiliki alt text;
gambar dekoratif menggunakan alt kosong;
seluruh input memiliki <label> yang terkait;
kesalahan formulir dijelaskan dalam teks;
navigasi dapat digunakan dengan keyboard;
fokus keyboard terlihat jelas;
tersedia tautan “Lewati ke konten utama”;
heading mengikuti hierarki yang benar;
kontras teks dan kontrol memenuhi target AA;
informasi tidak hanya dibedakan berdasarkan warna;
menu seluler memiliki status aria-expanded;
grafik disertai tabel;
dokumen tautan diberi informasi format dan ukuran;
atribut bahasa halaman menggunakan lang="id";
tombol memakai nama yang menjelaskan tindakan;
dialog konfirmasi dapat digunakan melalui keyboard.
8.4 Kinerja
Halaman publik ditargetkan dimuat di bawah 3 detik pada koneksi standar.
Gambar dikompres dan memiliki dimensi yang sesuai.
Gunakan WebP jika kompatibel, dengan fallback bila diperlukan.
Terapkan lazy loading pada gambar di bawah area awal.
CSS produksi dipurge agar hanya kelas Tailwind yang digunakan.
JavaScript dimuat dengan defer bila memungkinkan.
Chart.js hanya dimuat pada halaman yang memerlukan grafik.
Query daftar berita, dokumen, dan statistik menggunakan pagination atau pembatasan.
Kolom yang sering dipakai untuk pencarian dan pengurutan diberi indeks database yang sesuai.
Header cache digunakan untuk aset statis berversi.
Hero tidak boleh memakai file asli beresolusi sangat besar tanpa optimasi.
8.5 Responsif
Desain menggunakan pendekatan mobile-first dan minimal diuji pada:

360px;
768px;
1280px.
Kriteria:

tidak ada overflow horizontal;
tabel statistik memiliki pola responsif atau area gulir yang diberi label;
tombol memiliki area sentuh yang memadai;
navigasi dapat dibuka dan ditutup dengan keyboard;
teks hero tetap terbaca;
kartu berita tidak merusak rasio gambar.
8.6 Kompatibilitas
Lingkungan pengembangan:

Windows;
Laragon;
Apache;
versi PHP yang masih didukung dan tersedia pada hosting;
MySQL;
ekstensi PDO MySQL;
ekstensi fileinfo;
ekstensi mbstring;
ekstensi intl disarankan untuk format tanggal Indonesia.
Browser target:

Chrome versi modern;
Firefox versi modern;
Edge versi modern;
Safari versi modern.
Jika intl tidak tersedia, aplikasi harus memiliki fallback nama hari dan bulan Indonesia yang teruji.

Zona waktu aplikasi ditetapkan secara eksplisit, disarankan Asia/Jakarta, setelah dikonfirmasi sesuai kebijakan instansi.

8.7 Pemeliharaan
README instalasi wajib tersedia.
Tersedia contoh konfigurasi tanpa kredensial.
Migrasi atau skrip pembuatan tabel diberi nomor versi.
Data awal hanya berisi kategori atau pengaturan teknis yang jelas sebagai placeholder.
Tidak boleh terdapat data contoh yang tampak sebagai data resmi.
Fungsi format tanggal, angka, ukuran file, dan escape output dibuat terpusat.
Kode diberi komentar hanya pada logika yang tidak langsung dipahami.
Semua dependensi dan cara pembaruannya didokumentasikan.
Prosedur backup database dan folder upload didokumentasikan.
Prosedur rollback deployment minimal didokumentasikan.
8.8 Bahasa dan redaksi
Menggunakan bahasa Indonesia baku.
Tidak memakai kalimat promosi berlebihan.
Tidak membuat klaim persentase, capaian, keberhasilan, atau status selesai tanpa data dan sumber.
Tidak menggunakan tanggal relatif seperti “hari ini” atau “kemarin”.
Nama seksi dan istilah kelembagaan harus sama dengan Pergub 44/2025.
Istilah teknis yang diperlukan dijelaskan dalam bahasa sederhana.
Website tidak boleh mengesankan bahwa Cabang Dinas memiliki kewenangan penerbitan izin jika tugasnya hanya pendampingan.
8.9 Desain visual
Palet
warna utama: hijau hutan;
satu warna aksen untuk tombol utama;
abu-abu netral untuk teks dan latar;
status kesalahan, peringatan, dan sukses menggunakan warna yang tetap disertai teks atau ikon.
Nilai warna final harus diuji kontrasnya.

Tipografi
satu keluarga font untuk judul dan isi;
ukuran isi minimal 16px;
baris teks memiliki jarak yang nyaman;
maksimal lebar isi artikel dijaga agar mudah dibaca.
Hero
memakai foto dokumentasi kegiatan atau kawasan Bojonegoro yang asli;
tidak memakai foto stok;
overlay tidak terlalu pekat;
judul berwarna putih;
bayangan teks digunakan secara halus;
kredit foto dapat ditampilkan jika diwajibkan pemilik dokumentasi.
Kartu berita
gambar rasio 16:9;
tanggal berada di atas judul;
kategori memiliki warna tetap;
judul maksimal 80 karakter pada input;
ringkasan dipotong pada akhir kalimat jika memungkinkan.
Statistik
format angka Indonesia;
periode dan sumber selalu terlihat;
teks sumber tidak dibuat terlalu kecil;
grafik tidak menjadi satu-satunya cara memahami data.
9. Data
9.1 Prinsip data
Semua statistik, berita, dokumen, program, dan layanan berasal dari database.
Setiap statistik wajib memiliki periode dan sumber.
Data yang belum tersedia ditampilkan sebagai “Data belum tersedia”.
Nilai kosong tidak boleh otomatis ditampilkan sebagai nol.
Data contoh tidak boleh terlihat seperti data resmi.
Berita dari luar wilayah kerja hanya boleh tampil dengan sumber yang jelas.
Konten yang merujuk struktur lama tidak boleh diterbitkan.
Data terbit dan data draf harus dibedakan.
Setiap entitas yang dikelola admin memiliki created_at dan updated_at.
Penghapusan dapat memakai soft delete untuk entitas publik penting apabila implementasinya tidak menambah kompleksitas berlebihan.
9.2 Entitas dan atribut inti
9.2.1 Pengguna admin
Atribut inti:

ID;
nama;
username;
password hash;
peran;
status aktif;
waktu login terakhir;
jumlah/waktu percobaan login;
waktu dibuat;
waktu diperbarui.
Validasi:

username wajib, unik, dan dinormalisasi;
kata sandi tidak disimpan sebagai teks biasa;
peran hanya admin atau super_admin;
status aktif berupa boolean;
akun nonaktif tidak dapat login.
Relasi:

dapat membuat atau memperbarui berita, dokumen, statistik, program, layanan, dan pengaturan;
aktivitas pencipta/pengubah dapat dicatat melalui created_by dan updated_by.
9.2.2 Berita
Atribut inti:

ID;
judul;
slug;
kategori;
ringkasan;
isi;
gambar;
alt text gambar;
sumber berita jika diperlukan;
tanggal terbit;
status draf atau terbit;
penulis/pengelola;
waktu dibuat;
waktu diperbarui.
Validasi:

judul wajib dan maksimal 80 karakter;
slug wajib unik;
kategori wajib;
ringkasan wajib untuk status terbit;
isi wajib untuk status terbit;
tanggal terbit wajib untuk status terbit;
gambar harus lolos validasi MIME dan ukuran;
berita luar wilayah wajib memiliki sumber yang jelas.
Relasi:

banyak berita termasuk dalam satu kategori;
berita dibuat atau diperbarui oleh pengguna admin.
9.2.3 Kategori berita
Atribut inti:

ID;
nama;
slug;
warna tampilan;
status aktif;
urutan opsional.
Validasi:

nama wajib dan unik;
warna harus berasal dari daftar warna yang telah diuji kontras;
kategori yang masih digunakan berita tidak dapat dihapus langsung tanpa pemindahan berita.
Relasi:

satu kategori memiliki banyak berita.
9.2.4 Dokumen
Atribut inti:

ID;
judul;
jenis;
nomor;
tanggal terbit;
tanggal unggah;
nama file tersimpan;
nama file asli;
MIME;
ukuran dalam byte;
status draf atau terbit;
deskripsi singkat opsional;
waktu dibuat;
waktu diperbarui.
Validasi:

judul, jenis, tanggal terbit, tanggal unggah, file, dan ukuran wajib untuk status terbit;
file tahap awal hanya PDF;
MIME diverifikasi melalui finfo;
ukuran tidak melebihi batas konfigurasi;
tanggal terbit dan tanggal unggah disimpan terpisah;
nomor dapat kosong jika dokumen tidak memiliki nomor.
Relasi:

dokumen dibuat atau diperbarui oleh admin.
Aturan tampilan ukuran:

ukuran disimpan dalam byte;
tampilan MB dihitung konsisten;
hasil menggunakan satu angka desimal dan pemisah desimal koma, misalnya 3,6 MB.
9.2.5 Statistik
Atribut inti:

ID;
wilayah;
indikator;
nilai numerik;
satuan;
periode;
sumber;
tanggal pembaruan;
status publikasi;
penanda tampil di beranda;
urutan;
catatan opsional;
waktu dibuat;
waktu diperbarui.
Validasi:

indikator wajib;
nilai harus numerik jika tersedia;
satuan wajib jika nilai tersedia;
periode wajib;
sumber wajib;
tanggal pembaruan wajib;
statistik tidak boleh terbit tanpa metadata wajib;
nilai kosong ditampilkan sebagai “Data belum tersedia”, bukan nol.
Relasi:

statistik dapat dikelompokkan berdasarkan indikator, wilayah, dan periode;
statistik dikelola oleh admin.
9.2.6 Program
Atribut inti:

ID;
nama;
slug;
deskripsi;
gambar;
alt text;
urutan;
seksi penanggung jawab;
status publikasi;
waktu dibuat;
waktu diperbarui.
Validasi:

nama dan deskripsi wajib;
urutan berupa bilangan bulat;
seksi penanggung jawab hanya dapat mengacu pada unit organisasi resmi;
program rehabilitasi, perhutanan sosial, pemberdayaan KTH/LMDH, penyuluhan, konservasi tanah dan air, serta hutan hak mengacu pada Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat sesuai Pasal 13 ayat (2) Pergub 44/2025.
Relasi:

banyak program dapat terkait dengan satu unit organisasi;
program dikelola oleh admin.
9.2.7 Layanan
Atribut inti:

ID;
nama;
slug;
deskripsi;
sasaran;
syarat;
alur;
cara memperoleh layanan;
urutan;
seksi penanggung jawab;
status publikasi;
waktu dibuat;
waktu diperbarui.
Validasi:

nama, deskripsi, dan alur wajib untuk status terbit;
penanggung jawab hanya menggunakan unit resmi;
pendampingan perizinan dan sertifikasi industri primer hasil hutan dikaitkan dengan Seksi Tata Kelola dan Usaha Kehutanan sesuai Pasal 13 ayat (3) Pergub 44/2025;
redaksi layanan tidak boleh memperluas kewenangan.
Relasi:

banyak layanan dapat terkait dengan satu unit organisasi;
layanan dikelola oleh admin.
9.2.8 Unit organisasi
Atribut inti:

ID;
nama unit;
jenis unit;
tugas;
fungsi atau uraian tugas;
jabatan pimpinan unit jika tercantum;
urutan struktur;
unit induk opsional;
rujukan pasal.
Nilai unit yang diperbolehkan:

Subbagian Tata Usaha;
Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat;
Seksi Tata Kelola dan Usaha Kehutanan;
Kelompok jabatan fungsional;
Jabatan pelaksana.
Posisi Kepala Cabang Dinas ditampilkan sebagai pimpinan Cabang Dinas sesuai Pasal 16 ayat (1) Pergub 44/2025. Struktur keseluruhan mengacu Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025.

Validasi:

nama unit tidak dapat dibuat bebas oleh admin;
data dasar unit sebaiknya di-seed dan hanya dapat diedit terbatas;
setiap uraian tugas memiliki rujukan pasal;
tidak boleh menambah bidang atau seksi baru.
Relasi:

unit organisasi dapat memiliki banyak program dan layanan;
unit dapat memiliki relasi induk-anak untuk membentuk bagan.
9.2.9 Pesan kontak
Atribut inti:

ID;
nama;
email;
isi pesan;
waktu kirim;
status dibaca;
waktu dibaca;
data pengendalian spam yang diperlukan secara terbatas.
Validasi:

nama wajib;
email harus valid;
isi pesan wajib dan memiliki batas panjang;
konten ditampilkan sebagai teks biasa yang di-escape;
token CSRF dan pembatasan frekuensi wajib;
status awal adalah belum dibaca.
Relasi:

dapat ditandai dibaca oleh admin;
isi asli tidak boleh diedit oleh admin.
9.2.10 Pengaturan umum
Atribut inti:

nama resmi instansi;
alamat;
telepon;
email;
jam layanan;
koordinat atau tautan peta;
judul hero;
gambar hero;
alt text hero;
tanggal pembaruan terakhir;
pengaturan footer;
waktu diperbarui.
Validasi:

nama resmi dikunci atau dibatasi agar tetap sesuai Pasal 2 huruf c angka 2 Pergub 44/2025;
email divalidasi;
alamat, telepon, email, dan jam layanan boleh kosong;
nilai kosong ditampilkan sebagai “Data belum tersedia”;
gambar harus lolos validasi upload.
9.3 Aturan tanggal
Database menyimpan tanggal dalam format standar.
Antarmuka publik menggunakan bahasa Indonesia.
Contoh tampilan: “Senin, 16 Februari 2026”.
Tidak ada format relatif seperti “hari ini”.
Tanggal dokumen dibedakan menjadi:
tanggal terbit;
tanggal unggah.
“Terakhir diperbarui” beranda dihitung dari pembaruan terbaru atas konten terbit yang ditampilkan.
“Terakhir diperbarui” statistik dihitung dari tanggal pembaruan statistik terbit terbaru.
9.4 Aturan data yang belum tersedia
Data berikut belum tersedia dan wajib diberi label “Data belum tersedia”:

daftar kabupaten/kota dalam wilayah kerja;
nama pimpinan;
jabatan/nama pejabat yang sedang menjabat;
alamat kantor;
telepon;
email resmi;
jam layanan.
Label tidak boleh diganti dengan tanda hubung saja, angka nol, data contoh, atau data dari instansi lain.

10. Asumsi, Ketergantungan, dan Risiko
10.1 Asumsi
Foto dokumentasi asli tersedia atau akan disediakan pengelola.
Pengelola memiliki hak atau izin penggunaan foto.
Statistik berasal dari sumber resmi dan dapat diverifikasi.
Pengelola siap mengisi konten awal.
Kepala Cabang Dinas atau pihak yang diberi kewenangan akan memeriksa substansi sebelum peluncuran.
Hosting mendukung Apache, PHP, MySQL, HTTPS, dan konfigurasi direktori upload yang aman.
Terdapat minimal satu orang pengelola konten.
Website tidak digunakan sebagai sistem penerbitan izin.
10.2 Ketergantungan
ID	Ketergantungan	Pihak yang diperlukan	Dampak jika belum tersedia
DEP-01	Daftar wilayah kerja resmi	Pengelola dan pihak yang berwenang menetapkan	Bagian wilayah kerja menampilkan “Data belum tersedia”
DEP-02	Nama pimpinan dan izin publikasi	Pengelola/Kepala Cabang Dinas	Profil pimpinan tidak ditampilkan
DEP-03	Alamat, telepon, email, dan jam layanan	Pengelola	Kontak dan peta belum dapat dilengkapi
DEP-04	Data statistik dan sumber	Pemilik data/verifikator	Statistik hanya menampilkan data yang sudah diverifikasi
DEP-05	Foto dokumentasi	Pengelola dokumentasi	Hero menggunakan visual netral
DEP-06	Persetujuan substansi	Kepala Cabang Dinas atau pejabat yang ditunjuk	Website tidak dapat dinyatakan siap publik
DEP-07	Akses hosting dan domain	Pengelola infrastruktur	Deployment produksi tertunda
DEP-08	Keputusan migrasi konten lama	Pengelola	Estimasi pengisian konten belum final
10.3 Risiko dan mitigasi
ID	Risiko	Dampak	Kemungkinan	Mitigasi
R-01	Konten lama masih tersisa dan memakai struktur yang tidak berlaku	Informasi kelembagaan salah	Tinggi	Lakukan inventarisasi manual; jangan migrasikan otomatis; gunakan daftar periksa Pergub 44/2025 sebelum publikasi
R-02	Data wilayah kerja belum lengkap	Profil tidak lengkap	Tinggi	Tampilkan “Data belum tersedia”; jangan menebak berdasarkan nama unit; minta dokumen penetapan resmi
R-03	Nama pimpinan belum dikonfirmasi	Risiko informasi pejabat salah	Sedang	Sembunyikan foto/nama dan tampilkan “Data belum tersedia” sampai ada persetujuan
R-04	Kontak resmi belum tersedia	Pengunjung sulit menghubungi instansi	Tinggi	Tampilkan status data kosong secara jujur; prioritaskan validasi kontak sebelum peluncuran
R-05	Statistik tidak memiliki sumber atau periode	Data kehilangan kredibilitas	Tinggi	Jadikan periode dan sumber wajib pada form admin; blokir status terbit jika tidak lengkap
R-06	Pengembang tunggal memiliki keterbatasan waktu	Jadwal mundur atau fitur sulit dipelihara	Tinggi	Gunakan PHP server-rendered, dependensi minimum, rilis bertahap, dan tunda fitur Could
R-07	Kebutuhan migrasi berita lama membesar	Ruang lingkup meluas	Sedang	Putuskan jumlah konten yang dipindah; lakukan migrasi manual terpilih atau jadikan website lama sebagai arsip terpisah
R-08	Foto tidak memiliki izin penggunaan	Risiko hak cipta	Sedang	Simpan catatan sumber dan izin; gunakan hanya dokumentasi yang disetujui
R-09	Upload file berbahaya	Gangguan keamanan	Sedang	Validasi MIME, batas ukuran, nama acak, blokir eksekusi, dan simpan dokumen di luar document root
R-10	Kata sandi admin lemah atau dibagikan	Akses tidak sah	Sedang	Terapkan kebijakan kata sandi, akun individual jika memungkinkan, pembatasan login, dan HTTPS
R-11	Website lama tetap dapat diindeks	Pengunjung menemukan informasi berbeda	Sedang	Tetapkan redirect yang aman atau label arsip; ajukan pembaruan indeks setelah situs baru aktif
R-12	Struktur lama dianggap masih sesuai	Struktur publik bertentangan dengan Pergub	Tinggi	Validasi bagan dengan Pasal 11 dan Lampiran; minta konfirmasi hasil pelantikan/pengisian jabatan
R-13	Hosting membatasi konfigurasi keamanan	Upload atau penyimpanan aman tidak optimal	Sedang	Uji hosting pada Tahap 1; gunakan folder di luar public jika tersedia; siapkan aturan Apache
R-14	Pengelola tidak rutin memperbarui konten	Website terlihat tidak terawat	Tinggi	Tetapkan penanggung jawab editorial dan jadwal pembaruan bulanan; tampilkan tanggal absolut pembaruan
R-15	Grafik tidak aksesibel	Sebagian pengguna tidak dapat memahami data	Sedang	Sediakan tabel, label, dan ringkasan teks untuk setiap grafik
R-16	Konten rich text menyimpan HTML berbahaya	Risiko XSS	Sedang	Gunakan whitelist HTML atau editor terbatas serta sanitasi server-side
R-17	Backup tidak dilakukan	Kehilangan data	Sedang	Dokumentasikan backup database dan file; jadwalkan backup sesuai kemampuan hosting
R-18	Klaim layanan melebihi kewenangan	Informasi publik menyesatkan	Sedang	Pemeriksaan redaksi; gunakan istilah pendampingan sesuai Pasal 13 ayat (3) Pergub 44/2025
11. Rencana Rilis
Setiap tahap harus dapat dijalankan dan diuji secara mandiri. Tahap berikutnya dimulai setelah kriteria selesai tahap sebelumnya dipenuhi atau penyimpangannya dicatat.

11.1 Tahap 1 — Fondasi dan beranda berbasis database
Cakupan
struktur folder;
konfigurasi lingkungan;
koneksi MySQL dengan PDO;
routing sederhana;
helper escape, tanggal, angka, dan ukuran file;
layout header dan footer;
navigasi responsif;
skema dasar konten;
beranda mengambil data dari database;
penanganan “Data belum tersedia”;
setup Tailwind CSS dan Alpine.js;
README instalasi awal.
Kriteria selesai
Aplikasi dapat dijalankan pada Laragon.
Konfigurasi database tidak tersimpan di repositori.
Koneksi database memakai PDO.
Header menampilkan logo dan nama resmi sesuai Pasal 2 huruf c angka 2 Pergub 44/2025.
Navigasi dapat digunakan pada lebar 360px, 768px, dan 1280px.
Beranda mengambil data berita, statistik, layanan, program, dan dokumen dari database.
Data kosong menampilkan “Data belum tersedia”.
Tidak ada data contoh yang terlihat sebagai data resmi.
Halaman error dasar 404 dan 500 tersedia.
README menjelaskan instalasi lokal.
11.2 Tahap 2 — Profil dan publikasi
Cakupan
profil kelembagaan;
kedudukan dan dasar hukum;
tugas dan fungsi;
struktur organisasi;
wilayah kerja;
pimpinan;
daftar berita;
pencarian;
filter kategori;
pagination;
detail berita;
daftar dokumen;
unduh dokumen.
Kriteria selesai
Profil menggunakan nama dan kedudukan sesuai Pasal 2 huruf c angka 2 dan Pasal 3 ayat (2) Pergub 44/2025.
Tugas dan fungsi mengacu Pasal 12 Pergub 44/2025.
Struktur hanya memuat unit resmi sesuai Pasal 11 dan Lampiran Bagan Struktur.
Tugas dua seksi mengacu Pasal 13 ayat (2) dan ayat (3).
Nama pimpinan dan wilayah kerja yang belum tersedia diberi label yang benar.
Pencarian, filter, dan pagination dapat digunakan bersamaan.
Berita draf tidak dapat dibuka publik.
Seluruh tanggal publik menggunakan format absolut Indonesia.
Dokumen menampilkan tanggal terbit dan unggah secara terpisah.
Ukuran file tampil dalam MB satu desimal.
Endpoint unduhan tidak membuka jalur penyimpanan internal.
11.3 Tahap 3 — Panel admin berita, dokumen, dan statistik
Cakupan
login/logout;
sesi;
pembatasan percobaan login;
dashboard;
CRUD berita;
CRUD kategori;
CRUD dokumen;
CRUD statistik;
upload terkontrol;
status draf/terbit;
validasi CSRF;
kontrol peran dasar.
Kriteria selesai
Password disimpan dengan password_hash.
Login memakai password_verify.
ID sesi diregenerasi setelah login.
Semua halaman admin menolak pengguna tanpa sesi.
Semua formulir perubahan data memakai CSRF.
Query input menggunakan prepared statement.
Upload menolak MIME dan ukuran yang tidak valid.
File disimpan dengan nama acak dan tidak dapat dieksekusi.
Admin dapat membuat draf dan menerbitkan berita.
Admin dapat mengunggah dokumen dengan metadata lengkap.
Admin tidak dapat menerbitkan statistik tanpa periode dan sumber.
Output dari database di-escape atau disanitasi sesuai konteks.
11.4 Tahap 4 — Statistik, program, layanan, dan kontak
Cakupan
visualisasi Chart.js;
tabel alternatif;
filter statistik jika diperlukan;
CRUD program;
CRUD layanan;
halaman program;
halaman layanan;
pengaturan umum;
halaman kontak;
formulir kontak;
daftar pesan admin;
peta sederhana setelah data tersedia.
Kriteria selesai
Grafik menggunakan data yang sama dengan tabel.
Setiap nilai statistik memiliki periode dan sumber.
Format angka menggunakan format Indonesia.
Halaman statistik menampilkan “Terakhir diperbarui”.
Program memakai penanggung jawab unit resmi.
Program rehabilitasi, pemberdayaan, penyuluhan, perhutanan sosial, hutan hak, dan konservasi terkait Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat sesuai Pasal 13 ayat (2).
Layanan pendampingan industri primer dan sertifikasi terkait Seksi Tata Kelola dan Usaha Kehutanan sesuai Pasal 13 ayat (3).
Formulir kontak memiliki validasi, CSRF, honeypot, dan pembatasan frekuensi.
Pesan valid tersimpan dan dapat ditandai dibaca.
Kontak kosong menampilkan “Data belum tersedia”.
11.5 Tahap 5 — Pengujian dan persiapan deployment
Cakupan
pengujian responsif;
pengujian aksesibilitas;
pengujian keamanan;
optimasi gambar dan aset;
konfigurasi produksi;
HTTPS;
backup;
dokumentasi deployment;
pemeriksaan konten;
validasi substansi;
persiapan redirect dari website lama jika disetujui.
Kriteria selesai
Tidak ada overflow horizontal pada 360px, 768px, dan 1280px.
Seluruh fitur inti dapat digunakan dengan keyboard.
Input memiliki label dan error yang jelas.
Skor Lighthouse Accessibility mencapai target minimal 90 pada halaman sampel.
Halaman publik utama memenuhi target muat di bawah 3 detik pada skenario pengujian yang disepakati.
Tidak ada error HTTP 500 pada skenario penerimaan.
Percobaan CSRF, XSS sederhana, upload file palsu, dan akses admin tanpa sesi ditolak.
Konfigurasi produksi tidak menampilkan error detail.
HTTPS aktif.
Prosedur backup dan pemulihan didokumentasikan.
Tidak ada struktur atau jabatan yang bertentangan dengan Pergub 44/2025.
Konten mendapat persetujuan substansi dari Kepala Cabang Dinas atau pihak yang ditunjuk.
Data yang belum tersedia tetap ditandai secara jujur.
Panduan admin dan deployment tersedia.
12. Pertanyaan Terbuka
Pertanyaan berikut wajib dijawab sebelum desain dan konten final disetujui.

12.1 Kelembagaan dan wilayah
Kabupaten/kota apa saja yang termasuk wilayah kerja Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro?
Dokumen apa yang menetapkan wilayah kerja tersebut?
Siapa pejabat atau unit yang berhak mengesahkan daftar wilayah kerja untuk ditampilkan?
Siapa nama Kepala Cabang Dinas saat ini?
Apakah nama, gelar, foto, dan riwayat singkat pimpinan boleh ditampilkan?
Apakah struktur pada website lama sudah sesuai dengan pelantikan atau pengisian jabatan berdasarkan Pergub 44/2025?
Apakah terdapat jabatan yang masih kosong sehingga nama pejabat tidak boleh ditampilkan?
Siapa yang memvalidasi bagan struktur sebelum dipublikasikan?
12.2 Data statistik
Apa sumber resmi setiap indikator statistik?
Siapa pemilik data dan siapa yang memverifikasinya?
Apakah statistik tersedia per kabupaten, kecamatan, desa, atau tingkat wilayah lain?
Apa periode pembaruan masing-masing indikator?
Apakah nilai statistik boleh dipublikasikan seluruhnya?
Apakah ada statistik yang harus ditampilkan sebagai dokumen saja?
Indikator apa yang layak tampil sebagai angka utama di beranda?
Bagaimana perlakuan terhadap revisi data periode lama?
12.3 Konten dan editorial
Siapa yang menulis berita?
Siapa yang menyetujui berita sebelum terbit?
Apakah persetujuan perlu dicatat di dalam sistem atau cukup dilakukan di luar sistem?
Berapa target berita per bulan yang realistis?
Apa kategori berita yang diperlukan?
Apakah berita dari Dinas Kehutanan Provinsi Jawa Timur boleh diterbitkan ulang, dan bagaimana aturan atribusinya?
Apakah berita dan dokumen lama perlu dimigrasikan?
Jika perlu, berapa jumlah konten dan rentang tahun yang dipindahkan?
Apakah website lama akan ditutup, dialihkan, atau dipertahankan sebagai arsip?
Siapa yang bertanggung jawab memeriksa bahwa konten lama tidak memakai struktur yang sudah tidak berlaku?
12.4 Foto dan identitas visual
Dari mana sumber foto dokumentasi?
Apakah tersedia izin penggunaan dari fotografer atau pemilik dokumentasi?
Apakah foto boleh menampilkan wajah masyarakat, anak, atau peserta kegiatan?
Siapa yang memberikan persetujuan penggunaan foto?
Apakah tersedia file logo Jawa Timur resmi dengan kualitas yang memadai?
Apakah terdapat pedoman identitas visual Pemerintah Provinsi Jawa Timur yang wajib diikuti?
Foto apa yang disetujui untuk hero beranda?
12.5 Layanan dan program
Syarat dan alur resmi untuk setiap layanan berasal dari dokumen apa?
Apakah semua layanan dilakukan di kantor, melalui surat, telepon, email, atau kanal lain?
Apakah diperlukan formulir yang dapat diunduh?
Apakah terdapat biaya layanan? Jika ada, apa dasar resmi untuk menampilkannya?
Siapa yang memverifikasi redaksi agar website tidak memperluas kewenangan dari pendampingan menjadi penerbitan izin?
Apakah “Penghijauan” akan digunakan sebagai nama program publik, dan dokumen apa yang menjelaskan posisinya sebagai bagian dari rehabilitasi atau konservasi?
12.6 Kontak dan operasional
Apa alamat kantor resmi?
Apa nomor telepon resmi?
Apa email resmi?
Apa jam dan hari layanan resmi?
Apakah terdapat nomor pengaduan yang berbeda dari telepon umum?
Apakah peta boleh menggunakan Google Maps atau cukup tautan/peta sederhana?
Siapa yang menerima dan menindaklanjuti pesan dari formulir kontak?
Berapa lama pesan kontak perlu disimpan?
12.7 Teknis dan hosting
Domain resmi apa yang akan digunakan?
Apakah hosting mendukung versi PHP yang diperlukan, PDO MySQL, fileinfo, mbstring, dan intl?
Apakah pengembang memperoleh akses konfigurasi Apache?
Apakah folder dapat dibuat di luar document root?
Berapa batas penyimpanan dan ukuran upload hosting?
Siapa yang bertanggung jawab atas backup?
Apakah terdapat mekanisme deployment melalui Git atau unggah manual?
Apakah analitik pengunjung diperlukan, dan alat apa yang diizinkan?
Apakah super admin diperlukan atau satu peran admin sudah cukup?
Berapa jumlah akun admin yang akan dibuat?
13. Lampiran Glosarium
Istilah	Definisi dalam konteks website
Cabang Dinas	Unit yang membantu Kepala Dinas melaksanakan sebagian urusan pemerintahan yang menjadi kewenangan provinsi di wilayah kerjanya. Untuk CDK Kehutanan, tugas ini mengacu pada Pasal 12 ayat (1) Pergub 44/2025.
Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro	Nama resmi unit sesuai Pasal 2 huruf c angka 2 Pergub 44/2025.
Kepala Cabang Dinas	Pimpinan Cabang Dinas. Kedudukannya setara eselon III.b dan jabatan administrator sesuai Pasal 16 ayat (1) Pergub 44/2025.
Subbagian Tata Usaha	Unsur dalam struktur Cabang Dinas yang membawahkan kelompok jabatan fungsional dan pelaksana, sesuai Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025.
Seksi	Unsur organisasi pada Cabang Dinas yang menjalankan uraian tugas tertentu. Pada CDK Kehutanan terdapat Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat serta Seksi Tata Kelola dan Usaha Kehutanan sesuai Pasal 11 Pergub 44/2025.
Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat	Seksi yang menjalankan tugas terkait rehabilitasi di luar kawasan hutan negara, pemberdayaan kelompok, penyuluhan, konservasi tanah dan air, hutan hak, serta tugas lain yang tercantum pada Pasal 13 ayat (2) Pergub 44/2025.
Seksi Tata Kelola dan Usaha Kehutanan	Seksi yang menjalankan tugas terkait perencanaan, pendampingan perizinan dan sertifikasi, aneka usaha kehutanan, serta kegiatan monitoring yang tercantum pada Pasal 13 ayat (3) Pergub 44/2025.
Kelompok Jabatan Fungsional	Kelompok jabatan yang melaksanakan tugas berdasarkan keahlian atau keterampilan tertentu dan menjadi bagian struktur sesuai Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025. Website tidak boleh membuat nama kelompok baru tanpa dasar resmi.
Jabatan Pelaksana	Jabatan yang melaksanakan kegiatan pelayanan dan administrasi pemerintahan sesuai penugasan. Keberadaannya dalam struktur mengacu pada Pasal 11 dan Lampiran Bagan Struktur Pergub 44/2025.
Perhutanan Sosial	Program pengelolaan hutan yang melibatkan atau memberikan akses kelola kepada masyarakat sesuai kebijakan yang berlaku. Dalam website ini, pelaksanaan dan pembinaannya merupakan salah satu fungsi Cabang Dinas sesuai Pasal 12 ayat (2) Pergub 44/2025, sedangkan pemberdayaan kelompok pengelolanya berkaitan dengan Pasal 13 ayat (2).
KTH	Kelompok Tani Hutan. Dalam konteks tugas seksi, pemberdayaan, pengembangan, dan penguatan kelompok tani hutan rakyat mengacu pada Pasal 13 ayat (2) Pergub 44/2025.
LMDH	Lembaga Masyarakat Desa Hutan. Pemberdayaan, pengembangan, dan penguatannya termasuk uraian tugas Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat sesuai Pasal 13 ayat (2) Pergub 44/2025.
Hutan hak	Hutan yang berada pada tanah yang dibebani hak atas tanah sesuai ketentuan peraturan yang berlaku. Pembinaan dan pengembangannya merupakan fungsi Cabang Dinas sesuai Pasal 12 ayat (2), dan tugas terkait mengacu Pasal 13 ayat (2) Pergub 44/2025.
Industri primer hasil hutan	Industri yang mengolah hasil hutan sebagai bahan baku utama. Website hanya boleh menjelaskan pendampingan perizinan dan sertifikasi sesuai Pasal 13 ayat (3) Pergub 44/2025, bukan menyatakan Cabang Dinas sebagai penerbit izin tanpa dasar lain.
Rehabilitasi di luar kawasan hutan negara	Kegiatan rehabilitasi yang dilakukan di luar kawasan hutan negara. Fungsi ini disebut pada Pasal 12 ayat (2) dan menjadi tugas Seksi Rehabilitasi Lahan dan Pemberdayaan Masyarakat sesuai Pasal 13 ayat (2) Pergub 44/2025.
Konservasi tanah dan air	Kegiatan perlindungan, pemeliharaan, dan pengelolaan tanah serta air. Pembinaannya merupakan fungsi Cabang Dinas sesuai Pasal 12 ayat (2) dan tugas seksi sesuai Pasal 13 ayat (2) Pergub 44/2025.
Statistik	Data numerik yang memiliki indikator, nilai, satuan, wilayah, periode, sumber, dan tanggal pembaruan.
Periode	Rentang atau titik waktu yang menjadi konteks suatu statistik, misalnya tahun atau bulan. Periode tidak boleh diganti dengan tanggal relatif.
Sumber	Instansi, dokumen, atau sistem resmi yang menjadi asal data.
Draf	Konten yang tersimpan tetapi belum dapat diakses pengunjung publik.
Terbit	Status konten yang telah tersedia untuk pengunjung publik setelah memenuhi validasi dan proses persetujuan yang berlaku.
CSRF	Serangan yang memaksa pengguna yang sedang terautentikasi mengirim permintaan tanpa kehendaknya. Semua formulir perubahan data harus memakai token CSRF.
Alt text	Teks alternatif yang menjelaskan isi atau fungsi gambar bagi pengguna pembaca layar atau ketika gambar gagal dimuat.
Slug	Bagian URL yang dibentuk dari judul atau nama konten dan dibuat unik, misalnya /berita/judul-berita.
“Data belum tersedia”	Label wajib untuk data yang belum diperoleh atau belum diverifikasi. Label ini mencegah penggunaan data tebakan, data contoh, atau angka nol yang menyesatkan.