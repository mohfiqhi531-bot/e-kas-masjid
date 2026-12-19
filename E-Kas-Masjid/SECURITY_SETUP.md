# Panduan konfigurasi keamanan E-Kas Masjid

## Perubahan pada paket ini

- OTP enam digit dikirim melalui SMTP Gmail hanya untuk akun Administrator.
- OTP disimpan dalam bentuk hash, berlaku 5 menit, maksimal 5 percobaan, sekali pakai, dan pengiriman ulang memiliki jeda 60 detik.
- CAPTCHA aritmetika sisi server ditambahkan pada login seluruh peran dan pendaftaran Jamaah.
- Timeout idle Administrator ditetapkan 15 menit; Bendahara/Jamaah 30 menit.
- Pembatasan satu sesi aktif diterapkan untuk Administrator.
- Tautan dan halaman lama Google Authenticator/TOTP dilepas dari alur pengguna. Kolom database TOTP lama sengaja tidak dihapus agar data lama tidak dirusak.

## Konfigurasi Gmail SMTP

Jangan memasukkan App Password Gmail ke repositori atau membagikannya melalui chat. Buat App Password di akun Google yang akan digunakan untuk mengirim email, lalu isi `.env` lokal dengan konfigurasi berikut:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat-gmail-pengirim@gmail.com
MAIL_PASSWORD=APP_PASSWORD_GMAIL_16_KARAKTER
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alamat-gmail-pengirim@gmail.com
MAIL_FROM_NAME="E-Kas Masjid"
```

`MAIL_PASSWORD` harus menggunakan Google App Password, bukan password login Gmail. Pastikan verifikasi dua langkah akun Google sudah aktif.

## Penerapan ke instalasi lokal

1. Cadangkan folder proyek dan database terlebih dahulu.
2. Ekstrak paket pembaruan ke folder baru. Jangan menimpa `.env` lama secara membabi buta.
3. Salin `.env` lokal milik instalasi lama ke folder baru, lalu sesuaikan konfigurasi SMTP Gmail di atas.
4. Pastikan `APP_DEBUG=false` dan gunakan HTTPS saat dipasang di server publik.
5. Jalankan `composer install` sesuai lock file proyek.
6. Jalankan `php artisan migrate --force` setelah backup database; migrasi baru hanya menambahkan tabel OTP Admin.
7. Jalankan `php artisan optimize:clear`.
8. Uji login Jamaah, Bendahara, dan Admin. Pastikan hanya Admin yang menerima OTP Gmail.

## Batasan validasi paket

Sintaks file PHP yang diubah diperiksa. Pengujian otomatis Laravel belum dapat dijalankan di lingkungan pemeriksaan ini karena ekstensi PHP `dom`, `mbstring`, dan `xmlwriter` tidak tersedia. Pengiriman Gmail juga belum dapat diuji tanpa kredensial SMTP milik pemilik aplikasi. CAPTCHA yang digunakan adalah CAPTCHA aritmetika sederhana; untuk sistem produksi dengan paparan publik tinggi, pertimbangkan layanan CAPTCHA terkelola dan uji aksesibilitasnya.
