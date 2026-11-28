# Memory proyek PERSONAL_WEB

## Tujuan

PERSONAL_WEB adalah website CV dan portofolio pribadi Fahmi Alamsyah N. Website menampilkan profil, keahlian, pengalaman kerja, dan kanal kontak. Panel admin digunakan untuk mengelola konten yang akan ditampilkan ke pengunjung.

## Teknologi

| Komponen | Dasar acuan |
|---|---|
| Framework | CodeIgniter 4.7.2 pada checkout `524bdf5`. Framework dimuat dari `system/`. Perubahan dari basis audit `d48c348` hanya menambahkan `Dockerfile`. |
| Runtime lokal | XAMPP dengan PHP CLI 8.2.12 saat audit. `composer.json` mensyaratkan PHP `^8.2` serta ekstensi `intl` dan `mbstring`. `mysqli` digunakan untuk database. |
| Dependensi PHP | Manifest mendeklarasikan Laminas Escaper `^2.18`, PSR Log `^3.0`, dan PHPUnit `^10.5.16` atau `^11.2` untuk pengembangan. `vendor/` dan `composer.lock` tidak tersedia di checkout yang diaudit. |
| Antarmuka | AdminLTE 4.0.0-rc7, Bootstrap 5.3.7 pada layout utama dan 5.3.0 pada login, Bootstrap Icons, jQuery 3.7.1, DataTables 1.13.7, dan SweetAlert2 11. Sejumlah aset dimuat dari CDN. |
| Database | Konfigurasi lokal menunjuk ke TiDB Cloud melalui MySQLi pada port 4000. Konektivitas aktual dan verifikasi TLS server masih perlu diperiksa. |
| Email dan versi | Layanan email CodeIgniter membaca pengaturan SMTP dari environment. Panduan Gmail tersedia di [ENVIRONMENT.md](ENVIRONMENT.md). Remote `origin` mengarah ke [repository PERSONAL_WEB](https://github.com/Napster230503/PERSONAL_WEB). |
| Kontainer | `Dockerfile` memakai PHP 8.2 dengan Apache dan document root `public/`. `.dockerignore` mengecualikan konfigurasi sensitif dan berkas runtime. Build belum diuji. |

## Arsitektur

- `public/index.php` memulai aplikasi. `app/Config/Routes.php` mendefinisikan rute secara eksplisit dan auto-routing dinonaktifkan.
- `app/Controllers/Home.php` menyajikan halaman publik dan menangani pengiriman pesan. `app/Controllers/Auth.php` menangani autentikasi berbasis tabel `users` dan sesi. `app/Filters/AuthFilter.php` membatasi akses grup rute admin.
- Controller dan model dalam direktori `admin_side/admin_experience/` menangani data tabel `experience`. Model mengharapkan primary key `id_experience` serta timestamp `created_at` dan `updated_at`.
- `app/Views/` berisi halaman yang dirender di server. Halaman publik dan admin pengalaman berbagi `app/Views/layout/v_template.php`. Login memiliki view tersendiri. JavaScript pengalaman berada di `public/assets/js/admin_side/experience/`.
- `app/Database/Migrations/` berisi migrasi `users`. `writable/` menampung log, sesi dan data runtime. `tests/` berisi tes contoh bawaan.

## Alur bisnis

1. Pengunjung membuka beranda untuk melihat profil dan keahlian, lalu membuka halaman pengalaman. Entri dari tabel pengalaman muncul dalam urutan simpan terbaru, diikuti empat entri profil lama.
2. Pengunjung mengisi formulir kontak. Controller menerima pesan, mencoba mengirimnya melalui SMTP, lalu mengarahkan pengguna kembali ke halaman kontak dengan notifikasi hasil.
3. Admin masuk melalui `/login` dengan akun yang sudah ada. Aplikasi memverifikasi hash kata sandi, mengganti ID sesi saat login berhasil, dan membatasi percobaan berdasarkan IP. Filter sesi melindungi panel. Logout memakai POST dengan token CSRF.
4. Admin melihat detail pengalaman, menambah entri, mengedit lewat formulir yang sama, dan menghapus setelah konfirmasi. Rute tulis memakai POST dengan autentikasi dan CSRF. Linimasa publik membaca entri terbaru dari tabel yang sama setiap kali halaman dimuat.

Halaman admin pengalaman memakai komponen Bootstrap dan AdminLTE yang sudah tersedia. Daftar dan formulir tampil berdampingan pada layar lebar. Pencarian dapat menyaring baris langsung saat DataTables tidak termuat.

## Keputusan dan arah pengembangan

- Pertahankan CodeIgniter 4 beserta aplikasi yang ada dan kembangkan secara bertahap.
- Pertahankan TiDB Cloud selama konektivitas, TLS, batas penggunaan, dan biayanya sesuai. Perubahan struktur database memerlukan persetujuan pengguna.
- Utamakan pengamanan autentikasi, rahasia, dan formulir sebelum publikasi.
- Gunakan environment atau secret store untuk konfigurasi sensitif saat runtime. Pertahankan pengecualian konfigurasi lokal, log, dan sesi di Git serta konteks build Docker.
- Formulir aplikasi memakai CSRF berbasis sesi. Formulir kontak memvalidasi input, mengirim isi sebagai teks biasa, dan membatasi pengiriman per IP. Endpoint publik pembuatan akun awal telah ditutup.
- Target jangka panjang adalah menyelesaikan CV dan portofolio, mengintegrasikan Codex Cloud dengan GitHub, mengirim notifikasi penyelesaian tugas melalui WhatsApp, dan melakukan deployment dengan hosting serta subdomain gratis. Target biaya tambahan adalah **Rp0**. Integrasi dan hosting tersebut masih berupa target sehingga kelayakan teknis, kuota, dan syarat biaya perlu diverifikasi pada tahap implementasi.

Lihat [PROGRESS.md](PROGRESS.md) untuk kondisi terakhir dan [TODO.md](TODO.md) untuk urutan pekerjaan.
