# Konfigurasi environment PERSONAL_WEB

Simpan pengaturan lokal di `.env` pada root proyek. Di hosting atau kontainer, gunakan pengaturan environment atau secret store dari platform. Isi kredensial secara langsung di penyimpanan tersebut.

## Render Free Web Service

Pilih runtime Docker, branch `main`, region Singapore, dan instance Free. Gunakan root repositori sebagai konteks build dan `./Dockerfile` sebagai Dockerfile. Biarkan Docker Command kosong agar Apache memakai perintah bawaan image. Apache mendengarkan `0.0.0.0:$PORT` dengan default `10000`. Health check HTTP opsional dapat memakai `/robots.txt` agar pemeriksaan tidak mengakses TiDB. [Render Web Services](https://render.com/docs/web-services)

| Variabel Render | Nilai atau sumber |
|---|---|
| `CI_ENVIRONMENT` | `production` |
| `app_baseURL` | `https://fahmi-a-nugroho.onrender.com/` |
| `cookie_secure` | `true` |
| `database_default_hostname` | Host DNS dari panel Connect TiDB Cloud |
| `database_default_port` | Port dari panel Connect TiDB Cloud, biasanya `4000` |
| `database_default_database` | Nama database yang sudah dipakai |
| `database_default_username`, `database_default_password` | Nilai existing dari penyimpanan rahasia Render |
| `database_default_DBDriver` | `MySQLi` |
| `database_default_encrypt_ssl_ca` | `/etc/ssl/certs/ca-certificates.crt`, sudah menjadi default image |
| `database_default_encrypt_ssl_verify` | `true`, sudah menjadi default image |
| `projectportfolio_githubUsername`, `projectportfolio_githubToken` | Opsional, masukkan token hanya melalui environment Render |

Nama dan kapitalisasi variabel mengikuti CI4. Gunakan nilai tanpa tanda kutip tambahan. Render menangani HTTPS dan redirect dari HTTP di edge. Docker menggunakan CA sistem untuk sertifikat TiDB Cloud Starter atau Essential. Jika cluster menggunakan CA khusus, gunakan secret file Render sebagai sumber CA dan arahkan `database_default_encrypt_ssl_ca` ke path file tersebut. Jika TiDB membatasi IP, masukkan outbound CIDR dari tab **Connect → Outbound** layanan Render pada allowlist cluster. [TLS Render](https://render.com/docs/web-services#connect-to-your-web-service) [TLS TiDB Cloud](https://docs.pingcap.com/tidbcloud/secure-connections-to-serverless-clusters/) [Outbound IP Render](https://render.com/docs/outbound-ip-addresses)

Setelah deploy diizinkan, periksa `/robots.txt`, `/login`, `/experience`, dan satu aset statis melalui HTTPS. Konfirmasi `/.env` dan `/app/Config/Database.php` tidak menyajikan berkas. Dari runtime yang terhubung ke TiDB, gunakan `SHOW SESSION STATUS LIKE 'Ssl_cipher'` untuk memeriksa cipher sesi. Pemeriksaan ini hanya membaca status koneksi.

Filesystem Free bersifat sementara. Restart, redeploy, dan spin-down dapat menghapus sesi, cache, katalog Admin Projects, serta thumbnail unggahan di `writable/`. Data Experience dan akun tetap berada di TiDB. Render Free memblokir port SMTP 25, 465, dan 587. Jika provider sekarang memakai port tersebut, pengiriman kontak memerlukan provider dengan port SMTP yang didukung atau integrasi API email terpisah. [Batasan Render Free](https://render.com/docs/free)

## SMTP untuk formulir kontak

Contoh berikut memakai Gmail dengan TLS implisit di port 465. Ganti alamat contoh dan isi nilai rahasia pada lingkungan yang akan digunakan.

```dotenv
email.protocol = smtp
email.SMTPHost = smtp.gmail.com
email.SMTPPort = 465
email.SMTPCrypto = ssl
email.SMTPUser = pengirim@example.invalid
email.SMTPPass = "ISI_DI_ENVIRONMENT"
email.fromEmail = pengirim@example.invalid
email.fromName = "Portfolio System"
email.recipients = penerima@example.invalid
```

`email.fromEmail` harus diizinkan oleh penyedia SMTP. Jika `email.recipients` kosong, formulir mengirim pesan ke `email.fromEmail`. Alamat pengunjung dipakai sebagai alamat balasan. Untuk penyedia yang menggunakan STARTTLS, sesuaikan port dan gunakan `email.SMTPCrypto = tls`. Formulir tetap dapat dibuka bila konfigurasi SMTP belum lengkap dan menampilkan pesan bahwa pengiriman belum tersedia.

## GitHub untuk halaman Projects

Akun bawaan adalah `Napster230503`. Isi `projectportfolio.githubUsername` di environment bila akun perlu diganti. Repositori publik dapat dibaca tanpa token. Jika limit akses anonim menjadi kendala, simpan token baca di environment atau secret store dengan nama `projectportfolio.githubToken`. [Batas laju GitHub REST API](https://docs.github.com/en/rest/using-the-rest-api/rate-limits-for-the-rest-api)

Cache GitHub dapat dibangun ulang. Pertahankan direktori `writable/project-portfolio/` saat memperbarui atau memindahkan aplikasi untuk membawa perubahan Admin Projects dan thumbnail unggahan. Direktori tersebut berada di luar document root `public/`.

## Sesi, HTTPS, dan pembatasan laju

Di produksi, pastikan HTTPS berjalan dan arahkan document root ke `public/`. Sesuaikan nilai berikut dengan domain produksi. Biarkan cookie `Secure` nonaktif di XAMPP lokal selama masih memakai HTTP.

```dotenv
CI_ENVIRONMENT = production
app.baseURL = 'https://portfolio.example.invalid/'
app.forceGlobalSecureRequests = true
cookie.secure = true
```

Pastikan `writable/session/` dan `writable/cache/` dapat ditulis oleh proses PHP. Login dan kontak memakai pembatas laju per IP melalui cache CodeIgniter. Untuk deployment lebih dari satu instans, gunakan cache bersama yang sesuai. Jika aplikasi berada di balik proxy, konfigurasikan hanya alamat proxy tepercaya agar IP klien dan HTTPS terbaca dengan benar.

## TiDB dan akun admin

Pertahankan konfigurasi TiDB lokal yang sudah ada. Login tetap membaca akun di tabel `users`. Endpoint publik pembuatan akun telah dihapus. Periksa koneksi dan verifikasi sertifikat TiDB sebelum publikasi.

Kredensial yang sebelumnya masuk repositori masih ada di riwayat. Lakukan rotasi TiDB dan SMTP serta penggantian kata sandi akun admin terdampak setelah mendapat persetujuan. Masukkan nilai pengganti ke penyimpanan environment setelah rotasi.
