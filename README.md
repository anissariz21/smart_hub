# Smart-Hub Management System

Sistem manajemen peminjaman ruang kerja dan peralatan studio.

## Tech Stack
- Laravel 13
- MySQL
- Laravel Sanctum (API Authentication)

## Cara Install
1. Clone repo ini
2. Jalankan `composer install`
3. Copy `.env.example` ke `.env` dan sesuaikan konfigurasi database
4. Jalankan `php artisan key:generate`
5. Jalankan `php artisan migrate`
6. Jalankan `php artisan install:api`

## Endpoint API
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST | /api/login | Login |
| GET | /api/equipment | Daftar peralatan |
| POST | /api/equipment | Tambah peralatan |
| GET | /api/bookings | Daftar peminjaman |
| POST | /api/bookings | Buat peminjaman |
| POST | /api/bookings/{id}/check-in | Check-in |
| PATCH | /api/check-ins/{id}/checkout | Check-out |
| POST | /api/logout | Logout |

## Git Branch Strategy
- `master` — kode production
- `develop` — kode development utama
- `feature/email-notification` — fitur notifikasi email (paralel)