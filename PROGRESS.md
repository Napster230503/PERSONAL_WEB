# Progres PERSONAL_WEB

## Persiapan Docker untuk Render · 11 Desember 2026

Dockerfile memasang dependensi produksi Composer dan ekstensi PHP pada arsitektur yang sama dengan runtime. Apache memakai document root `public/`, rewrite, `PORT`, dan batas tiga worker. Folder `writable/` dibuat dengan pemilik proses PHP. File sensitif dikecualikan dari build context dan image runtime hanya menyalin direktori aplikasi yang diperlukan. Pengaturan dashboard dan batasan paket Free dicatat di [ENVIRONMENT.md](ENVIRONMENT.md).

Lint PHP, validasi Composer, pemetaan variabel underscore, regresi PHPUnit (17 tes dan 65 asersi), serta GET login XAMPP (HTTP 200) lulus. Parser Apache XAMPP juga menerima konfigurasi dari Dockerfile dengan `PORT=10000` dan jalur document root yang disesuaikan untuk pengujian Windows. Pengujian baca dari XAMPP ke TiDB Cloud dengan verifikasi sertifikat aktif menemukan cipher TLS pada sesi. Build dan runtime Docker belum diverifikasi karena Docker CLI tidak tersedia di mesin ini. Deployment Render belum dijalankan.

## Menu Admin dan tujuan setelah login · 11 Desember 2026

Kondisi sesi sebelumnya menyembunyikan seluruh submenu Admin. Menu sekarang tampil sebelum dan sesudah login, sedangkan Sign out tetap mengikuti sesi. Filter admin menyimpan tujuan GET beserta query di sesi. Login berhasil memakai tujuan itu sekali, dengan Admin Experience sebagai tujuan default. Pengiriman formulir yang tertolak tetap harus diulang dari halaman admin.

Regresi HTTP dengan SQLite memverifikasi menu publik, Sign out pada sesi aktif, redirect Admin Projects ke login dan kembali ke Projects, akses langsung dengan sesi aktif, serta simulasi sesi kedaluwarsa dan pemulihan query Admin Experience. Lint PHP lulus.

## Submenu Admin di sidebar · 10 Desember 2026

Sidebar memakai elemen `details` dan `summary` untuk menu Admin. Menu ditutup secara default pada halaman publik dan terbuka saat memuat halaman admin yang sesuai. Saat desktop diringkas, submenu disembunyikan melalui CSS sehingga keadaan terbuka atau tertutup dipertahankan saat hover berikutnya. Kondisi sesi yang sama dengan filter autentikasi menentukan visibilitas menu.

Chrome pada 1440 dan 390 px memverifikasi visibilitas untuk pengunjung dan admin, pengalihan akses langsung tanpa sesi, toggle, indikator aktif setelah memuat ulang, preferensi mode ringkas, hover dengan pergeseran konten, Light dan Dark Mode, serta navigasi ke Admin Projects dari panel mobile. Pengujian login memakai SQLite. Lint PHP lulus dan PHPUnit lulus dengan 17 tes dan 65 asersi.

## Perbaikan layout hover sidebar desktop · 10 Desember 2026

Panel hover sebelumnya melebar di atas kolom grid yang tetap ringkas. Kini `--sidebar-width` menentukan lebar kolom grid untuk mode ringkas, hover, dan terbuka permanen. Sidebar mengikuti lebar kolomnya, sehingga header, konten, dan footer menyesuaikan ruang dalam transisi 220 ms yang sama. JavaScript tetap mengelola hover, fokus, dan preferensi manual. Pada viewport kecil, hamburger membuka overlay.

Regresi Chrome pada desktop 1440 px mencakup sinkronisasi sidebar dan konten selama animasi, mouse leave, hamburger, preferensi, Tab, Escape, tiga tema, dan navigasi admin dengan SQLite. Pada 992 px, header, konten, dan footer mengikuti kedua lebar sidebar tanpa scroll horizontal pada beranda, Experience, Projects, Contact, login, Admin Experience, dan Admin Projects. Pengujian emulasi sentuh lulus pada 390, 820, dan 1100 px. PHPUnit lulus dengan 17 tes dan 65 asersi.

## Sidebar Expand on Hover · 10 Desember 2026

Sidebar publik dan admin memakai layout portofolio bersama. Hover bawaan AdminLTE bergantung pada kelas dan struktur menu `PushMenu`, sementara layout ini sudah mengelola grid, preferensi, dan panel mobile sendiri. Transisi 220 ms diterapkan pada panel sidebar. Kolom grid tetap selebar mode ringkas selama hover atau fokus keyboard. Preferensi `sidebar-state` disimpan saat tombol hamburger mengubah mode desktop.

