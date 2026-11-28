# Progres PERSONAL_WEB

Pembaruan dokumentasi 28 November 2026. Perbaikan keamanan ada di working tree branch `development` yang dibuat dari `main`. Commit dasar `development`, `main`, dan `origin/main` sama di `524bdf5`.

## Sinkronisasi Git

- `main` lokal sebelumnya berada di `d48c348` dan tertinggal satu commit tanpa divergensi. Pemeriksaan awal menemukan lima dokumen yang belum dilacak dan berkas terlacak yang bersih.
- `git merge --ff-only origin/main` berhasil tanpa konflik. Setelah sinkronisasi, `HEAD` dan `origin/main` sama-sama menunjuk ke `524bdf5`. `Dockerfile` tersedia sebagai berkas terlacak.
- Hash kelima dokumen cocok dengan kondisi sebelum sinkronisasi. Setelah verifikasi tersebut, empat dokumen catatan proyek diperbarui. `AGENTS.md` tetap utuh dan kelima dokumen masih belum dilacak.
- Dua log lama dikeluarkan dari indeks pada branch `development`. Hash berkas lokal tetap sama. Pada revisi awal cabang ini, berkas sesi runtime sudah tidak berada dalam indeks.

## Kondisi dan fitur

| Area | Status berdasarkan kode |
|---|---|
| Beranda | Profil, foto, keahlian, dan bagian *About Me* tersedia. Tautan unduh CV masih placeholder. |
| Pengalaman publik | Menampilkan data dari tabel yang sama dengan admin, dengan entri terbaru di atas. Empat entri lama tetap tersedia ketika tabel kosong atau kueri gagal. |
| Kontak | Formulir memakai CSRF, validasi server, dan batas laju. SMTP membaca environment dan mengirim pesan teks biasa. Pengiriman aktual belum diverifikasi. |
| Autentikasi | Login akun yang sudah ada memakai verifikasi hash, pesan gagal seragam, batas laju, dan regenerasi ID sesi. Logout hanya melalui POST dengan CSRF. Rute pembuat akun awal telah dihapus. |
| Admin pengalaman | Daftar memiliki aksi detail, edit, dan hapus. Detail dan konfirmasi hapus menggunakan dialog. Edit mengisi formulir dari baris terpilih dan menyimpan perubahan ke ID yang sama. |
| Portofolio proyek | Tautan admin masih placeholder. Halaman publik proyek dan pengelolaan proyek belum tersedia. |
| Halaman uji | Rute `/test` masih ditampilkan di sidebar dan menyertakan footer dua kali. |
| Dokumentasi | Lima dokumen di root dibuat untuk menyimpan panduan kerja, konteks, kondisi, backlog, dan riwayat proyek. |

## Temuan utama audit

- Konfigurasi lokal masih menunjuk ke TiDB Cloud. Log lama mencatat kegagalan koneksi. Skema produksi, konektivitas saat ini, dan verifikasi sertifikat server belum dikonfirmasi. Migrasi lokal hanya mendefinisikan tabel `users`; migrasi `experience` belum tersedia.
- `.gitignore` dan `.dockerignore` mencakup konfigurasi sensitif, log, dan sesi runtime. `.dockerignore` mempertahankan berkas penanda direktori kerja.
- Tabel admin melakukan escaping terpisah untuk teks dan atribut HTML. Pesan kilat juga di-escape. Header keamanan bawaan CodeIgniter aktif.
- Kredensial SMTP dan kata sandi akun awal telah dikeluarkan dari source code di working tree. Snapshot historis masih memuat kredensial dan berkas sesi. Rotasi, peninjauan akun terdampak, dan penanganan riwayat masih terbuka.

## Pengujian dan verifikasi

| Pemeriksaan | Hasil |
|---|---|
| Lint PHP | 84 berkas PHP di `app/`, `public/`, dan `tests/` lulus. |
| PHPUnit | Runner bawaan XAMPP gagal karena tidak kompatibel dengan PHP 8.2. Suite lulus memakai PHPUnit 11.5.58 dalam salinan terisolasi, dengan 5 tes dan 6 asersi. PHP CLI masih melaporkan konfigurasi OpenSSL ganda. |
| Smoke test HTTP | Lulus untuk halaman publik, header keamanan, blokir rute lama, CSRF, login gagal dan berhasil, regenerasi sesi, akses serta simpan pengalaman, escaping teks dan atribut, logout, dan batas laju. Menggunakan PHP lokal serta SQLite khusus pengujian. |
| SMTP | Validasi kontak, konfigurasi yang belum terisi, pembacaan environment, dan respons sukses serta gagal lulus dengan layanan tiruan. Pengiriman ke penyedia SMTP aktual belum diuji. |
| Tampilan admin pengalaman | Lint view PHP, pemeriksaan sintaks JavaScript, smoke test HTTP, dan 5 tes PHPUnit lulus. Chrome headless pada 1440 px dan 390 px memverifikasi tata letak, fokus formulir, pengosongan isian, pencarian tanpa CDN, dan tampilan daftar kosong pada data uji. |
| Penyempurnaan tabel dan formulir | Lint PHP, pemeriksaan sintaks JavaScript, dan smoke test HTTP lulus. Chrome headless pada 1250 px dengan sidebar terbuka memverifikasi lebar kolom, pembungkusan nama panjang, warna baris selang-seling, garis pemisah, dan batas isian 2 px. Tata letak 390 px juga lulus. |
| Pemeriksaan CRUD pengalaman | Pada 28 November 2026, penambahan entri dan pembacaan kembali di admin lulus dengan SQLite terisolasi. Halaman publik tetap menampilkan empat entri statis. Rute edit dan hapus belum tersedia. |
| Integrasi tambah ke halaman publik | Lint pada berkas yang diubah, 5 tes PHPUnit, dan smoke test HTTP lulus. Satu penyimpanan menambah satu bagian publik untuk pengunjung tanpa login. Uji juga memverifikasi escaping, deskripsi multibaris, penempatan terbaru di atas, serta tampilan lama saat kueri gagal. |
| Verifikasi dengan TiDB aktif | Dengan persetujuan pengguna, satu entri berlabel `Data Uji Integrasi Portofolio` disimpan melalui model pengalaman. Pembacaan ulang mengonfirmasi ID `120001`. Halaman publik lokal menampilkan entri tersebut tepat sekali di bagian teratas. |
| CRUD lengkap di lingkungan uji | Lint PHP, pemeriksaan sintaks JavaScript, 5 tes PHPUnit, dan smoke test HTTP lulus. Chrome headless memverifikasi dialog detail, isian edit dan pembatalannya, serta dialog konfirmasi hapus. Uji HTTP memverifikasi perubahan publik, perlindungan CSRF, penghapusan, dan pesan ketika ID tidak ditemukan. |
| Edit dan hapus dengan TiDB aktif | Dengan persetujuan pengguna, sesi pengujian terisolasi menjalankan rute POST admin untuk memperbarui lalu menghapus hanya ID `120001`. Halaman publik menampilkan hasil edit tepat sekali. Setelah hapus, entri hilang dari admin dan publik, dan urutan entri lainnya tetap sama. |
| Layanan aktual | TiDB aktif, HTTPS produksi, Docker build, dan deployment tidak diuji. |

Lihat [TODO.md](TODO.md) untuk temuan yang masih terbuka.
