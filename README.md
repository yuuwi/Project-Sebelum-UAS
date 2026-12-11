# Toko Sembako Agung — Company Profile + Backend Admin (Laravel 10)

Pengembangan project Company Profile dengan fitur backend admin.

## Fitur
- **Authentication manual** (tanpa Breeze/UI/Jetstream/Fortify): login/logout, Session Laravel, password di-hash (bcrypt), halaman admin dilindungi middleware `auth`.
- **CRUD**: Produk, Artikel/Berita, Galeri, Profil Perusahaan.
- **Report PDF** data produk (DomPDF) — menu *Produk → Cetak PDF*.
- **Dashboard** ringkasan jumlah data + menu pengelolaan.
- **Validasi form** Laravel di semua form (pesan Bahasa Indonesia).
- **Upload gambar** pada Produk, Artikel, dan Galeri (disimpan di `public/uploads/*`).

## Instalasi
```bash
composer install        # sekaligus memasang barryvdh/laravel-dompdf
cp .env.example .env    # lalu sesuaikan DB; atau pakai .env yang ada
php artisan key:generate
```
Buat database `db_warung_sembako`, lalu pilih salah satu:

**A. Import SQL** — import `db_warung_sembako.sql` lewat phpMyAdmin.

**B. Migrasi + seeder**
```bash
php artisan migrate --seed
```
Jalankan: `php artisan serve` → http://127.0.0.1:8000

## Akun Admin
| Email | Password |
|---|---|
| admin@sembako.com | admin123 |

Login di `/login`, dashboard di `/admin/dashboard`.

## Catatan
Jika `composer install` tidak memasang DomPDF, jalankan `composer require barryvdh/laravel-dompdf`.
