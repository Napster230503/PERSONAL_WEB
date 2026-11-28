# Panduan kerja AI untuk PERSONAL_WEB

## Memulai dan menutup sesi

1. Selalu gunakan bahasa Indonesia untuk berkomunikasi, termasuk dalam pembaruan progres dan laporan hasil.
2. Setiap memulai sesi baru, baca [MEMORY.md](MEMORY.md), [PROGRESS.md](PROGRESS.md), dan [TODO.md](TODO.md). Gunakan [CHANGELOG.md](CHANGELOG.md) bila perlu menelusuri perubahan. Periksa status Git dan cocokkan catatan dengan kondisi checkout sebelum mengambil keputusan.
3. Ikuti cakupan tugas pengguna dan pertahankan perubahan yang sudah ada di working tree. Jangan melakukan commit, push, atau deployment tanpa instruksi pengguna.
4. Setelah menyelesaikan tugas, perbarui dokumentasi yang relevan. Catat keputusan yang berlaku dalam `MEMORY.md`, kondisi dan hasil pengujian dalam `PROGRESS.md`, status pekerjaan dalam `TODO.md`, serta perubahan yang dapat diverifikasi dalam `CHANGELOG.md`. Gunakan tanggal dan bukti yang jelas. Jangan mengubah aturan kerja AI dalam `AGENTS.md` tanpa persetujuan pengguna.

## Standar kode

- Pertahankan CodeIgniter 4 dan arsitektur MVC yang sudah dipakai. Jangan membuat ulang proyek dari nol. Gunakan controller, model, view, layout, helper, dan layanan bawaan yang relevan.
- Letakkan konfigurasi rute di `app/Config/Routes.php`. Pertahankan filter autentikasi pada rute admin dan gunakan metode HTTP yang sesuai untuk setiap operasi. Simpan JavaScript aplikasi di `public/assets/`.
- Ikuti konvensi PHP dan CodeIgniter 4. Gunakan indentasi empat spasi untuk PHP, nama yang jelas, serta namespace yang sesuai dengan path dan kapitalisasi berkas. Pertahankan kompatibilitas dengan PHP yang disyaratkan `composer.json` dan pertimbangkan perilaku di server Linux saat menyentuh nama file atau class.
- Gunakan model atau Query Builder untuk akses data. Gunakan `allowedFields` untuk membatasi input model dan parameter binding jika SQL mentah diperlukan. Periksa hasil operasi dan tangani kegagalan sebelum menampilkan pesan sukses.

## Keamanan dan database

- Jangan menyimpan atau menampilkan password, API key, token, atau kredensial di dokumentasi. Saring nilai sensitif sebelum menampilkan isi konfigurasi, riwayat Git, log, atau hasil pengujian. Simpan rahasia aplikasi di environment atau secret store yang sesuai.
- Validasi input di server dan lakukan escaping keluaran sesuai konteks, termasuk isi HTML dan atribut. Terapkan CSRF pada operasi melalui formulir, periksa otorisasi pada operasi admin, dan gunakan sesi serta cookie yang sesuai dengan HTTPS di produksi. Gunakan pesan kesalahan yang aman bagi pengguna.
- Jadikan `public/` sebagai document root saat deployment. Simpan konfigurasi lokal, log, dan data sesi di luar area publik.
- Jangan mengubah struktur database tanpa persetujuan pengguna. Ini mencakup perubahan tabel, kolom, indeks, constraint, dan penerapan migrasi. Bila perubahan disetujui, catat dampak terhadap data yang sudah ada dan cara pemulihannya.
- Gunakan database pengujian atau data uji untuk pengujian yang menulis data. Jangan menjalankan seeder, migrasi, penghapusan, atau penulisan data di TiDB aktif tanpa otorisasi untuk tindakan tersebut. Verifikasi TLS saat menyiapkan koneksi produksi.

## Pengujian

- Lakukan pengujian setelah setiap perubahan source code. Jalankan lint PHP pada berkas yang berubah, kemudian uji alur yang terdampak melalui rute atau antarmuka yang biasa dipakai. Jalankan tes otomatis yang relevan bila dependensi dan lingkungan uji tersedia.
- Jika ditemukan error, perbaiki dalam cakupan yang diizinkan dan lakukan pengujian ulang. Laporkan pengujian yang gagal atau tidak dapat dijalankan beserta alasannya. Bedakan hasil lint, telaah kode, dan hasil pengujian runtime.
