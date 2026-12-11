# Riwayat perubahan PERSONAL_WEB

Riwayat aplikasi menggunakan tanggal commit Git yang tercatat. Entri aktivitas lokal menggunakan tanggal pelaksanaan dan mencatat perubahan dokumentasi yang belum di-commit.

## 2026-12-11

- Menyiapkan image Docker PHP 8.2 untuk Render dengan dependensi produksi, port dinamis, document root `public/`, dan verifikasi sertifikat TiDB.
- Mengembalikan menu Admin untuk pengunjung tanpa sesi dan melanjutkan ke halaman admin yang dipilih setelah login.

## 2026-12-10

- Mengelompokkan Admin Experience dan Admin Projects dalam menu Admin yang dapat dibuka dan ditutup oleh pengguna yang sudah masuk.
- Mengubah hover sidebar desktop agar kolom sidebar dan konten menyesuaikan lebar bersama. Sidebar pada layar kecil tetap menggunakan overlay.
- Menambahkan sidebar ringkas yang melebar sementara saat di-hover atau mendapat fokus keyboard, dengan animasi 220 ms di atas konten. Hamburger tetap mengatur mode manual.
- Menambahkan tiga Featured Projects, subproyek Kiranaku, daftar repositori publik GitHub dengan cache dan filter, serta Admin Projects untuk publikasi, unggahan thumbnail, dan sinkronisasi.
- Mengganti kolom instansi di mode **Tambah jabatan** dengan dropdown perusahaan yang sudah terdaftar.
- Mengelompokkan linimasa Work Experience per periode kerja di perusahaan, menampilkan durasi gabungan dan jabatan aktif, serta menambah alur admin untuk memilih perusahaan existing dan mengakhiri jabatan secara eksplisit. Tabel `experience` tetap memakai satu record per jabatan.
- Menampilkan tautan Admin Experience di sidebar sebelum dan sesudah login. Tujuan tautan mengikuti status sesi.
- Menghapus penggabungan pengalaman statis dari linimasa publik dan pratinjau. Keduanya membaca tabel `experience` dan menampilkan pesan khusus saat data kosong atau gagal dimuat. SELECT TiDB dan GET lokal mengonfirmasi empat entri asli tampil sekali masing-masing.
- Membuat ulang tampilan beranda, pengalaman, kontak, login, dan admin pengalaman dalam layout portofolio yang memakai AdminLTE, Bootstrap, dan aset lokal.
- Menambahkan preferensi tema yang tersimpan, menu mobile, dan mode sidebar ringkas.
- Menambahkan rute `/projects`, pratinjau pengalaman berbasis database di beranda, dan linimasa ringkas. Rute `/test` memakai footer bersama satu kali.
- Menambahkan batas input di formulir kontak, indikator pengiriman, serta notifikasi bertema termasuk respons pembatasan laju HTTP 429.
- Menyimpan screenshot sebelum dan sesudah di [docs/screenshots](docs/screenshots). Tampilan awal mengikuti referensi [Tabler](https://tabler.io/), [demo Tabler](https://preview.tabler.io/), [shadcn/ui](https://ui.shadcn.com/), dan [portofolio developer di Dribbble](https://dribbble.com/search/developer-portfolio).

## 2026-11-28

- Menambahkan `AGENTS.md`, `MEMORY.md`, `PROGRESS.md`, `TODO.md`, dan `CHANGELOG.md` untuk mendokumentasikan aturan kerja, konteks proyek, kondisi yang telah diperiksa, rencana pengembangan, dan riwayat perubahan. Entri dokumentasi ini belum di-commit.
- Menyinkronkan `main` lokal dari `d48c348` ke `524bdf5` dengan fast-forward. Memverifikasi bahwa kedua referensi sama, `Dockerfile` terlacak, dan kelima dokumen tetap utuh. Memperbarui catatan sinkronisasi dan risiko konteks build Docker.
- Membuat branch lokal `development` dari `main` yang sama dengan `origin/main`. Memindahkan pengaturan SMTP ke environment, mendokumentasikannya di `ENVIRONMENT.md`, serta menghapus kredensial hardcoded dan endpoint publik pembuatan akun awal.
- Mengaktifkan CSRF berbasis sesi dan header keamanan. Melindungi logout dengan POST dan token, meregenerasi ID sesi saat login, serta menambahkan validasi kontak, pembatasan laju, dan escaping keluaran.
- Memperketat `.gitignore` dan menambahkan `.dockerignore`. Menghentikan pelacakan dua log runtime dengan mempertahankan isi berkas lokal. Seluruh perubahan keamanan masih lokal.
- Meluluskan lint 84 berkas PHP, PHPUnit dengan 5 tes, serta smoke test HTTP dan SMTP tiruan di lingkungan terisolasi.
- Memperbarui halaman admin pengalaman dengan tata letak Bootstrap responsif, pencarian berbahasa Indonesia, keadaan daftar kosong, dan formulir tambah yang lebih ringkas.
- Memperkecil kolom Periode dan menumpuk tanggal untuk memberi ruang lebih pada Jabatan dan Instansi. Menambahkan warna baris selang-seling, garis pemisah, dan batas isian formulir yang lebih tegas.
- Menghubungkan halaman Experience publik ke tabel pengalaman admin agar setiap entri yang tersimpan tampil sebagai bagian baru, dengan empat pengalaman lama tetap tersedia.
- Menambahkan kolom ACTION pada admin pengalaman. Ikon mata membuka detail, pensil mengisi formulir edit, dan tempat sampah membuka dialog konfirmasi. Penyimpanan edit dan penghapusan memakai rute POST berproteksi CSRF.
- Menambahkan garis vertikal antarkolom Daftar Pengalaman dan mempertegas bingkai pencarian.

## 2026-10-12

- Menambahkan `Dockerfile` berbasis PHP 8.2 dan Apache dengan document root di `public/` (`524bdf5`).

## 2026-04-25

- Mengubah konfigurasi durasi sesi (`4ab7f73`).
- Merapikan header bersama dan menghapus sejumlah berkas sesi yang sebelumnya terlacak (`2942f94`).
- Memperbarui tampilan admin pengalaman dan menambahkan JavaScript untuk aksi pada tabel dan formulir (`933d2ff`).
- Menambahkan halaman uji beserta rute, metode controller, dan tautan di sidebar (`d48c348`).

## 2026-04-18

- Memperbarui tabel dan alur penyimpanan admin pengalaman, termasuk controller, model, rute, view, dan aset JavaScript terkait (`5168826`).

## 2026-04-16

- Menambahkan login, filter akses, halaman admin pengalaman, dan migrasi tabel pengguna (`1512d15`).
- Menghentikan pelacakan `.env` dan memperbarui aturan ignore (`351b6e7`).
- Memperbarui rute, konfigurasi sesi, dan controller autentikasi (`77f04f8`).

## 2026-04-10

- Memperbarui tampilan halaman pengalaman (`99bec1e`, `2b500fa`).
- Menambahkan dan memperbarui alur pengiriman email dari halaman kontak (`ade9a53`, `714e488`).
- Memperbarui header dan CSS (`59a3828`, `8ffd7f4`).

## 2026-04-09

- Memindahkan proyek PHP native ke CodeIgniter 4 berdasarkan catatan commit awal (`d9b9539`).
- Menambahkan halaman pengalaman dan mengubah berkas pendukung (`a047aea`).
