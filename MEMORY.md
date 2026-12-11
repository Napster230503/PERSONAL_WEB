# Memory proyek PERSONAL_WEB

## Tujuan

PERSONAL_WEB adalah website CV dan portofolio pribadi Fahmi Alamsyah N. Website menampilkan profil, keahlian, pengalaman kerja, dan kanal kontak. Panel admin digunakan untuk mengelola konten yang akan ditampilkan ke pengunjung.

## Teknologi

| Komponen | Dasar acuan |
|---|---|
| Framework | CodeIgniter 4.7.2 dimuat dari `system/`. Basis redesign adalah `52dcb6e` pada branch `development`. |
| Runtime lokal | XAMPP dengan PHP CLI 8.3.31 saat verifikasi redesign pada 10 Desember 2026. `composer.json` mensyaratkan PHP `^8.2` serta ekstensi `intl` dan `mbstring`. `mysqli` digunakan untuk TiDB Cloud. |
| Dependensi PHP | Manifest mendeklarasikan Laminas Escaper `^2.18`, PSR Log `^3.0`, dan PHPUnit `^10.5.16` atau `^11.2` untuk pengembangan. `vendor/` dan `composer.lock` tidak tersedia di checkout yang diaudit. |
| Antarmuka | AdminLTE 4.0.0-rc7 dengan Bootstrap 5 yang dibundel, CSS portofolio, Inter, dan Bootstrap Icons 1.13.1. jQuery 3.7.1 dan DataTables 1.13.7 dimuat di halaman admin pengalaman. Seluruh aset antarmuka tersebut disajikan secara lokal. |
| Database | Konfigurasi lokal memakai TiDB Cloud melalui MySQLi pada port 4000. Koneksi baca untuk tabel `experience` diverifikasi pada 10 Desember 2026. Verifikasi TLS server masih terbuka. |
| Email dan versi | Layanan email CodeIgniter membaca pengaturan SMTP dari environment. Panduan Gmail tersedia di [ENVIRONMENT.md](ENVIRONMENT.md). Remote `origin` mengarah ke [repository PERSONAL_WEB](https://github.com/Napster230503/PERSONAL_WEB). |
| Kontainer | `Dockerfile` memakai PHP 8.2 dengan Apache dan document root `public/`. `.dockerignore` mengecualikan konfigurasi sensitif dan berkas runtime. Build belum diuji. |

## Arsitektur

- `public/index.php` memulai aplikasi. `app/Config/Routes.php` mendefinisikan rute secara eksplisit dan auto-routing dinonaktifkan.
- `app/Controllers/Home.php` menyajikan halaman publik dan menangani pengiriman pesan. `app/Controllers/Auth.php` menangani autentikasi berbasis tabel `users` dan sesi. `app/Filters/AuthFilter.php` membatasi akses grup rute admin.
- Controller dan model dalam direktori `admin_side/admin_experience/` menangani data tabel `experience`. Setiap baris mewakili satu jabatan dengan primary key `id_experience`. Tabel menyimpan nama perusahaan sebagai teks dan periode dalam dua kolom `varchar(50)`. Tabel memiliki timestamp `created_at` dan `updated_at`.
- `app/Views/` berisi halaman yang dirender di server. Halaman publik, login, dan admin pengalaman berbagi `app/Views/layout/v_template.php`. JavaScript tema, navigasi, dan pengalaman berada di `public/assets/js/`.
- `app/Config/Portfolio.php` menyimpan kartu pratinjau beranda dan path PDF resume. Tombol resume aktif saat PDF publik tersedia di `public/assets/files/fahmi-alamsyah-resume.pdf`.
- Halaman `/projects` memakai `Config\ProjectPortfolio` untuk tiga proyek unggulan awal dan `GitHubRepositories` untuk metadata repositori publik. `ProjectCatalog` menyimpan proyek, subproyek, status publikasi, dan kustomisasi di `writable/project-portfolio/catalog.json`. Thumbnail unggahan disimpan di direktori `thumbnails/` di bawah path tersebut.
- `app/Database/Migrations/` berisi migrasi `users`. `writable/` menampung log, sesi dan data runtime. `tests/` berisi tes contoh bawaan.

## Alur bisnis

1. Tabel `experience` adalah sumber tunggal riwayat kerja. Beranda mengambil maksimal dua entri menurut ID menurun. Halaman `/experience` memakai `ExperienceTimeline` untuk mengelompokkan periode kerja yang bersambung atau tumpang tindih berdasarkan nama perusahaan yang sama setelah normalisasi huruf dan spasi. Jeda kerja menghasilkan kelompok terpisah.
2. Pengunjung mengisi formulir kontak. Controller menerima pesan, mencoba mengirimnya melalui SMTP, lalu mengarahkan pengguna kembali ke halaman kontak dengan notifikasi hasil.
3. Sidebar selalu menampilkan menu **Admin** dengan tautan Admin Experience dan Admin Projects. Menu terbuka saat memuat halaman admin yang sesuai. Filter sesi melindungi panel dan menyimpan tujuan GET admin saat mengarahkan pengunjung ke login. Login yang berhasil memverifikasi hash kata sandi, mengganti ID sesi, dan memakai tujuan tersebut sekali. Login langsung membuka Admin Experience. Percobaan login dibatasi berdasarkan IP. Tombol Sign out hanya tampil saat sesi aktif dan memakai POST dengan token CSRF.
4. Admin menambah perusahaan beserta jabatan pertamanya atau memilih perusahaan existing untuk menambah jabatan. Admin dapat mengedit, mengakhiri, atau menghapus jabatan. Saat menambah jabatan, pilihan menutup jabatan sebelumnya mengharuskan pemilihan jabatan dan tanggal akhir. Kedua perubahan disimpan dalam satu transaksi.
5. Admin mengelola proyek dari **Administrator → Admin Projects**. Proyek manual baru mulai sebagai draft. Repositori GitHub yang terverifikasi publik dapat ditampilkan otomatis dan diatur per proyek. Sinkronisasi menyegarkan metadata repositori dan mempertahankan deskripsi, thumbnail, status, urutan, serta pengaturan publikasi lokal.

Halaman admin pengalaman memakai komponen Bootstrap dan AdminLTE yang sudah tersedia. Daftar dan formulir tampil berdampingan pada layar lebar. Pencarian dapat menyaring baris langsung saat DataTables tidak termuat.

Pada mode **Tambah jabatan**, kolom **Instansi atau perusahaan** memakai daftar perusahaan terdaftar dan mengirim ID referensi perusahaan. Tautan ke `/admin/experience?mode=position` membuka mode tersebut juga ketika skrip admin tidak termuat.

Tanggal baru menerima `YYYY-MM-DD` atau `YYYY-MM`. Format bulan Indonesia dan Inggris lama tetap terbaca. Data bulanan dihitung dari hari pertama atau terakhir bulan sesuai batas periode. Durasi mencakup hari kerja terakhir sampai maksimum tanggal aplikasi saat ini. Periode lama yang batasnya tidak dapat ditentukan tetap tampil sendiri. Pemeriksaan duplikat memakai perusahaan, jabatan, dan kedua batas periode setelah normalisasi.

Tema memakai satu palet berbasis CSS variables. `theme-init.js` mengatur atribut tema sebelum stylesheet halaman dirender. Pilihan Light, Dark, atau System Default tersimpan di `localStorage` dengan kunci `portfolio-theme`. Pada sidebar publik dan admin, tombol hamburger menyimpan pilihan manual desktop dengan kunci `sidebar-state`. Sidebar ringkas melebar sementara saat pointer mouse atau pena yang mendukung hover masuk, atau saat fokus keyboard masuk. Pada desktop, grid bersama mengubah lebar sidebar dan kolom konten melalui satu transisi 220 ms. Escape menutup tampilan sementara. Pada layar kecil, hamburger membuka panel navigasi di atas konten.

Cache repositori GitHub terpisah dari katalog. Daftar publik disegarkan setiap 15 menit dan snapshot lengkap terakhir dapat dipakai hingga 7 hari saat GitHub gagal. Penghapusan repositori dari katalog menyimpan penanda lokal sehingga sinkronisasi tidak menampilkannya kembali. Lihat [ENVIRONMENT.md](ENVIRONMENT.md) untuk konfigurasi GitHub dan lokasi data runtime.

## Keputusan dan arah pengembangan

- Pertahankan CodeIgniter 4 beserta aplikasi yang ada dan kembangkan secara bertahap.
- Pertahankan TiDB Cloud selama konektivitas, TLS, batas penggunaan, dan biayanya sesuai. Perubahan struktur database memerlukan persetujuan pengguna.
- Utamakan pengamanan autentikasi, rahasia, dan formulir sebelum publikasi.
- Gunakan environment atau secret store untuk konfigurasi sensitif saat runtime. Pertahankan pengecualian konfigurasi lokal, log, dan sesi di Git serta konteks build Docker.
- Deployment Render memakai Docker PHP 8.2, Apache di `public/`, serta variabel CI4 berformat underscore. Image mengaktifkan verifikasi sertifikat MySQLi dengan CA sistem. Konfigurasi Apache dan default environment image hanya berlaku di Docker. Sesi, katalog Admin Projects, dan thumbnail lokal tunduk pada filesystem sementara Render Free. Lihat [ENVIRONMENT.md](ENVIRONMENT.md).
- Formulir aplikasi memakai CSRF berbasis sesi. Formulir kontak memvalidasi input, mengirim isi sebagai teks biasa, dan membatasi pengiriman per IP. Endpoint publik pembuatan akun awal telah ditutup.
- Target jangka panjang adalah menyelesaikan CV dan portofolio, mengintegrasikan Codex Cloud dengan GitHub, mengirim notifikasi penyelesaian tugas melalui WhatsApp, dan melakukan deployment dengan hosting serta subdomain gratis. Target biaya tambahan adalah **Rp0**. Integrasi dan hosting tersebut masih berupa target sehingga kelayakan teknis, kuota, dan syarat biaya perlu diverifikasi pada tahap implementasi.

Lihat [PROGRESS.md](PROGRESS.md) untuk kondisi terakhir dan [TODO.md](TODO.md) untuk urutan pekerjaan.
