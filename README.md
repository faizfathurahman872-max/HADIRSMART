# SIHADIR — Sistem Informasi Kehadiran Siswa

Proyek ini sudah disesuaikan agar dapat dipasang pada **PHP 8.1.x** menggunakan **Laravel 10**. Fitur: login guru, dashboard, data siswa, data kelas, pencatatan kehadiran, rekapitulasi, dan ekspor PDF.

## Persyaratan
- PHP 8.1 atau lebih baru (aktifkan ekstensi `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`).
- Composer 2.
- MySQL/MariaDB dari Laragon.

## Cara instalasi di Laragon (PHP 8.1.10)
1. Ekstrak folder `sistem_informasi_kehadiran_siswa` ke `C:\laragonn\www\`.
2. Buka folder proyek itu di VS Code. Pastikan di folder teratas terlihat `artisan`, `composer.json`, `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`.
3. Buat database MySQL bernama `sistem_informasi_kehadiran_siswa` melalui HeidiSQL/phpMyAdmin.
4. Salin `.env.example` menjadi `.env`. Periksa pengaturan database:
   - `DB_DATABASE=sistem_informasi_kehadiran_siswa`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=` (kosong jika MySQL Laragon tidak memakai password)
5. Buka Terminal VS Code di folder proyek, jalankan satu per satu:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Jika file `.env` sudah ada, jangan jalankan perintah `copy` lagi. Jalankan `php artisan key:generate` setelah memastikan `.env` tersedia.

6. Buka `http://127.0.0.1:8000`.

## Akun login awal
- Email: `guru@sihadir.sch.id`
- Password: `password123`

Akun tersebut dibuat oleh `php artisan migrate --seed`. Ganti password setelah pertama kali masuk untuk penggunaan nyata.

## Catatan
- Jangan menjalankan `composer install` dari folder `www`; jalankan dari folder proyek yang berisi `composer.json`.
- ZIP tidak menyertakan `vendor`, karena folder tersebut dibuat oleh `composer install` pada komputer masing-masing.
- Jika Composer menyatakan ekstensi PHP tidak aktif, aktifkan ekstensi yang disebutkan pada `php.ini` Laragon lalu restart terminal/Laragon.
