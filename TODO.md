# Pekerjaan PERSONAL_WEB

## P0 — Keamanan sebelum publikasi

- [ ] Dapatkan persetujuan untuk merotasi kredensial TiDB dan SMTP, mengganti kata sandi admin terdampak, mencabut akses lama, dan meninjau sesi serta akun yang pernah dibuat.
- [ ] Isi parameter SMTP di environment sesuai [ENVIRONMENT.md](ENVIRONMENT.md) dan lakukan uji kirim aktual setelah ada izin.
- [x] Pindahkan konfigurasi SMTP ke environment dan hapus kredensial hardcoded serta rute publik pembuatan akun awal.
- [ ] Tentukan prosedur provisioning akun jika diperlukan dan ajukan constraint unik untuk `username` setelah meninjau kemungkinan duplikat.
- [x] Tinjau riwayat terkait paparan, abaikan berkas sensitif dan runtime, serta keluarkan dua log dari indeks dengan berkas lokal tetap utuh.
- [ ] Koordinasikan penanganan kredensial dan sesi dalam riwayat Git. Penulisan ulang riwayat memerlukan persetujuan terpisah.
- [x] Terapkan escaping HTML dan atribut pada tabel pengalaman serta pesan kilat. Uji tanda kutip, karakter HTML, dan teks multibaris.
- [x] Aktifkan CSRF berbasis sesi untuk formulir, pindahkan logout ke POST, regenerasi sesi saat login berhasil, samakan pesan gagal, dan batasi percobaan login.
- [x] Validasi input kontak di server, kirim pesan sebagai teks biasa, dan batasi laju pengiriman.
- [ ] Verifikasi konfigurasi TLS TiDB di lingkungan yang diizinkan. Siapkan HTTPS, cookie `Secure`, document root `public/`, dan URL dasar per lingkungan sebelum deployment.
- [x] Tambahkan `.dockerignore` untuk mengecualikan `.env`, `.git/`, log, dan sesi runtime.
- [x] Siapkan Dockerfile dan dokumentasikan environment runtime Render dengan verifikasi sertifikat TiDB.
- [ ] Jalankan build dan smoke test kontainer pada mesin dengan Docker. Setelah deployment disetujui, verifikasi layanan Render dan cipher TiDB dari runtime Render.
- [ ] Cocokkan advisori CodeIgniter dengan versi yang digunakan, perbarui ke rilis perbaikan yang kompatibel, lalu uji kembali alur publik dan admin.

## P1 — Bug dan penyelesaian alur pengalaman

- [x] Tinjau perbedaan dan sinkronkan checkout lokal dengan `origin/main`. Fast-forward ke `524bdf5` hanya membawa `Dockerfile`. Temuan audit aplikasi tetap berlaku.
- [x] Perbarui tampilan admin pengalaman, termasuk pencarian, daftar kosong, dan pengosongan formulir dengan tombol reset bawaan.
- [x] Tampilkan menu Admin untuk semua pengunjung dan lanjutkan ke halaman admin yang dipilih setelah login. Filter sesi tetap melindungi panel.
- [x] Tambahkan aksi detail, edit, dan konfirmasi hapus. Lindungi rute tulis dengan autentikasi dan CSRF.
- [x] Bedakan tambah dan edit melalui rute terpisah. Tolak isian yang tidak valid dan tampilkan hasil operasi serta pesan data tidak ditemukan.
- [x] Tampilkan kondisi kosong di luar DataTables dan batasi gulir horizontal ke area tabel pada layar kecil.
- [ ] Dokumentasikan skema aktual `users` dan `experience` melalui pemeriksaan yang disetujui. Ajukan migrasi `experience`, rollback, dan perubahan indeks untuk persetujuan sebelum mengubah struktur database.
- [x] Hubungkan linimasa publik ke tabel pengalaman, tampilkan entri terbaru di atas, dan uji bahwa satu penambahan menghasilkan satu bagian baru.
- [x] Uji bahwa edit dan hapus langsung tercermin di halaman publik dengan database terisolasi.
- [x] Hapus sumber pengalaman statis dari linimasa dan pratinjau beranda. Verifikasi empat record TiDB dengan SELECT serta uji kondisi tabel kosong dan kueri gagal.
- [x] Kelompokkan jabatan per periode kerja berkelanjutan. Uji durasi overlap, perpindahan dan peran paralel, pengisian perusahaan existing, pengakhiran jabatan, dan pencegahan duplikat pada SQLite.
- [x] Gunakan dropdown pada kolom instansi untuk **Tambah jabatan** dan verifikasi tautannya saat skrip admin tidak termuat.
- [x] Perbaiki footer ganda pada `/test` dan keluarkan tautan uji dari sidebar.
- [ ] Tentukan apakah rute uji dan demo AdminLTE masih diperlukan sebelum rilis publik.
- [ ] Periksa deklarasi ekstensi OpenSSL ganda pada PHP XAMPP.

## P2 — Lengkapi CV dan portofolio

- [x] Selesaikan redesign portofolio dan admin dengan tema Light, Dark, dan System Default.
- [x] Tambahkan hover sementara dan navigasi keyboard pada sidebar ringkas dengan grid yang menyesuaikan lebar konten di desktop dan overlay pada layar kecil.
- [x] Tambahkan halaman `/projects` dari konten publik yang terverifikasi, termasuk dua kontribusi web dari riwayat pengalaman.
- [ ] Siapkan PDF resume yang boleh dipublikasikan di `public/assets/files/fahmi-alamsyah-resume.pdf`. Beranda menampilkan status *Coming Soon* saat PDF belum tersedia.
- [x] Tampilkan tiga Featured Projects, tiga subproyek Kiranaku, dan daftar repositori GitHub publik yang dapat dicari dan disaring.
- [x] Tambahkan Admin Projects untuk pengelolaan proyek, subproyek, publikasi, thumbnail, dan sinkronisasi GitHub dengan penyimpanan di `writable/`.
- [ ] Ganti placeholder J.A.R.V.I.S. dan lengkapi daftar sertifikat setelah materi publik tersedia.
- [ ] Tambahkan tes untuk akses admin, tambah/edit/hapus pengalaman, data kosong, kegagalan simpan, dan validasi kontak.

## P3 — Integrasi dan deployment

- [ ] Verifikasi akses dan prasyarat integrasi Codex Cloud dengan repository GitHub. Siapkan lingkungan pengujian dengan konfigurasi rahasia yang sesuai.
- [ ] Evaluasi metode resmi untuk notifikasi WhatsApp beserta izin, kuota, dan biaya. Aktifkan pengiriman setelah pengguna menyetujui metode dan tujuan notifikasi.
- [ ] Evaluasi hosting serta subdomain gratis yang mendukung PHP sesuai versi proyek, ekstensi MySQLi, HTTPS, rewrite CodeIgniter, dan koneksi keluar ke TiDB serta layanan email.
- [ ] Verifikasi apakah batas layanan memenuhi target biaya tambahan Rp0 dan pertahankan TiDB Cloud selama memenuhi kebutuhan. Lakukan deployment hanya setelah ada instruksi pengguna.
