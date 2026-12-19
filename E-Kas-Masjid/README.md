<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

# Keamanan E-Kas Masjid

Aplikasi ini menerapkan 12 kontrol keamanan: autentikasi per role, RBAC, rate
limiting, keamanan sesi, single active session, 2FA (TOTP), validasi input,
hardening upload, audit trail ber-hash chain, perlindungan privasi data, security
headers, dan automated security testing.

## Variabel Lingkungan Keamanan

Semua nilai dapat diubah lewat `.env` tanpa mengubah kode.

| Variabel | Default | Keterangan |
| --- | --- | --- |
| `SECURITY_IDLE_TIMEOUT` | `60` | Detik tanpa aktivitas sebelum sesi diakhiri. |
| `SECURITY_IDLE_WARNING` | `45` | Detik kapan modal peringatan "Tetap Masuk" muncul. |
| `SECURITY_ABSOLUTE_TIMEOUT` | `28800` | Batas maksimal sesi sejak login (8 jam), walau aktif. |
| `SECURITY_SINGLE_SESSION` | `true` | Login baru memutus sesi lama pada akun yang sama. |
| `SECURITY_KEEP_ALIVE_INTERVAL` | `15` | Jarak minimal (detik) antar request keep-alive dari browser. |
| `SECURITY_LOGIN_MAX_ATTEMPTS` | `5` | Percobaan login per email sebelum dikunci sementara. |
| `SECURITY_LOGIN_DECAY` | `60` | Lama (detik) jendela rate limit login. |
| `SECURITY_LOGIN_IP_MAX_ATTEMPTS` | `20` | Batas percobaan login per alamat IP. |
| `SECURITY_REQUIRE_2FA_ADMIN` | `true` | Admin wajib menyiapkan 2FA sebelum masuk panel. |
| `SECURITY_2FA_ISSUER` | `E-Kas Masjid` | Nama issuer yang tampil di aplikasi authenticator. |
| `SECURITY_UPLOAD_MAX_KB` | `2048` | Ukuran maksimal bukti transaksi (KB). |
| `SECURITY_UPLOAD_MAX_DIMENSION` | `4000` | Sisi maksimal gambar bukti (piksel). |
| `SECURITY_ALLOW_PUBLIC_PROOF` | `false` | Izinkan tamu mengunduh bukti transaksi yang ditandai publik. |
| `SECURITY_AUDIT_RETENTION_DAYS` | `365` | Retensi audit log sebelum dipangkas otomatis. |
| `SECURITY_SHOW_DEMO` | `true` di `local` | Tampilkan kredensial demo di halaman login role. |
| `SECURITY_CSP_ENABLED` | `true` | Aktifkan header Content-Security-Policy. |

Session juga dikonfigurasi di `.env`:

```env
SESSION_DRIVER=database
SESSION_LIFETIME=10
SESSION_EXPIRE_ON_CLOSE=true
SESSION_ENCRYPT=true
```

## Alur Login & 2FA

- `/login` hanya mengalihkan ke beranda; pengguna memilih pintu role:
  `/login/jamaah`, `/login/bendahara`, `/login/admin`.
- Admin wajib 2FA. Login admin tanpa 2FA diarahkan ke `/2fa/setup`.
- Bendahara dan Jamaah dapat mengaktifkan 2FA secara opsional dari menu keamanan.
- TOTP memakai RFC 6238 (6 digit, periode 30 detik, toleransi ±1 langkah),
  dibuat tanpa package Composer. QR memakai `public/vendor/qrcode.min.js`.
- Kode pemulihan dibuat 10 buah, disimpan terenkripsi, dan hangus setelah dipakai.
- Pengguna yang sudah punya 2FA wajib lulus challenge sebelum membuka pengaturan,
  menonaktifkan 2FA, atau membuat ulang kode pemulihan.

## Sesi

- Idle timeout 60 detik ditegakkan di server (middleware) dan di browser
  (`session-guard.blade.php`).
- Peringatan muncul pada detik ke-45 dengan tombol "Tetap Masuk" yang memanggil
  `POST /session/keep-alive`.
- Pada detik ke-60 browser otomatis mengirim `POST /logout` dan kembali ke pintu
  role.
- Endpoint keep-alive tetap memeriksa idle/absolute timeout, sehingga tab
  background yang timer JavaScript-nya di-throttle browser tidak dapat
  menghidupkan kembali sesi yang sudah kedaluwarsa.
- "Ingat saya" tidak dipakai karena bertentangan dengan idle timeout.

## Audit Trail

- Setiap event penting dicatat dengan hash chain HMAC-SHA256 memakai `APP_KEY`.
- Nilai sensitif (password, token, secret, recovery code, cookie, authorization)
  diredaksi otomatis.
- Model `AuditLog` memblokir update/delete; pemangkasan memakai query builder.

```bash
# Verifikasi integritas hash chain
php artisan audit:verify

# Pangkas log lebih lama dari SECURITY_AUDIT_RETENTION_DAYS
php artisan audit:prune
```

Keduanya terjadwal otomatis di `routes/console.php` (verifikasi harian, pruning
bulanan).

## Upload & Privasi

- Bukti transaksi hanya menerima JPEG, PNG, atau PDF.
- Ekstensi file diturunkan dari MIME server-side, PDF divalidasi magic bytes,
  gambar dibatasi dimensinya, dan nama file disanitasi.
- Bukti diakses lewat signed URL berumur 10 menit.
- Bukti hanya dapat diunduh tamu jika transaksi ditandai publik **dan**
  `SECURITY_ALLOW_PUBLIC_PROOF=true`.
- Email dan nomor HP dimasking saat ditampilkan; halaman publik tidak
  menampilkan data pribadi.

## Backup `APP_KEY` (WAJIB)

`APP_KEY` dipakai untuk mengenkripsi session, secret 2FA, kode pemulihan, dan
menandatangani hash chain audit. **Jika `APP_KEY` hilang atau berubah:**

- semua pengguna ter-logout,
- secret 2FA dan kode pemulihan tidak dapat didekripsi (pengguna harus setup
  ulang),
- hash chain audit tidak dapat diverifikasi.

Prosedur:

1. Simpan nilai `APP_KEY` dari `.env` di password manager atau secret store
   terpisah dari database.
2. Backup database dan `APP_KEY` pada waktu yang sama agar konsisten.
3. Saat rotasi key, gunakan prosedur enkripsi ulang Laravel; jangan mengganti
   `APP_KEY` langsung pada data yang sudah terenkripsi.
4. Saat restore, pulihkan `APP_KEY` **dan** database dari titik backup yang sama.

## Testing & CI

```bash
php artisan test
```

Test keamanan mencakup sesi, RBAC, audit trail, 2FA, upload, validasi input,
security headers, dan rate limiting. CI berjalan di
`.github/workflows/security-tests.yml` (PHP 8.2 + SQLite in-memory).

## Checklist Produksi

- Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain HTTPS.
- Set `SECURITY_SHOW_DEMO=false`.
- Pastikan `APP_KEY` sudah di-backup.
- Jalankan `php artisan migrate --force`, lalu `php artisan config:cache`.
- Gunakan HTTPS agar cookie sesi `Secure` dan HSTS berlaku.
- Jadwalkan `php artisan schedule:run` tiap menit untuk verifikasi/pruning audit.