| Pemeriksaan | Hasil |
|---|---|
| Chrome desktop 1440 px | Mode permanen dan ringkas, hover dan mouse leave, perpindahan pointer ke area label, indikator menu aktif, Tab, Enter, Escape, dan preferensi lintas halaman lulus. Posisi horizontal konten tetap 72 px sebelum, selama, dan sesudah hover. |
| Chrome dan tema | Light, Dark, dan System Default lulus. Navigasi dari Work Experience ke Projects serta login dan navigasi Admin Experience ke Admin Projects lulus dengan SQLite dan katalog uji. |
| Chrome emulasi sentuh | Hamburger dan tombol tutup lulus pada 390 dan 820 px. Pada 1100 px, ketukan ikon menavigasi halaman tanpa membuka hover. Escape, backdrop, dan pemulihan fokus panel mobile juga lulus. |
| Regresi otomatis | Pemeriksaan sintaks JavaScript lulus. PHPUnit lulus dengan 17 tes dan 65 asersi. |

## Featured Projects dan integrasi GitHub · 10 Desember 2026

- Halaman Projects menampilkan J.A.R.V.I.S., Kirana Megatara Web Portal dengan tiga subproyek Kiranaku, dan Baron Multi Niaga Company Profile. J.A.R.V.I.S. berstatus **In Development** dan memakai placeholder thumbnail. Bagian **Other GitHub Projects** memuat repositori publik dari akun yang dikonfigurasi, termasuk PERSONAL_WEB, dengan indikator fork dan arsip bila tersedia.
- REST API dibaca sesuai tautan pagination. Cache GitHub memakai jeda percobaan ulang saat koneksi gagal atau batas laju tercapai. Hanya repositori publik milik akun yang cocok diterima. [Repositori pengguna](https://docs.github.com/en/rest/repos/repos#list-repositories-for-a-user) [Pagination](https://docs.github.com/en/rest/using-the-rest-api/using-pagination-in-the-rest-api) [Batas laju](https://docs.github.com/en/rest/using-the-rest-api/rate-limits-for-the-rest-api)
- Audit SELECT metadata TiDB menemukan tabel `experience`, `migrations`, dan `users`. Admin Projects memakai katalog JSON di `writable/` untuk menyimpan proyek, subproyek, publikasi, dan penyesuaian lokal. Unggahan thumbnail divalidasi dan disajikan melalui rute yang memeriksa status publikasi. Rute tulis admin memakai autentikasi dan CSRF.

| Pemeriksaan | Hasil |
|---|---|
| PHPUnit | 17 tes dan 65 asersi lulus. Mencakup pagination, repositori duplikat dan privat, pengecualian JARVIS, cache, rate limit, timeout, subproyek, publikasi, dan pelestarian pengaturan saat metadata berubah. |
| HTTP dan lingkungan uji | Otorisasi, CSRF, CRUD proyek dan subproyek, draft, publish/unpublish, penolakan unggahan yang bukan gambar, dan visibilitas thumbnail lulus. Sinkronisasi dengan API GitHub publik mempertahankan deskripsi, status, dan thumbnail serta penanda proyek terhapus. Rute beranda, pengalaman, kontak, dan halaman uji tetap dapat diakses. Autentikasi dan Experience memakai SQLite. Katalog proyek memakai direktori `writable/` pada salinan uji. |
| Chrome | Data GitHub publik aktual, indikator loading, filter pencarian, filter teknologi dan kategori, serta subproyek yang dapat dibuka lulus. Tampilan diuji pada 1440 dan 390 px, termasuk Light, Dark, System Theme, dan navigasi Admin Projects. |
| Lint | Lint 16 berkas PHP dan sintaks JavaScript proyek lulus. |

Screenshot tersedia untuk [Featured Projects](docs/screenshots/projects-featured-desktop.webp), [Other GitHub Projects](docs/screenshots/projects-github-desktop.webp), [mobile gelap](docs/screenshots/projects-mobile-dark.webp), dan [Admin Projects](docs/screenshots/admin-projects-desktop.webp).

## Pemilihan instansi untuk jabatan baru · 10 Desember 2026

Mode **Tambah jabatan** menampilkan satu kolom **Instansi atau perusahaan** berbentuk dropdown. Formulir mengirim referensi perusahaan terpilih dan controller tetap menggunakan data perusahaan dari database. Tautan **Tambah jabatan** juga dapat membuka mode tersebut melalui GET ketika skrip admin tidak termuat.

Lint PHP, pemeriksaan sintaks JavaScript, serta 11 tes PHPUnit dengan 36 asersi lulus. Pengujian Chrome di desktop dan 390 px memverifikasi fokus dropdown, tampilan satu kolom, dan penyimpanan jabatan ke perusahaan terpilih pada SQLite, termasuk saat skrip admin diblokir.

## Linimasa pengalaman per perusahaan · 10 Desember 2026

- Audit TiDB menggunakan SELECT pada metadata dan data periode. Tabel `experience` memiliki primary key `id_experience`, nama perusahaan dan jabatan `varchar(255)`, serta tanggal mulai dan akhir `varchar(50)`. Tanggal akhir dapat bernilai NULL. Data lama berisi nama bulan Inggris dan Indonesia serta penanda `Present`.
- Linimasa `/experience` menampilkan perusahaan sekali per periode kerja berkelanjutan. Jabatan ditampilkan dari tanggal mulai terbaru, masing-masing dengan periode dan deskripsi. Jabatan aktif diberi indikator **Current Position**. Durasi memakai gabungan kalender dari interval yang tersambung, dengan batas akhir dihitung inklusif dan penghitungan berhenti pada tanggal aplikasi saat ini.
- Admin menyediakan **Tambah perusahaan**, **Tambah jabatan** dari perusahaan existing, **Edit jabatan**, **Akhiri jabatan**, dan **Hapus jabatan**. Pilihan mengakhiri jabatan lama pada promosi disimpan dalam transaksi yang sama dengan penambahan jabatan baru. Jalur MySQLi memakai kunci per tabel agar pemeriksaan duplikat dan penyimpanan berjalan berurutan. [Dokumentasi fungsi penguncian TiDB Cloud](https://docs.pingcap.com/tidbcloud/locking-functions/)

| Pemeriksaan | Hasil |
|---|---|
| PHPUnit | 11 tes dan 36 asersi lulus. Mencakup jabatan tunggal, jabatan paralel, jeda kerja, nama mirip, tanggal lama, promosi, pencegahan duplikat, dan rollback ketika penambahan gagal. |
| HTTP SQLite | Rute publik dan pratinjau beranda, login, autentikasi, CSRF, tambah perusahaan dan jabatan, edit, akhiri, hapus, penolakan jabatan lama dari perusahaan berbeda, serta rollback duplikat lulus. |
| Chrome | Light Mode, Dark Mode, dan System Theme pada 1440 px dan 390 px lulus. Formulir memuat nama perusahaan, menampilkan opsi mengakhiri jabatan sebelumnya, dan membuka dialog edit, akhir jabatan, serta hapus melalui menu admin. |
| Lint | Sepuluh berkas PHP lulus lint. Pemeriksaan sintaks JavaScript admin dan `git diff --check` lulus. |
| Lingkungan aktif | Pemeriksaan TiDB dibatasi pada SELECT. Semua pengujian tulis memakai SQLite terisolasi. |

## Tautan Admin Experience di sidebar · 10 Desember 2026

Tautan **Administrator → Admin Experience** tersedia di sidebar publik. Tautan membuka halaman login ketika sesi belum aktif dan halaman pengelolaan pengalaman ketika sesi aktif. Indikator menu aktif mengikuti halaman tujuan. Akses langsung ke panel admin tetap memerlukan autentikasi.

Lint PHP, 5 tes PHPUnit dengan 6 asersi, serta pengujian HTTP pada salinan SQLite lulus. Pengujian mencakup keberadaan tautan di halaman publik, tujuan tautan sebelum login dan setelah logout, tujuan ketika sesi aktif, indikator menu aktif, dan pengalihan dari rute admin ketika sesi belum aktif.

## Koreksi duplikasi Work Experience · 10 Desember 2026

| Lapisan yang diperiksa | Temuan |
|---|---|
| Controller publik | `Home::workHistory()` selalu menggabungkan hasil kueri dengan empat entri profil lama dari `Portfolio::pastExperience`. Empat baris database menghasilkan delapan kartu. Versi sebelum redesign juga menyertakan entri lama di view setelah hasil kueri. |
| Model dan query | Model admin dan publik memakai tabel `experience` dengan primary key `id_experience`. Kueri publik membaca satu tabel dengan urutan ID menurun, tanpa JOIN. SELECT TiDB menemukan empat ID, masing-masing pada instansi yang berbeda. |
| View dan fallback | Partial membuat satu kartu per elemen yang diterima. Deskripsi di tiap pasangan berbeda karena hasil database dan teks lama dipelihara di sumber yang terpisah. Penggabungan menjalankan jalur data lama bahkan ketika kueri berhasil. |
| Seeder dan migration | Aplikasi memiliki migrasi `users` dan direktori seeder kosong. Seeder serta migrasi contoh pada suite pengujian menggunakan tabel `factories`. |

| ID TiDB | Instansi |
|---:|---|
| 90003 | PT CBA Chemical Industry |
| 90002 | PT Kirana Megatara |
| 90001 | PT Baron Multi Niaga |
| 1 | CEP-CCIT FTUI |

Sumber pengalaman statis telah dihapus. Linimasa menampilkan seluruh record dari tabel `experience` dan pratinjau beranda mengambil maksimal dua. Hasil kosong dan kegagalan kueri menampilkan pesan yang sesuai. Audit TiDB terbatas pada SELECT, dengan verifikasi melalui rute GET publik lokal.

| Pemeriksaan | Hasil |
|---|---|
| Reproduksi dan verifikasi | Salinan SQLite dari kode sebelum perbaikan menampilkan delapan kartu dari empat record. GET `/experience` dengan TiDB aktif setelah perbaikan menampilkan empat kartu dan beranda menampilkan dua. |
| Regresi HTTP SQLite | Urutan, deskripsi asli, escaping, autentikasi, CSRF, validasi, dan CRUD lulus. Dua peran sah pada instansi yang sama tetap tampil. |
| Keadaan kosong dan kueri gagal | Kedua pesan tampil pada beranda dan `/experience` dalam pengujian HTTP SQLite, dengan `DBDebug=false`. Kedua keadaan tidak menghasilkan kartu pengalaman. |
| Chrome | Linimasa Light dan Dark lulus pada 1440 px dan 390 px. Pencarian, dialog detail, pengisian dan reset edit, pembatalan hapus, serta login/logout lulus. Pilihan tema bertahan setelah berpindah halaman dan logout. |
| Lint dan PHPUnit | Tiga berkas PHP yang diubah lulus lint PHP 8.3.31 dan `git diff --check` lulus. PHPUnit 11.5.58 lulus dengan 5 tes dan 6 asersi. |

## Redesign portofolio · 10 Desember 2026

- Checkout dimulai dari `main` yang bersih. Setelah `git fetch origin`, branch lokal `development` mengikuti `origin/development` di `52dcb6e` dengan divergensi `0 / 0`. Perubahan redesign tersedia di working tree.
- Beranda, proyek, pengalaman, kontak, login, dan admin pengalaman memakai layout bersama serta aset lokal. Pada redesign awal, sidebar hanya menampilkan menu admin ketika sesi aktif. PDF resume, detail J.A.R.V.I.S., dan sertifikat menunggu materi publik.
- Pada redesign awal, pratinjau dan linimasa publik membaca model pengalaman yang sama dengan admin dan masih menyertakan catatan profil lama. Rute `/test` tetap dapat diakses dengan satu footer.

| Pemeriksaan | Hasil |
|---|---|
| Lint dan regresi otomatis | Lint PHP 8.3.31 lulus pada 89 berkas di `app/`, `public/`, dan `tests/`. Sintaks JavaScript aplikasi dan `git diff --check` lulus. PHPUnit 11.5.58 lulus dengan 5 tes dan 6 asersi. |
| HTTP dan SQLite terisolasi | Rute publik, header keamanan, pembatasan akses admin, login gagal dan berhasil, regenerasi sesi, CSRF, logout, serta validasi dan CRUD pengalaman lulus. Tambah, edit, dan hapus terlihat pada halaman publik. |
| Kontak dan aset | Validasi server, respons sukses dan gagal dengan layanan email tiruan, respons HTTP 429 beserta `Retry-After`, dan aset lokal lulus. |
| Chrome desktop dan mobile | Light, Dark, dan System Default lulus. Pilihan berlaku sejak frame pertama dan bertahan setelah navigasi, reload, login, dan logout. Verifikasi juga mencakup sidebar, reduced motion, indikator kontak, pencarian, paginasi, detail, edit, konfirmasi hapus, dan tata letak pada 320–1440 px. |
| Lingkungan aktif | Verifikasi runtime memakai SQLite dan layanan email tiruan pada salinan proyek. Koneksi TiDB aktif dan pengiriman SMTP aktual belum diuji untuk redesign ini. |

Screenshot tersedia untuk [beranda sebelum](docs/screenshots/beranda-sebelum.webp), [beranda terang](docs/screenshots/beranda-terang.webp), [beranda gelap](docs/screenshots/beranda-gelap.webp), [beranda mobile](docs/screenshots/beranda-mobile-gelap.webp), dan [admin pengalaman](docs/screenshots/admin-pengalaman-gelap.webp). Screenshot admin memakai data fiktif.

## Arsip 28 November 2026

Pada saat itu perbaikan keamanan berada di working tree branch `development` yang dibuat dari `main`. Commit dasar `development`, `main`, dan `origin/main` sama di `524bdf5`.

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
