# Konfigurasi environment PERSONAL_WEB

Simpan pengaturan lokal di `.env` pada root proyek. Di hosting atau kontainer, gunakan pengaturan environment atau secret store dari platform. Isi kredensial secara langsung di penyimpanan tersebut.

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
