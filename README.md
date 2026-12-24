# WBK 2026 – Ticketing App (BengTix)

Simulasi sistem pemesanan tiket event berbasis Laravel 12 (MVC, Breeze auth, role admin/user, CRUD event & tiket, checkout tiket tanpa pembayaran).

Frontend memakai Vite 7 + Tailwind CSS 4 + DaisyUI 5 (tema custom `bengtix` di `resources/css/daisy.css`) dengan design system `resources/css/site.css` & `resources/css/admin.css`.

Dokumentasi lengkap per modul (sesuai halaman Notion WBK 2026 – Ticketing App): [DOKUMENTASI.md](DOKUMENTASI.md)

Kredit desain & inspirasi template: [CREDITS.md](CREDITS.md)

## Lisensi

Aplikasi ini dilisensikan di bawah MIT + NO CLAUDE License (MITNC-1.0) — lihat [LICENSE](LICENSE).

## Kebutuhan

- PHP >= 8.2 (ext: pdo_mysql, mbstring, fileinfo, gd, intl, zip)
- Composer, Node.js + NPM
- MySQL / MariaDB (XAMPP)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate

# Buat database ticketing_app di MySQL, lalu sesuaikan .env:
# DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306
# DB_DATABASE=ticketing_app, DB_USERNAME=root, DB_PASSWORD=

php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka http://localhost:8000

## Akun Seeder

| Role  | Email             | Password |
|-------|-------------------|----------|
| Admin | admin@gmail.com   | password |
| User  | user@gmail.com    | password |

## Modul

1. Setup Laravel Project
2. Migration dan Model
3. Seeder
4. Authentication System (Laravel Breeze)
5. Layout Admin
6. Dashboard Admin
7. Admin Middleware
8. Manajemen Kategori
9. Manajemen Event
10. Manajemen Tiket
11. Riwayat Transaksi Admin
12. Homepage Pembeli
13. Detail Event
14. Order Tiket

## Fitur Tambahan (Capstone)

- **Manajemen Tipe Pembayaran (CRUD)** — admin dapat menambah, melihat, memperbarui, dan menghapus metode pembayaran (Transfer Bank, E-Wallet, Cash, dll.) di `/admin/payment-types`. Tipe pembayaran dipilih pembeli di modal checkout sebelum konfirmasi, lalu tampil di riwayat pembelian pembeli dan riwayat transaksi admin. Detail teknis: [DOKUMENTASI.md](DOKUMENTASI.md) bagian *Soal 1*.

## Screenshots

### Halaman Pembeli

| Homepage | Katalog Event |
|---|---|
| ![Homepage](docs/screenshots/homepage.png) | ![Katalog Event](docs/screenshots/homepage-events.png) |

| Detail Event | Login |
|---|---|
| ![Detail Event](docs/screenshots/event-detail.png) | ![Login](docs/screenshots/login.png) |

| Pilih Metode Pembayaran (Checkout) | |
|---|---|
| ![Checkout Pembayaran](docs/screenshots/checkout-payment.png) | |

| Riwayat Pembelian | Detail Order |
|---|---|
| ![Riwayat Pembelian](docs/screenshots/orders.png) | ![Detail Order](docs/screenshots/order-detail.png) |

| Homepage (Mobile) | Katalog Event (Mobile) |
|---|---|
| <img src="docs/screenshots/homepage-mobile.png" width="240" alt="Homepage Mobile"> | <img src="docs/screenshots/homepage-mobile-events.png" width="240" alt="Katalog Event Mobile"> |

### Halaman Admin

| Dashboard Admin | Manajemen Event |
|---|---|
| ![Dashboard Admin](docs/screenshots/admin-dashboard.png) | ![Manajemen Event](docs/screenshots/admin-events.png) |

| Detail Event & Tiket | Manajemen Kategori |
|---|---|
| ![Detail Event](docs/screenshots/admin-event-detail.png) | ![Manajemen Kategori](docs/screenshots/admin-categories.png) |

| Riwayat Transaksi Admin | Manajemen Tipe Pembayaran |
|---|---|
| ![Riwayat Transaksi](docs/screenshots/admin-histories.png) | ![Manajemen Tipe Pembayaran](docs/screenshots/admin-payment-types.png) |

| Detail Pemesanan Admin | |
|---|---|
| ![Detail Pemesanan](docs/screenshots/admin-order-detail.png) | |
