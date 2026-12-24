# WBK 2026 – Ticketing App (BengTix)

Dokumentasi proyek **Ticketing App** berbasis Laravel yang disusun mengikuti modul-modul pada halaman Notion:

> **WBK 2026 – Ticketing App**
> https://app.notion.com/p/WBK-2026-Ticketing-App-433046d8681580b5b1e3e0d679f9c590

---

## Gambaran Umum

Proyek ini merupakan simulasi sistem pemesanan tiket event berbasis web yang dikembangkan menggunakan framework **Laravel**. Sistem ini memungkinkan **admin** untuk mengelola data event dan kategori, serta memungkinkan **user** untuk memesan tiket tanpa melalui proses pembayaran. Setiap pemesanan yang dilakukan akan langsung tercatat pada riwayat pembelian.

Fokus utama proyek ini adalah memahami alur bisnis sistem ticketing, pengelolaan data menggunakan konsep CRUD, serta penerapan struktur MVC (Model–View–Controller) dalam Laravel.

### Tujuan Pembelajaran

- Memahami gambaran umum proyek sistem ticketing event.
- Menjelaskan alur bisnis proses dalam sistem ticketing.
- Menginstal dan menjalankan framework Laravel.
- Memahami konsep MVC.
- Melakukan konfigurasi environment (`.env`).
- Membuat dan menjalankan migration database.
- Menggunakan seeder untuk data awal.
- Membuat dan memahami fungsi model.
- Menginstal Laravel Breeze sebagai sistem autentikasi.
- Membuat tampilan homepage sederhana.
- Mengimplementasikan CRUD untuk data kategori.

### Persiapan Tools

- PHP ≥ 8.2
- XAMPP (Apache dan MySQL)
- Code Editor (VS Code)
- Composer (package manager PHP)
- NPM (package manager Javascript)

---

## Skema Aplikasi

### Use Case Pembeli

**Pembeli**

- Cari Event
- Filtering Event berdasarkan Kategori
- Beli Tiket
- Lihat Riwayat Pembelian Tiket

### Use Case Admin

**Manajemen Event**

- Tambah Daftar Event
- Lihat Daftar Event
- Edit Data Event
- Hapus Event

**Manajemen Tiket** _(include dari Lihat Daftar Event)_

- Tambah Tiket
- Lihat Daftar Tiket
- Edit Data Tiket
- Hapus Tiket

**Manajemen Kategori Event**

- Tambah Kategori Event
- Lihat Daftar Kategori Event
- Edit Data Kategori Event
- Hapus Kategori Event

**Manajemen Transaksi**

- Lihat Daftar Transaksi
- Lihat Detail Transaksi

---

## Struktur Database

| Tabel | Kolom |
|---|---|
| `users` | `id`, `name`, `email` (unique), `email_verified_at`, `password`, `no_hp` (nullable), `role` (`enum: admin, user`, default `user`), `remember_token`, timestamps |
| `kategoris` | `id`, `nama` (unique), timestamps |
| `events` | `id`, `user_id` (FK → `users`, cascade), `kategori_id` (FK → `kategoris`, cascade), `judul`, `deskripsi`, `lokasi`, `tanggal_waktu` (`dateTime`), `gambar` (nullable), timestamps |
| `tikets` | `id`, `event_id` (FK → `events`, cascade), `tipe` (`enum: reguler, premium`), `harga` (`decimal 10,2`), `stok` (`integer`), timestamps |
| `orders` | `id`, `user_id` (FK → `users`, cascade), `event_id` (FK → `events`, cascade), `order_date` (`dateTime`), `total_harga` (`decimal 10,2`), timestamps |
| `detail_orders` | `id`, `order_id` (FK → `orders`, cascade), `tiket_id` (FK → `tikets`, cascade), `jumlah` (`integer`), `subtotal_harga` (`decimal 10,2`), timestamps |

Tabel bawaan Laravel yang tetap digunakan: `password_reset_tokens`, `sessions`, `cache`, `jobs`.

---

## Konsep MVC

Pola arsitektur yang memisahkan tugas aplikasi menjadi tiga bagian utama agar kode lebih rapi, terstruktur, dan mudah dikembangkan.

- **Model** adalah representasi tabel database, bertugas mengatur data dan logika bisnis aplikasi.
- **View** bertugas menampilkan data ke pengguna namun tidak mengandung logika berat, hanya untuk menampilkan UI. Di Laravel biasanya berupa Blade template.
- **Controller** bertugas menghubungkan model dan view. Menerima request dari user, memproses data via model, lalu mengirim ke view.

### Contoh Alur MVC di Laravel

1. Misalnya user membuka URL `/kategori` di browser.
2. Route mengarahkan ke `KategoriController@index`.
3. Fungsi `index` mengambil data dari Model (`Kategori::all()`).
4. Fungsi `index` mendapat data dari Model kemudian mengirim data ke View (`kategori.index`).
5. View menampilkan data ke browser user.

---

## Daftar Modul

| Modul | Judul | Commit |
|---|---|---|
| 1 | Setup Laravel Project | `b80f0f9` |
| 2 | Migration dan Model | `e6ee551` |
| 3 | Seeder | `89dd307` |
| 4 | Authentication System | `b5e969c` |
| 5 | Layout Admin | `1a1b1d2` |
| 6 | Dashboard Admin | `589da18` |
| 7 | Admin Middleware | `ccac641` |
| 8 | Manajemen Kategori | `7135b41` |
| 9 | Manajemen Event | `75ebb94` |
| 10 | Manajemen Tiket | `240ab90` |
| 11 | Riwayat Transaksi Admin | `6b502dc` |
| 12 | Homepage Pembeli | `e7c0508` |
| 13 | Detail Event | `913ed08` |
| 14 | Order Tiket | `79b8ca4` |
| — | Dokumentasi (README) | `b9dd24e` |

---

## Module 1: Setup Laravel Project

Modul ini membantu setup Laravel project dari awal sampai siap development.

### 1. Install Laravel

```bash
composer create-project laravel/laravel:12.* ticketing_app
```

Proyek yang digunakan: Laravel 12, PHP 8.4, database MySQL `ticketing_app`.

> **Tambahan:** `:12.*` mengunci versi ke Laravel 12, supaya hasilnya sama dengan modul ini walaupun PHP di laptop versi 8.3 atau lebih baru.

### 2. Konfigurasi Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticketing_app
DB_USERNAME=root
DB_PASSWORD=
```

> Di Laravel 12, `DB_CONNECTION` masih berisi `sqlite` dan baris `DB_HOST` sampai `DB_PASSWORD` masih diawali tanda `#` (komentar). Ubah `sqlite` menjadi `mysql` dan hapus tanda `#` di depan baris-baris DB tersebut.

### 3. Migrate Database

```bash
php artisan migrate
```

Laravel akan membuat database `ticketing_app` (jika belum ada) dan menjalankan migration. Jika muncul konfirmasi pembuatan database, ketik `yes` lalu enter.

### 4. Jalankan Server

```bash
php artisan serve
```

Buka browser ke http://localhost:8000.

### Aset Statis

Ditambahkan aset placeholder agar halaman tidak menampilkan gambar rusak (file asli dari Notion membutuhkan login):

- `public/assets/images/logo_bengkod.svg` — logo aplikasi
- `public/events/konser_rock.jpg` — gambar event 1
- `public/events/pameran_seni.jpg` — gambar event 2
- `public/events/festival_makanan.jpg` — gambar event 3
- `public/images/konser.jpeg` — fallback gambar (salinan `konser_rock.jpg`)

**Verifikasi:** `php artisan migrate` sukses; server melayani `GET /` (200); aset mengembalikan 200.

---

## Module 2: Migration dan Model

Dokumentasi lengkap semua Migration dan Model yang digunakan dalam aplikasi ticketing.

> **Catatan urutan perintah:** Buat model + migration satu per satu, tunggu setiap perintah selesai — jangan menempel kelima perintah sekaligus. Nama file migration diawali waktu pembuatan (sampai detik) dan Laravel menjalankan migration sesuai urutan nama file. Jika `create_detail_orders_table` dibuat pada detik yang sama dengan `create_orders_table`, migration bisa gagal dengan error `errno: 150 "Foreign key constraint is incorrectly formed"`. Pastikan `..._create_orders_table.php` berada di atas `..._create_detail_orders_table.php` dengan timestamp lebih kecil; jika terlanjur error, perbaiki nama file lalu jalankan `php artisan migrate:fresh`.

### 1. Konsep Model dan Migration

- Model berfungsi sebagai penghubung antara kode PHP dan tabel di database.
- Migration berisi definisi skema yang menentukan struktur dan konfigurasi tabel di database.
- **Kesimpulan:** Migration → mengatur struktur database; Model → mengelola data dan logika aplikasi.

### 2. Konfigurasi Database Menggunakan Migration

Migration adalah mekanisme pengelolaan struktur database menggunakan kode PHP. Tujuannya:

- Menjaga konsistensi struktur database
- Memudahkan pelacakan (tracking) perubahan skema
- Berfungsi sebagai version control untuk database
- Mempermudah kolaborasi tim dan proses deployment

### 3. Menjalankan Migration

```bash
cd ticketing_app
php artisan migrate
```

File migration berada di folder `database/migrations`.

### 4. Pembuatan Model dan Migration

Urutan pembuatan model beserta migration:

```bash
php artisan make:model Kategori -m
php artisan make:model Event -m
php artisan make:model Tiket -m
php artisan make:model Order -m
php artisan make:model DetailOrder -m
```

| Tabel | Migration |
|---|---|
| Users | `database/migrations/0001_01_01_000000_create_users_table.php` |
| Kategori | `database/migrations/xxxx_create_kategoris_table.php` |
| Events | `database/migrations/xxxx_create_events_table.php` |
| Tiket | `database/migrations/xxxx_create_tikets_table.php` |
| Orders | `database/migrations/xxxx_create_orders_table.php` |
| Detail Orders | `database/migrations/xxxx_create_detail_orders_table.php` |

Tabel `users` dimodifikasi dengan menambahkan kolom `no_hp` (nullable) dan `role` (`enum: admin, user`, default `user`).

### 5. Model dan Relasi

| Model | Fillable | Relasi |
|---|---|---|
| `Kategori` | `nama` | `events()` hasMany `Event` |
| `Event` | `user_id`, `kategori_id`, `judul`, `deskripsi`, `lokasi`, `tanggal_waktu`, `gambar` | `tikets()` hasMany `Tiket`; `kategori()` belongsTo `Kategori`; `user()` belongsTo `User`; cast `tanggal_waktu` → datetime |
| `Tiket` | `event_id`, `tipe`, `harga`, `stok` | `event()` belongsTo `Event`; `detailOrders()` hasMany `DetailOrder`; `orders()` belongsToMany `Order` melalui `detail_orders` |
| `Order` | `user_id`, `event_id`, `order_date`, `total_harga` | `user()` belongsTo `User`; `tikets()` belongsToMany `Tiket` melalui `detail_orders`; `event()` belongsTo `Event`; `detailOrders()` hasMany `DetailOrder`; cast `order_date` → datetime, `total_harga` → decimal:2 |
| `DetailOrder` | `order_id`, `tiket_id`, `jumlah`, `subtotal_harga` | `order()` belongsTo `Order`; `tiket()` belongsTo `Tiket` |
| `User` | `name`, `email`, `password`, `no_hp`, `role` | — |

### 6. Menjalankan Migration

```bash
php artisan migrate
```

Laravel menjalankan seluruh file Migration berdasarkan urutan timestamp pada nama file. Karena migration bawaan sudah dijalankan di Module 1, perintah `php artisan migrate` di langkah ini bisa menampilkan `INFO Nothing to migrate`; tabel aplikasi baru dibuat di bagian Menjalankan Migration.

### 7. Reset Migration

> **Wajib dijalankan.** Migration tabel `users` sudah diubah (kolom `no_hp` dan `role`), padahal tabel `users` sudah dibuat di Module 1, sehingga `php artisan migrate` biasa tidak menambahkan kolom tersebut. Tanpa `migrate:fresh`, `UserSeeder` di Module 3 akan gagal karena kolom `role` belum ada.

```bash
php artisan migrate:fresh
```

Perintah ini menghapus seluruh tabel di database lalu menjalankan ulang semua file Migration dari awal.

**Verifikasi:** `php artisan migrate:fresh --seed` sukses; struktur 6 tabel sesuai skema.

---

## Module 3: Seeder

Dokumentasi lengkap semua Seeder yang digunakan untuk mengisi data awal aplikasi ticketing.

### Pengenalan Database Seeder

Setelah seluruh tabel pada database berhasil dibuat, langkah selanjutnya adalah mengisi tabel dengan data awal (dummy/default). Manfaat Seeder:

- Menghindari input data secara manual
- Mempercepat proses pengembangan
- Menjaga konsistensi data awal
- Memudahkan proses testing dan development

Lokasi file: `database/seeders`

### Membuat dan Mengisi Seeder

```bash
php artisan make:seeder UserSeeder
php artisan make:seeder CategorySeeder
php artisan make:seeder EventSeeder
php artisan make:seeder TicketSeeder
php artisan make:seeder OrderSeeder
```

| Seeder | Data |
|---|---|
| `UserSeeder` | `admin@gmail.com` (role `admin`, nama "Admin"), `user@gmail.com` (role `user`, nama "Regular User"), password `password` |
| `CategorySeeder` | Konser, Seminar, Workshop |
| `EventSeeder` | Konser Musik Rock (Konser, `events/konser_rock.jpg`), Pameran Seni Kontemporer (Seminar, `events/pameran_seni.jpg`), Festival Makanan Internasional (Workshop, `events/festival_makanan.jpg`) |
| `TicketSeeder` | Event 1: premium 1.500.000 (stok 100), reguler 500.000 (stok 500); Event 2: premium 200.000 (stok 300); Event 3: premium 300.000 (stok 200) |
| `OrderSeeder` | Order #1 user 2 event 1 (premium ×1, 1.500.000); Order #2 user 2 event 2 (premium ×1, 200.000) beserta `detail_orders` |

### Cara Menjalankan Seeder

Menjalankan satu seeder:

```bash
php artisan db:seed --class=UserSeeder
```

Menjalankan semua seeder sekaligus (melalui `DatabaseSeeder`):

```bash
php artisan db:seed
```

atau reset penuh:

```bash
php artisan migrate:fresh --seed
```

> **Pilih salah satu cara saja.** Jika Cara 1 (seeder satu per satu) sudah dijalankan lalu Cara 2 (`db:seed` semua) dijalankan juga, data akan dobel dan muncul error `Duplicate entry 'Konser' for key 'kategoris_nama_unique'`. Jika terlanjur, kosongkan lalu isi ulang database dengan `php artisan migrate:fresh --seed`.

**Verifikasi:** 2 users, 3 kategori, 3 events, 4 tiket, 2 order + 2 detail order tersimpan di database.

---

## Module 4: Authentication System

Modul ini menyiapkan sistem autentikasi dengan role (admin & user) menggunakan **Laravel Breeze**.

### 1. Instalasi Laravel Breeze

```bash
composer require laravel/breeze --dev
php artisan breeze:install
```

### 2. Install Dependency Frontend

```bash
npm install
npm run build
```

### 3. Verifikasi Tampilan Autentikasi

Refresh tampilan project pada browser. Pada bagian kanan atas halaman akan muncul menu **Login** dan **Register**.

### 4. Login Menggunakan Akun Seeder

Credential Login:

- Email: `admin@gmail.com`
- Password: `password`

### 5. Logout Akun

Setelah berhasil login dan melakukan verifikasi, logout terlebih dahulu sebelum melanjutkan ke tutorial berikutnya.

### File yang Dihasilkan Breeze

- `app/Http/Controllers/Auth/*` — controller autentikasi (login, register, reset password, verifikasi email, dll)
- `app/Http/Controllers/ProfileController.php`
- `routes/auth.php`
- `resources/views/auth/*`, `resources/views/profile/*`
- `resources/views/layouts/*`
- `tests/Feature/Auth/*`, `tests/Feature/ProfileTest.php`

**Verifikasi:** `npm run build` sukses; `/login` 200; login admin & user berhasil.

---

## Module 5: Layout Admin

### Konsep Layout Admin

Layout Admin berfungsi sebagai kerangka tampilan utama untuk halaman admin, yang terdiri dari:

- Navbar
- Sidebar
- Area konten utama
- Footer

Setiap halaman admin hanya perlu mengisi konten, tanpa menulis ulang struktur HTML yang sama.

### Membuat Layout Admin

File: `resources/views/components/layouts/admin.blade.php`

- Menggunakan **Tailwind CSS 4** dan **DaisyUI 5** melalui Vite (`@tailwindcss/vite`), bukan CDN:
  - `resources/css/daisy.css` → `@plugin "daisyui"` + `@plugin "daisyui/theme"` dengan tema custom `bengtix` (warna & radius dipetakan ke token `site.css`)
  - Tailwind CSS → utility-first CSS framework untuk membangun UI secara cepat dan konsisten
  - DaisyUI → library komponen siap pakai (navbar, sidebar, button, card, modal, table, dll)
- Layout memuat `@vite(['resources/css/daisy.css', 'resources/css/site.css', 'resources/css/admin.css', 'resources/js/admin.js'])`
- Markup admin memakai kelas komponen DaisyUI: `drawer`/`drawer-toggle`/`drawer-side`/`drawer-content`/`drawer-overlay`, `menu`, `navbar`, `btn`, `modal`/`modal-box`/`modal-action`, `table`, `card`
- `{{ $slot }}` merupakan Blade Component Slot, area tempat konten halaman admin dirender.
- `@include('components.admin.sidebar')` memanggil komponen sidebar ke dalam layout admin.
- Menyediakan `@stack('scripts')` untuk script tambahan.

### Menyiapkan Aset Gambar

- Logo aplikasi: buat folder `public/assets/images`, lalu letakkan `logo_bengkod.svg` di dalamnya.
- Gambar event contoh (dari `EventSeeder`): simpan `konser_rock.jpg`, `pameran_seni.jpg`, dan `festival_makanan.jpg` ke folder `public/events`.
- Salin `konser_rock.jpg` ke `public/images` dengan nama `konser.jpeg` sebagai gambar default.

Susunan folder `public`:

```text
public/
├── assets/images/logo_bengkod.svg
├── events/
│   ├── konser_rock.jpg
│   ├── pameran_seni.jpg
│   └── festival_makanan.jpg
└── images/
    └── konser.jpeg
```

Folder `public` digunakan untuk aset statis, artinya file di dalamnya bisa langsung diakses oleh browser tanpa melalui proses backend Laravel.

### Membuat Sidebar Admin

File: `resources/views/components/admin/sidebar.blade.php`

- Menggunakan komponen `drawer` DaisyUI (`drawer-side`) dengan navigasi `menu`; buka/tutup drawer mobile memakai checkbox `drawer-toggle` + `drawer-overlay` dan animasi `adm-sidebar` dari `admin.css`.
- Menampilkan logo dari `public/assets/images/logo_bengkod.svg`.
- Menu: Dashboard, Manajemen Kategori, Manajemen Event, History Pembelian, dan tombol Logout.

**Verifikasi:** `php artisan view:cache` berhasil mengompilasi seluruh Blade view admin.

---

## Module 6: Dashboard Admin

Dashboard Admin adalah halaman utama yang hanya dapat diakses oleh pengguna dengan role admin. Dashboard menampilkan ringkasan data utama:

- Total Event
- Total Kategori
- Total Transaksi

### Buat DashboardController

```bash
php artisan make:controller Admin/DashboardController
```

File: `app/Http/Controllers/Admin/DashboardController.php`

```php
public function index()
{
    $totalEvents = Event::count();
    $totalCategories = \App\Models\Kategori::count();
    $totalOrders = Order::count();
    return view('admin.dashboard', compact('totalEvents', 'totalCategories', 'totalOrders'));
}
```

### Setup Route Dashboard

Edit `routes/web.php`:

```php
use App\Http\Controllers\Admin\DashboardController;

Route::middleware('auth')->group(function () {
    // ... route profile bawaan Breeze ...

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });
});
```

Penjelasan:

- Route hanya bisa diakses oleh user yang sudah login
- Dashboard dapat diakses melalui URL `/admin`
- Route admin diberi nama dengan awalan `admin.` (`->name('admin.')`), karena sidebar memanggil `route('admin.dashboard')`
- Route `/dashboard` bawaan Breeze jangan dihapus, karena masih dipakai halaman login, register, dan profile
- Pada Module 7, group route ini ditambahkan middleware `admin` (`Route::middleware('admin')->prefix('admin')->name('admin.')`)

### Buat View Dashboard

File: `resources/views/admin/dashboard.blade.php`

Menampilkan tiga card: Total Event, Kategori, Total Transaksi.

### Mengubah Sidebar

Edit `resources/views/components/admin/sidebar.blade.php`:

- Menu **Dashboard** diarahkan ke `route('admin.dashboard')` dengan highlight aktif `request()->routeIs('admin.dashboard')`.
- Tombol **Logout** diubah menjadi form `POST route('logout')` dengan `@csrf`.

### Testing Dashboard Admin

1. Login sebagai admin (`admin@gmail.com` / `password`)
2. Arahkan URL ke `/admin`
3. Dashboard tampil dengan layout dan sidebar
4. Klik tombol logout sehingga akan kembali ke halaman awal

**Verifikasi:** `/admin` 200 menampilkan angka total event/kategori/order; logout berfungsi.

---

## Module 7: Admin Middleware

Untuk membatasi akses halaman tertentu agar hanya dapat diakses oleh pengguna dengan role admin, diperlukan sebuah middleware khusus.

**Middleware** adalah komponen di Laravel yang berfungsi sebagai filter atau perantara antara request yang dikirim oleh pengguna dan response yang dikembalikan oleh aplikasi. Middleware berjalan sebelum request masuk ke Controller, cocok digunakan untuk:

- Autentikasi (login / belum login)
- Otorisasi (hak akses berdasarkan role)
- Proteksi halaman penting (admin, dashboard, dll)

Cara kerja sederhana: menerima request dari user → melakukan pengecekan tertentu → menentukan apakah request boleh dilanjutkan atau harus dihentikan.

### Membuat Middleware

```bash
php artisan make:middleware AdminMiddleware
```

File: `app/Http/Middleware/AdminMiddleware.php`

```php
public function handle(Request $request, Closure $next): Response
{
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request);
    }

    // If not admin, log out the user
    auth()->logout();
    return redirect('/login');
}
```

### Registrasi Middleware Admin

Edit `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

### Mengubah Route

Hapus konfigurasi lama lalu ganti dengan route yang dilindungi middleware di `routes/web.php`:

```php
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
```

Penjelasan:

- `middleware('admin')` → melindungi route dengan AdminMiddleware. Route lama sudah memakai `name('admin.')` sejak Module 6; yang ditambahkan di sini hanya `middleware('admin')`
- `prefix('admin')` → semua URL diawali `/admin`
- Route tetap berada di dalam group middleware `auth`, dan route `/dashboard` bawaan Breeze tetap ada supaya Register, Profile, dan tombol Dashboard tidak error
- Alias middleware `admin` didaftarkan di `bootstrap/app.php`
- `name('admin.')` → semua nama route diawali `admin.`

### Mengarahkan Login sesuai Role

Edit `app/Http/Controllers/Auth/AuthenticatedSessionController.php` pada method `store`:

```php
$request->authenticate();
$request->session()->regenerate();

$user = Auth::user();
if ($user->role === 'admin') {
    return redirect()->intended('/admin');
} else {
    return redirect()->intended('/');
}
```

### Testing Admin Middleware

1. Login menggunakan akun seeder (`admin@gmail.com` / `user@gmail.com`, password `password`)
2. Verifikasi redirect otomatis:
   - Admin → diarahkan ke `/admin`
   - User → diarahkan ke `/`
3. Uji proteksi route admin: login sebagai user lalu akses `/admin` → sistem otomatis logout dan redirect ke `/login`.

**Verifikasi:** semua skenario di atas diuji dengan HTTP request nyata; user yang mencoba `/admin` ter-logout (request berikutnya ke `/profile` → 302).

---

## Module 8: Manajemen Kategori

Modul ini membuat fitur manajemen kategori event untuk admin:

- Menampilkan daftar kategori
- Menambahkan kategori baru
- Mengedit kategori
- Menghapus kategori

Semua fitur dikelola melalui Admin Dashboard.

### Membuat Controller

```bash
php artisan make:controller Admin/CategoryController --resource
```

File: `app/Http/Controllers/Admin/CategoryController.php`

Controller resource menyediakan method:

- `index()` → menampilkan data
- `store()` → menyimpan data
- `update()` → mengubah data
- `destroy()` → menghapus data

Implementasi:

- `index()` → `Kategori::all()`, kirim ke view `admin.category.index`
- `store()` → validasi `nama` (`required|string|max:255|unique:kategoris,nama`), `Kategori::create()`, redirect dengan flash `success`
- `update()` → validasi `nama` dengan pengecualian ID saat ini, update data
- `destroy()` → `Kategori::destroy($id)`, redirect dengan flash `success`

### Setup Routes

Edit `routes/web.php`, tambahkan di dalam group admin middleware:

```php
use App\Http\Controllers\Admin\CategoryController;

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Category Management
    Route::resource('categories', CategoryController::class);
});
```

### Update Sidebar

Edit `resources/views/components/admin/sidebar.blade.php`:

- Link menu Kategori diarahkan ke `route('admin.categories.index')`.
- Highlight aktif menggunakan `request()->routeIs('admin.categories.*')`.

### Membuat View Manajemen Kategori

File: `resources/views/admin/category/index.blade.php`

- Notifikasi success (toast) yang hilang otomatis setelah 3 detik
- Tabel kategori (No, Nama Kategori, Aksi)
- Modal Tambah Kategori (`#add_modal`)
- Modal Edit Kategori (`#edit_modal`) dengan data dari atribut tombol (`data-id`, `data-nama`)
- Modal Hapus Kategori (`#delete_modal`)
- JavaScript untuk membuka modal dan mengatur `form.action` ke `/admin/categories/{id}`

### Testing Fitur Manajemen Kategori

1. Login sebagai Admin
2. Akses halaman dengan menekan menu **Manajemen Kategori** pada sidebar
3. Uji fitur tambah, edit, hapus
4. Pastikan data berubah sesuai aksi dan pesan sukses muncul

**Verifikasi:** create/update/delete via HTTP dan pengecekan database; index 200.

---

## Module 9: Manajemen Event

Modul ini membangun fitur manajemen event yang hanya dapat diakses oleh admin. Admin dapat:

- Mengelola data event (CRUD)
- Mengunggah gambar event

### Membuat Controller

```bash
php artisan make:controller Admin/EventController --resource
```

File: `app/Http/Controllers/Admin/EventController.php`

Method:

| Method | Fungsi |
|---|---|
| `index()` | Menampilkan daftar event (`Event::all()`) |
| `create()` | Form tambah event beserta daftar kategori |
| `store()` | Validasi + upload gambar + simpan event |
| `show()` | Detail event + daftar kategori + daftar tiket event |
| `edit()` | Form edit event + daftar kategori |
| `update()` | Validasi + upload gambar (opsional) + update event |
| `destroy()` | Hapus event |

Validasi `store`:

```php
'judul' => 'required|string|max:255',
'deskripsi' => 'required|string',
'tanggal_waktu' => 'required|date',
'lokasi' => 'required|string|max:255',
'kategori_id' => 'required|exists:kategoris,id',
'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
```

Upload gambar disimpan ke `public/events` dengan nama `time().'.'.$extension`, dan path lengkapnya (`events/namafile`) disimpan ke kolom `gambar` — sama seperti data contoh di `EventSeeder` (`events/konser_rock.jpg`). Dengan begitu semua halaman cukup menampilkan gambar dengan `asset($event->gambar)`. `user_id` diisi dari user yang sedang login.

### Storage Link

Perintah:

```bash
php artisan storage:link
```

Membuat symbolic link antara `storage/app/public` dengan `public/storage`. Pada implementasi ini gambar event disimpan langsung di `public/events` dan dibaca via helper `Event::imageUrl()` → `asset('events/...')`.

### Membuat View

| File | Isi |
|---|---|
| `resources/views/admin/event/index.blade.php` | Tabel event (No, Judul, Kategori, Tanggal, Lokasi, Aksi), tombol Detail/Edit/Hapus, modal hapus |
| `resources/views/admin/event/create.blade.php` | Form tambah event: judul, deskripsi, tanggal & waktu, lokasi, kategori, upload gambar + preview gambar |
| `resources/views/admin/event/edit.blade.php` | Form edit event dengan data terisi + preview gambar lama + preview gambar baru |
| `resources/views/admin/event/show.blade.php` | Detail event (field disabled) + preview gambar; pada modul 10 ditambahkan tabel tiket dan modal tiket |

### Setup Routes

Edit `routes/web.php` di dalam group admin middleware:

```php
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Event Management
    Route::resource('events', EventController::class);
});
```

### Update Sidebar

Edit `resources/views/components/admin/sidebar.blade.php`:

- Link menu Event diarahkan ke `route('admin.events.index')`.
- Highlight aktif menggunakan `request()->routeIs('admin.events.*')`.

### Testing Fitur Manajemen Event

1. Login sebagai Admin
2. Akses halaman dengan menekan menu **Manajemen Event** pada sidebar
3. Uji fitur tambah, detail, edit, hapus (termasuk upload gambar)
4. Pastikan data berubah sesuai aksi

**Verifikasi:** CRUD event via HTTP (store/update/destroy) dengan upload gambar; database berubah sesuai.

---

## Module 10: Manajemen Tiket

Modul ini membangun fitur manajemen tiket yang hanya dapat diakses oleh admin. Admin dapat menambahkan, mengubah, dan menghapus tiket untuk setiap event.

### Membuat Controller

```bash
php artisan make:controller Admin/TiketController --resource
```

File: `app/Http/Controllers/Admin/TiketController.php`

Method utama:

| Method | Fungsi |
|---|---|
| `store()` | Validasi `event_id`, `tipe`, `harga`, `stok` lalu `Tiket::create()` |
| `update()` | Validasi `tipe`, `harga`, `stok` lalu update tiket |
| `destroy()` | Hapus tiket lalu redirect ke detail event |

Validasi `store`:

```php
'event_id' => 'required|exists:events,id',
'tipe' => 'required|string|max:255',
'harga' => 'required|numeric|min:0',
'stok' => 'required|integer|min:0',
```

Redirect setelah aksi: `route('admin.events.show', $event_id)` dengan flash `success`.

### Membuat View

Tidak membuat view baru; fitur tiket ditambahkan pada halaman detail event:
`resources/views/admin/event/show.blade.php`

Komponen yang ditambahkan:

1. **Tabel tiket** — No, Tipe, Harga, Stok, Aksi (Edit/Hapus); list tiket diambil dari `$event->tikets`
2. **Modal Tambah Tiket** (`#add_ticket_modal`) — select tipe (`reguler` / `premium`), harga, stok; `event_id` hidden
3. **Modal Edit Tiket** (`#edit_ticket_modal`) — terisi dari atribut `data-tipe`, `data-harga`, `data-stok`
4. **Modal Hapus Tiket** (`#delete_modal`)
5. **JavaScript pendukung** — membuka modal, mengisi field, mengatur `form.action` ke `/admin/tickets/{id}`

### Setup Routes

Edit `routes/web.php` di dalam group admin middleware:

```php
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Tiket Management
    Route::resource('tickets', TiketController::class);
});
```

### Testing Fitur Manajemen Tiket

1. Login sebagai Admin
2. Akses halaman detail pada salah satu item Event
3. Uji fitur tambah, edit, hapus tiket
4. Pastikan data tiket dan stok berubah sesuai aksi

**Verifikasi:** tampilan detail event 200 memuat tabel tiket + modal; store/update/delete via HTTP ke `/admin/tickets`; perubahan tipe/harga/stok terverifikasi di database.

---

## Module 11: Riwayat Transaksi Admin

Pada modul ini dibangun fitur Manajemen Transaksi yang digunakan oleh Admin untuk memantau seluruh aktivitas pembelian tiket yang dilakukan oleh user:

- Admin dapat melihat semua transaksi yang terjadi
- Admin dapat mengecek detail transaksi untuk kebutuhan monitoring, validasi, atau laporan

### Membuat Controller

```bash
php artisan make:controller Admin/HistoriesController
```

File: `app/Http/Controllers/Admin/HistoriesController.php`

| Method | Fungsi |
|---|---|
| `index()` | `Order::latest()->get()` dikirim ke view `admin.history.index` |
| `show($id)` | `Order::findOrFail($id)` dikirim ke view `admin.history.show` |

### Setup Routes

Edit `routes/web.php` di dalam group admin middleware:

```php
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Histories
    Route::get('/histories', [HistoriesController::class, 'index'])->name('histories.index');
    Route::get('/histories/{id}', [HistoriesController::class, 'show'])->name('histories.show');
});
```

Tujuan routing:

- `/admin/histories` → halaman daftar transaksi
- `/admin/histories/{id}` → halaman detail transaksi
- Middleware admin menjaga agar hanya admin yang dapat mengakses; user biasa tidak bisa membuka halaman ini.

### Update Sidebar (Tambah Menu History Pembelian)

Edit `resources/views/components/admin/sidebar.blade.php`:

```blade
<!-- History item -->
<li class="{{ request()->routeIs('admin.histories.*') ? 'bg-gray-200 rounded-lg' : '' }}">
    <a href="{{ route('admin.histories.index') }}" ... data-tip="History">
        ...
        <span class="is-drawer-close:hidden">History Pembelian</span>
    </a>
</li>
```

Menu ini ditampilkan khusus di sidebar admin, mengarah ke halaman daftar transaksi, dan memakai `request()->routeIs()` agar menu aktif otomatis saat dibuka.

### Membuat View History Admin

Struktur folder:

```text
resources/views/admin/history/
├── index.blade.php
└── show.blade.php
```

#### Halaman `index.blade.php`

Menampilkan seluruh transaksi pembelian secara ringkas dengan kolom:

- No
- Nama Pembeli → diambil dari relasi `user`
- Event → event yang dibeli
- Tanggal Pembelian → `created_at->format('d M Y')`
- Total Harga
- Aksi → tombol menuju halaman detail

Jika data kosong, sistem menampilkan pesan: “Tidak ada history pembelian tersedia.”

#### Halaman Detail Transaksi

File: `resources/views/admin/history/show.blade.php`

- Menampilkan info order (ID, tanggal order) dan event (gambar, judul, lokasi)
- Daftar item dari `$order->detailOrders`: tipe tiket, `Qty`, subtotal
- Total harga
- Tombol kembali ke riwayat

### Testing Fitur Riwayat Transaksi Admin

1. Login sebagai Admin
2. Akses halaman history pembelian pada sidebar
3. Pastikan halaman menampilkan data yang sesuai dengan yang ada di database

**Verifikasi:** `/admin/histories` 200 menampilkan data pembeli/event/total; `/admin/histories/1` 200 menampilkan `Order #1`, `Qty: 1`, total `1.500.000`.

---

## Module 12: Homepage Pembeli

Halaman homepage **BengTix** adalah halaman utama yang dapat diakses oleh user tanpa login (guest). Homepage menjadi pintu masuk aplikasi dan menampilkan daftar event yang tersedia beserta kategorinya.

### Menyiapkan Aset Gambar

Aset gambar sudah disiapkan di Module 5:

- logo `public/assets/images/logo_bengkod.svg`
- gambar event contoh di `public/events/`
- gambar default `public/images/konser.jpeg`

Cukup pastikan file-file tersebut sudah ada. Komponen `event-card` menampilkan gambar dengan `asset($image)` (dan fallback `asset('images/konser.jpeg')` jika kosong).

### Menyiapkan Layout App

File: `resources/views/components/layouts/app.blade.php`

- Memuat Tailwind CSS 4 & DaisyUI 5 via Vite (`resources/css/daisy.css`) bersama design system `site.css`
- Memuat aset Vite (`@vite(['resources/css/daisy.css', 'resources/css/site.css', 'resources/js/site.js'])`)
- Menyertakan `@include('components.user.navigation')`
- Memakai kelas DaisyUI `navbar` (header), `btn` (tombol), dan `card`/`card-body`/`card-title` (komponen `event-card`)
- Menyediakan area `$slot` untuk konten halaman

### Blade Component

Blade Component adalah potongan UI yang:

- Dapat digunakan kembali (reusable)
- Memiliki struktur HTML sendiri
- Bisa menerima data (props)
- Membuat kode lebih rapi dan terorganisir

**Tanpa component:** kode seperti tombol ditulis berulang → kode duplikat, sulit diubah, tidak konsisten.
**Dengan component:** struktur HTML ditulis sekali, menerima data dinamis, perubahan cukup di satu tempat.

Konsep kunci component:

- `@props` → mendeklarasikan data yang diterima component
- `{{ $attributes }}` → meneruskan atribut HTML tambahan (seperti `href`, `class`) ke elemen

### Membuat Komponen Homepage

| File | Deskripsi |
|---|---|
| `resources/views/components/user/navigation.blade.php` | Navbar: logo, dropdown mobile, input pencarian, tombol Login/Register untuk guest, menu user (Riwayat Pembelian, Logout) untuk auth |
| `resources/views/components/user/event-card.blade.php` | Props: `title`, `date`, `location`, `price`, `image`, `href`. Menampilkan card event: gambar, judul, tanggal terformat Indonesia, lokasi, harga termurah (`Rp ...`) |
| `resources/views/components/user/category-pill.blade.php` | Props: `active`, `label`. Tombol pill kategori; aktif memakai `!bg-blue-800 !text-white`, non-aktif border biru |

### Membuat Tampilan Homepage

Controller:

```bash
php artisan make:controller User/HomeController
```

File: `app/Http/Controllers/User/HomeController.php`

```php
public function index(Request $request)
{
    $categories = Kategori::all();

    $eventsQuery = Event::withMin('tikets', 'harga')
        ->orderBy('tanggal_waktu', 'asc');

    if ($request->has('kategori') && $request->kategori) {
        $eventsQuery->where('kategori_id', $request->kategori);
    }

    $events = $eventsQuery->get();

    return view('home', compact('events', 'categories'));
}
```

Penjelasan alur controller:

1. Mengambil semua kategori
2. Membuat query event (dengan harga minimum tiket via `withMin('tikets', 'harga')`, urut tanggal)
3. Filter berdasarkan kategori (`?kategori=id`)
4. Kirim data ke view `home`

### Setup Route

Edit `routes/web.php`:

```php
use App\Http\Controllers\User\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
```

(dari route bawaan `Route::get('/', function () { return view('welcome'); });`)

### Buat View Homepage

File: `resources/views/home.blade.php`

- Hero split (teks + jendela foto event terdekat) dengan reveal kata "Hi, Amankan Tiketmu yuk." dan "BengTix: Beli tiket, auto asik." + CTA, statistik (event/kategori/tiket/transaksi), serta kartu "Event terdekat"
- Section **Event**: judul, deretan Category Pill (`Semua` + seluruh kategori dari database), pencarian (`?search=`), urutan (`?sort=terdekat|termurah`), dan jumlah hasil
- Grid event 3 kolom (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`) yang menampilkan `<x-user.event-card>` dengan badge kategori, harga termurah, dan empty state saat filter kosong
- Section **Cara Pesan** (3 langkah) dan footer dengan wordmark besar
- Detail markup & motion ada di `resources/css/site.css` dan `resources/js/site.js` (lihat `CREDITS.md`)

Penjelasan Category Pill:

- `label` → teks yang ditampilkan
- `active` → menentukan kategori yang sedang dipilih
- Jika tidak ada parameter kategori, maka tombol **Semua** aktif
- `@foreach($categories as $kategori)` → looping kategori dari database

Penjelasan Event Card:

- Setiap event ditampilkan menggunakan Event Card Component
- Data dikirim melalui props
- Harga sudah diformat (`Rp ...`)
- Tampilan event konsisten dan reusable

### Testing Homepage

1. Jalankan server dan buka halaman utama (`/`)
2. Pastikan homepage tampil dengan benar (hero section, daftar event, dan kategori)
3. Tambahkan data event melalui halaman admin
4. Refresh homepage dan pastikan event yang ditambahkan muncul
5. Klik kategori dan pastikan event terfilter sesuai kategori yang dipilih
6. Klik **Semua** untuk menampilkan seluruh event kembali

**Verifikasi:** `/` 200 menampilkan hero, 3 event, 3 kategori, harga `Rp 200.000` / `Rp 300.000` / `Rp 500.000`; `/?kategori=1` hanya menampilkan Konser Musik Rock; gambar dan logo 200.

---

## Module 13: Detail Event

Halaman detail event menampilkan informasi lengkap sebuah event beserta daftar tiket yang bisa dibeli oleh user. Halaman ini menjadi jembatan utama antara user dan proses pembelian tiket.

### Membuat Controller

```bash
php artisan make:controller User/EventController
```

File: `app/Http/Controllers/User/EventController.php`

```php
public function show(Event $event)
{
    $event->load(['tikets', 'kategori', 'user']);

    return view('events.show', compact('event'));
}
```

Penjelasan controller:

- Method `show(Event $event)` menggunakan **Route Model Binding**
- `$event->load([...])` digunakan untuk **eager loading** (menghindari N+1 query)
- Data event dikirim ke view `events.show`

### Setup Route

Edit `routes/web.php`, tambahkan route untuk detail event:

Ada dua class bernama `EventController` (Admin dan User), jadi keduanya diberi nama alias. Ganti baris `use App\Http\Controllers\Admin\EventController;` yang lama dengan dua baris alias di bawah, lalu ubah route resource event di grup admin menjadi `Route::resource('events', AdminEventController::class);`.

```php
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\User\EventController as UserEventController;

Route::get('/events/{event}', [UserEventController::class, 'show'])->name('events.show');
```

Gambar event ditampilkan dengan `asset($event->gambar)`, karena kolom `gambar` sudah berisi path lengkap (misalnya `events/konser_rock.jpg`).

### Buat View Detail Event

File: `resources/views/events/show.blade.php`

Struktur halaman:

- Breadcrumb Beranda / Event / nama event
- Card utama: gambar event, judul, tanggal & lokasi, badge kategori & penyelenggara, deskripsi
- **Pilih Tiket**: list tiket (tipe, stok, harga, stepper `/− input +`, subtotal)
- **Aside Ringkasan Pembelian** (sticky): jumlah item, total, daftar tiket terpilih
  - Jika login → tombol **Checkout**
  - Jika belum login → tombol **Login untuk Checkout**
- **Modal Checkout** (`#checkout_modal`) berisi ringkasan item + total + tombol Konfirmasi
- JavaScript:
  - Objek `tickets` berisi `id`, `price`, `stock`, `tipe` per tiket
  - `updateSummary()` menghitung jumlah item, total, daftar terpilih, serta menonaktifkan tombol Checkout jika kosong
  - Tombol `+` / `−` dan input manual dibatasi `0..stok`
  - `updateTicketSubtotal(id)` memperbarui subtotal per tiket
  - `openCheckout()` mengisi modal dan memanggil `showModal()`

### Ubah Homepage

Edit `resources/views/home.blade.php`, tambahkan `:href="route('events.show', $event)"` pada `<x-user.event-card>`:

```blade
<x-user.event-card :title="$event->judul" :date="$event->tanggal_waktu" :location="$event->lokasi"
    :price="$event->tikets_min_harga" :image="$event->gambar" :href="route('events.show', $event)" />
```

Penjelasan: properti `href` ditambahkan agar card event mengarah ke halaman detail event melalui `route('events.show', $event)`.

### Testing Show Detail Event

1. Akses halaman detail event dari homepage
2. Pastikan informasi event tampil (judul, tanggal, lokasi, kategori, deskripsi, gambar)
3. Cek daftar tiket muncul dengan harga, stok, dan stepper
4. Uji interaksi tambah & kurang tiket (total & ringkasan berubah)
5. Uji status login: guest melihat tombol **Login untuk Checkout**, user login melihat tombol **Checkout**

**Verifikasi:** `/events/1` 200 (guest & login); data tiket ter-render di JS; tombol checkout sesuai status login; href card homepage `/events/1..3`.

---

## Module 14: Order Tiket

Modul ini menangani proses pemesanan tiket:

- Menyimpan order
- Mengurangi stok tiket
- Menampilkan riwayat pembelian
- Menampilkan detail pesanan user

### Membuat Controller

```bash
php artisan make:controller User/OrderController
```

File: `app/Http/Controllers/User/OrderController.php`

| Method | Fungsi |
|---|---|
| `index()` | Menampilkan riwayat pembelian user (`Order::where('user_id', ...)->with('event')->orderBy('created_at', 'desc')->get()`) |
| `show(Order $order)` | Menampilkan detail pesanan (`$order->load('detailOrders.tiket', 'event')`) |
| `store(Request $request)` | Menyimpan order + detail order + mengurangi stok dalam transaksi database; mengembalikan JSON |

Validasi `store`:

```php
'event_id' => 'required|exists:events,id',
'items' => 'required|array|min:1',
'items.*.tiket_id' => 'required|integer|exists:tikets,id',
'items.*.jumlah' => 'required|integer|min:1',
```

Alur `store`:

1. Buka `DB::transaction`
2. Lock baris tiket (`Tiket::lockForUpdate()->findOrFail(...)`)
3. Cek stok: jika stok < jumlah → lempar exception `Stok tidak cukup untuk tipe: {tipe}`
4. Hitung total (`harga × jumlah`)
5. Buat `Order` (`user_id`, `event_id`, `order_date` = now, `total_harga`)
6. Buat `DetailOrder` per item (`order_id`, `tiket_id`, `jumlah`, `subtotal_harga`)
7. Kurangi `stok` tiket
8. Sukses → response JSON `{"ok": true, "order_id": ..., "redirect": "<route orders.index>"}`
9. Gagal → HTTP 422 `{"ok": false, "message": "..."}`

### Setup Route

Edit `routes/web.php`, tambahkan di dalam group `auth`:

```php
use App\Http\Controllers\User\OrderController;

Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});
```

### Buat View Order

File di folder `resources/views/orders/`:

- `index.blade.php` — daftar riwayat pembelian: card per order dengan gambar event, `Order #id`, tanggal, nama event, total harga, tombol **Lihat Detail**; jika kosong menampilkan `Anda belum memiliki pesanan.`
- `show.blade.php` — detail pemesanan: info order, gambar & info event, daftar item (`tipe`, `Qty`, subtotal), total, tombol kembali ke riwayat

### Ubah Detail Event (Checkout AJAX)

Tambahkan script fetch pada `resources/views/events/show.blade.php`. Tempel kode di dalam `<script>` yang sudah ada (dari Module 13), tepat sebelum baris `// init`. Jangan membuat `<script>` baru, karena kode ini memakai variabel `tickets` yang ada di dalam script tersebut.

```javascript
document.getElementById('confirmCheckout').addEventListener('click', async () => {
  ...
  const res = await fetch("{{ route('orders.store') }}", {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({ event_id: {{ $event->id }}, items })
  });
  ...
  window.location.href = data.redirect || '{{ route('orders.index') }}';
});
```

Penjelasan:

- Mengirim data ke `OrderController@store`
- Menggunakan CSRF token Laravel (meta `csrf-token` pada layout)
- Data dikirim dalam format JSON
- Tidak reload halaman (AJAX), lalu redirect ke riwayat pembelian setelah sukses
- Jika gagal → menampilkan pesan error dari response

### Ubah Navigation

Edit `resources/views/components/user/navigation.blade.php`, arahkan menu **Riwayat Pembelian** ke `route('orders.index')`:

```blade
<li>
    <a href="{{ route('orders.index') }}" class="justify-between">
        Riwayat Pembelian
    </a>
</li>
```

### Testing Fitur Order Tiket

1. **Akses Detail Event** — buka homepage, klik salah satu event, pastikan halaman detail tampil
2. **Coba Pilih Tiket** — klik `+` untuk menambah jumlah tiket, pastikan ringkasan & total berubah
3. **Cek Riwayat Pembelian** — pastikan order baru muncul, total harga sesuai, event sesuai
4. **Cek Detail Order** — klik **Lihat Detail**, pastikan item/total sesuai
5. **Validasi Stok** — coba beli tiket hingga stok habis, pastikan sistem menolak dengan pesan stok tidak cukup

**Verifikasi (HTTP/JSON):**

- `POST /orders` dengan `{"event_id":1,"items":[{"tiket_id":1,"jumlah":2}]}` → 200 `{"ok":true,"order_id":3,"redirect":"http://127.0.0.1:8000/orders"}`
- Stok tiket 1 turun dari 100 → 98; baris `orders` dan `detail_orders` tersimpan
- `/orders` 200 menampilkan order baru; `/orders/3` 200 menampilkan `premium`, `Qty: 2`, total `3.000.000`
- `jumlah: 999` (melebihi stok) → HTTP 422 `Stok tidak cukup untuk tipe: premium`, stok tidak berubah

---

## Soal 1: Manajemen Tipe Pembayaran (Capstone Challenge)

**Tujuan:** menambahkan fitur CRUD tipe pembayaran di panel admin agar admin dapat mengelola metode pembayaran yang tersedia di sistem (transfer bank, e-wallet, cash, dan lainnya).

### Database

Tabel `tipe_pembayarans` — migration `2026_12_19_180000_create_tipe_pembayarans_table.php`:

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint unsigned, PK | auto increment |
| `nama` | varchar(255), unique | nama tipe pembayaran |
| `created_at`, `updated_at` | timestamp | |

### Model

`app/Models/TipePembayaran.php` — `$fillable = ['nama']`.

### Controller

`app/Http/Controllers/Admin/PaymentTypeController.php`:

| Method | Fungsi | Validasi |
|---|---|---|
| `index` | menampilkan daftar tipe pembayaran | — |
| `store` | menambah tipe pembayaran | `nama: required\|string\|max:255\|unique:tipe_pembayarans,nama` |
| `update` | memperbarui nama tipe pembayaran | `nama: required\|string\|max:255\|unique:tipe_pembayarans,nama,{id}` |
| `destroy` | menghapus tipe pembayaran | — |

Pesan validasi dalam Bahasa Indonesia: "Nama tipe pembayaran wajib diisi." dan "Nama tipe pembayaran sudah terdaftar."

### Route

Route resource di dalam group middleware `admin` dengan prefix `/admin` dan nama `admin.*`:

| Method | URI | Name | Action |
|---|---|---|---|
| GET | `/admin/payment-types` | `admin.payment-types.index` | `PaymentTypeController@index` |
| POST | `/admin/payment-types` | `admin.payment-types.store` | `PaymentTypeController@store` |
| PUT/PATCH | `/admin/payment-types/{payment_type}` | `admin.payment-types.update` | `PaymentTypeController@update` |
| DELETE | `/admin/payment-types/{payment_type}` | `admin.payment-types.destroy` | `PaymentTypeController@destroy` |

### View

`resources/views/admin/payment-type/index.blade.php` memakai layout admin yang sama dengan modul lain: panel tabel (No, Nama Tipe Pembayaran, Aksi) dan tiga `<dialog>` modal (`#add_modal`, `#edit_modal`, `#delete_modal`) dengan fungsi `openEditModal()` dan `openDeleteModal()`.

Sidebar admin (`resources/views/components/admin/sidebar.blade.php`) ditambah menu **Manajemen Tipe Pembayaran** dengan ikon `receipt` setelah Manajemen Event.

### Seeder

`database/seeders/PaymentTypeSeeder.php` (dipanggil di `DatabaseSeeder`) mengisi data awal: **Transfer Bank**, **E-Wallet**, **Cash**.

### Testing Fitur Manajemen Tipe Pembayaran

1. Login sebagai admin (`admin@gmail.com` / `password`), klik **Manajemen Tipe Pembayaran** di sidebar
2. Klik **Tambah Tipe Pembayaran**, isi nama (mis. `QRIS`), klik **Simpan** — toast sukses, baris baru muncul
3. Tambah nama yang sama — muncul toast error "Nama tipe pembayaran sudah terdaftar."
4. Klik **Edit** pada baris, ubah nama, klik **Simpan** — toast sukses, nama berubah
5. Klik **Hapus** pada baris, konfirmasi — toast sukses, baris hilang
6. Akses `/admin/payment-types` sebagai guest atau user biasa — diarahkan ke `/login`

**Verifikasi (browser + HTTP):**

- `php artisan migrate` + `PaymentTypeSeeder` → 3 baris awal (`Transfer Bank`, `E-Wallet`, `Cash`); `migrate:fresh --seed` di database sementara juga terisi lengkap
- CRUD via browser: create `QRIS` → toast "Tipe pembayaran berhasil ditambahkan."; duplikat → error "Nama tipe pembayaran sudah terdaftar."; nama kosong/spasi → error "Nama tipe pembayaran wajib diisi."; edit → toast "Tipe pembayaran berhasil diperbarui."; delete → toast "Tipe pembayaran berhasil dihapus."; 0 console error
- Guard: guest `/admin/payment-types` → 302 `/login`; user biasa → 302 `/login` dan sesi logout; POST guest tanpa CSRF → 419
- Mobile 390px: link sidebar terlihat di drawer, tidak ada horizontal overflow

### Integrasi Tipe Pembayaran ke Checkout & Riwayat

Tipe pembayaran tidak hanya dikelola admin, tetapi juga dipakai saat checkout dan ditampilkan di riwayat:

| Bagian | Perubahan |
|---|---|
| Tabel `orders` | Kolom baru `tipe_pembayaran_id` (FK nullable ke `tipe_pembayarans`, `nullOnDelete`) — migration `2026_12_19_190000_add_tipe_pembayaran_id_to_orders_table.php`. Transaksi lama di-backfill ke tipe pembayaran pertama (`Transfer Bank`). |
| Model `Order` | `tipe_pembayaran_id` di `$fillable` + relasi `tipePembayaran()` (`belongsTo`). `TipePembayaran` punya relasi `orders()` (`hasMany`). |
| `User\EventController@show` | Mengirim `$paymentTypes` (urut `id`) ke halaman detail event. |
| `events/show.blade.php` | Di modal **Konfirmasi Pembelian** (sebelum klik Konfirmasi) ada bagian **Metode Pembayaran** berisi radio pilihan dari tabel `tipe_pembayarans` + pesan error inline "Pilih metode pembayaran terlebih dahulu." bila belum dipilih. |
| `User\OrderController@store` | Validasi `tipe_pembayaran_id: required\|integer\|exists:tipe_pembayarans,id` (pesan: "Pilih tipe pembayaran terlebih dahulu." / "Tipe pembayaran tidak valid."), disimpan ke `orders.tipe_pembayaran_id` dalam transaksi yang sama. |
| Riwayat pembeli (`orders/index`) | Badge metode pembayaran pada setiap kartu order. Detail order (`orders/show`) menampilkan baris **Metode Pembayaran** di Rincian Pesanan. |
| Riwayat admin (`admin/history/*`) | Kolom **Metode Pembayaran** di tabel daftar transaksi dan baris **Metode Pembayaran** di Detail Pemesanan. `HistoriesController` + `DashboardController` eager-load `tipePembayaran`. |
| `PaymentTypeController@destroy` | Menolak hapus bila tipe pembayaran masih dipakai order: toast error "Tipe pembayaran masih digunakan oleh transaksi dan tidak dapat dihapus." |
| Seeder | `PaymentTypeSeeder` dijalankan sebelum `OrderSeeder`; dua order contoh memakai `tipe_pembayaran_id = 1`. |

**Testing Integrasi Checkout & Riwayat:**

1. Login sebagai user, buka detail event, pilih tiket, klik **Checkout**
2. Di modal **Konfirmasi Pembelian**, pilih salah satu **Metode Pembayaran** (Transfer Bank / E-Wallet / Cash)
3. Klik **Konfirmasi** → redirect ke **Riwayat Pembelian**, order baru menampilkan badge metode yang dipilih
4. Buka **Lihat Detail** → baris **Metode Pembayaran** sesuai pilihan
5. Login admin → **History Pembelian** → kolom Metode Pembayaran terisi; buka **Detail** → baris Metode Pembayaran terisi
6. Di **Manajemen Tipe Pembayaran**, coba hapus tipe yang dipakai transaksi → ditolak dengan toast error

**Verifikasi (browser + HTTP):**

- Modal checkout menampilkan opsi `Transfer Bank`, `E-Wallet`, `Cash`; klik Konfirmasi tanpa memilih → error inline "Pilih metode pembayaran terlebih dahulu.", modal tetap terbuka; setelah memilih E-Wallet error hilang
- Konfirmasi dengan E-Wallet → `POST /orders` 200, redirect `/orders`, toast "Pesanan berhasil dibuat.", kartu order baru menampilkan badge `E-Wallet`; halaman detail menampilkan `Metode Pembayaran E-Wallet`
- API: tanpa `tipe_pembayaran_id` → 422; `tipe_pembayaran_id: 9999` → 422 (pesan validasi `tipe_pembayaran_id`)
- Admin: History Pembelian menampilkan kolom Metode Pembayaran (E-Wallet/Transfer Bank), Detail Pemesanan menampilkan baris Metode Pembayaran; hapus E-Wallet (dipakai order #7) → ditolak "Tipe pembayaran masih digunakan oleh transaksi dan tidak dapat dihapus.", data tetap 3
- `migrate:fresh --seed` di database sementara → 2 order contoh terisi `Transfer Bank`, 3 tipe pembayaran tersedia
- Mobile 390px: modal checkout muat (lebar 358px), opsi 306px, tanpa horizontal overflow, radio terpilih menampilkan titik biru

---

## Akun Seeder

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `password` |
| User | `user@gmail.com` | `password` |

Tipe pembayaran awal (tabel `tipe_pembayarans`): `Transfer Bank`, `E-Wallet`, `Cash`. Order contoh di seeder memakai `Transfer Bank`.

---

## Catatan Implementasi

- **DaisyUI 5 via Vite** — Tailwind CSS 4 + DaisyUI 5 dipasang lewat `@tailwindcss/vite` (`vite.config.js`) dengan tema custom `bengtix` di `resources/css/daisy.css` (warna/radius dipetakan ke token `site.css`: base-100 `#ffffff`, base-200 `#ecf1f5`, base-300 `#ddebf6`, base-content `#06132e`, primary `#2b3bff`, radius field pill, radius box 22px). Kelas komponen DaisyUI diadopsi di markup: `btn` (semua tombol `bt-btn`/`adm-btn`), `modal`/`modal-box`/`modal-action` (dialog admin & checkout), `drawer`/`drawer-toggle`/`drawer-side`/`drawer-content`/`drawer-overlay` + `menu` + `navbar` (shell admin), `table` (tabel admin), `card`/`card-body`/`card-title` (event card, panel admin, order card, stat card). Tampilan tetap dikendalikan `site.css`/`admin.css` (unlayered) yang meng-override default DaisyUI. `resources/css/app.css` untuk halaman Breeze memakai `@import "tailwindcss"` + `@plugin "@tailwindcss/forms"`; `postcss.config.js` & `tailwind.config.js` lama dihapus.
- **Redesign UI (setelah Module 14)** — tampilan pembeli (homepage, detail event, riwayat pembelian) dirombak memakai design system baru di `resources/css/site.css` + `resources/js/site.js` (palet pale-blue/navy/electric-blue, font National Park + Golos Text, kartu & pill rounded, masked text reveal, photo-window reveal, scroll reveal, count-up stat, pulsing dot, mobile overlay menu). Referensi & lisensi dicatat di `CREDITS.md`. Semua route, ID JavaScript checkout, dan alur modul tetap sama.
- **Redesign Auth & Admin** — seluruh halaman autentikasi Breeze (login, register, lupa/reset password, konfirmasi password, verifikasi email) memakai layout split baru `resources/views/layouts/guest.blade.php` (form + panel visual event; tombol lihat password & isi akun demo di login). Panel admin memakai shell baru `resources/css/admin.css` + `resources/js/admin.js` (sidebar navy, topbar sticky, drawer mobile via checkbox, stat card dashboard + 5 transaksi terbaru, tabel CRUD dengan modal `<dialog>`, toast kanan-bawah, form event dengan preview gambar). Semua nama field, ID modal, route, dan method controller Notion tidak berubah.
- **DashboardController** — ditambah `$totalTickets` dan `$recentOrders` (5 order terbaru) untuk kartu stat dan tabel transaksi terbaru; `Admin\EventController@index` memakai eager loading `kategori` + `tikets`.
- **Homepage query tambahan** — `HomeController@index` mendukung `?search=` (judul/lokasi), `?sort=terdekat|termurah`, data `$featured` untuk hero, dan `$stats` (event/kategori/tiket/transaksi).
- **Gambar event** — helper `Event::imageUrl()` dipakai di view pembeli & admin; file gambar event berada di `public/events/` (gambar default `public/images/konser.jpeg`).
- **Update Notion (2026-12-24)** — Notion di-update: path gambar event diseragamkan ke `public/events/{file}` + kolom `gambar` berisi `events/{file}` + view memanggil `asset($event->gambar)` (Module 5, 9, 12, 13); catatan Module 1 (`laravel:12.*`, `.env` default sqlite), Module 2 (urutan timestamp migration & `migrate:fresh` wajib), Module 3 (jangan jalankan dua cara seeding), import model di Module 8–10, dan penempatan script checkout Module 14. Repo disesuaikan ke ketentuan baru tersebut.

Penyesuaian kecil terhadap spesifikasi Notion agar aplikasi berjalan konsisten:

- **Path gambar event** — mengikuti update Notion: upload disimpan ke `public/events/{timestamp}.{ext}` dan kolom `gambar` menyimpan `events/{ext}`; `Event::imageUrl()` tetap menormalkan nilai lama tanpa prefix `events/` sehingga data lama aman.
- **Nama route kategori** — implementasi mengikuti code block Notion/controller: `resources/views/admin/category/index.blade.php` dengan route `admin.categories.*`.
- **Validasi kategori** — ditambahkan rule `unique:kategoris,nama` (create) dan `unique:kategoris,nama,{id}` (update) karena kolom `nama` memiliki constraint unique; tanpa ini duplikat menghasilkan error database.
- **Route order** — semua route `/orders` berada di dalam middleware `auth` (Notion menuliskan route tanpa middleware, padahal `OrderController@store` memakai `Auth::user()`).
- **Script checkout** — handler `confirmCheckout` diletakkan satu closure dengan script tiket agar variabel `tickets` dapat diakses; `checkoutButton` null-safe untuk guest yang tidak memiliki tombol Checkout; pesan error `Konfirmasi (placeholder)` mengikuti teks pada code block Notion.
- **Aset placeholder** — file logo `logo_bengkod.svg` dan gambar event dari Notion tidak dapat diunduh tanpa login; dibuat placeholder lokal agar tidak ada gambar rusak.
- **Halaman dashboard** — route `/dashboard` bawaan Breeze tetap ada, tetapi login diarahkan ke `/admin` (admin) atau `/` (user).

---

## Riwayat Commit GitHub

Repository: https://github.com/Handy-Wibowo/wbk-2026-ticketing-app

| # | Commit | Pesan |
|---|---|---|
| 1 | `b80f0f9` | feat: module 1 - laravel setup + env + db migrate |
| 2 | `e6ee551` | feat: module 2 - migrations and models |
| 3 | `89dd307` | feat: module 3 - seeders |
| 4 | `b5e969c` | feat: module 4 - authentication system with laravel breeze |
| 5 | `1a1b1d2` | feat: module 5 - admin layout and sidebar |
| 6 | `589da18` | feat: module 6 - admin dashboard |
| 7 | `ccac641` | feat: module 7 - admin middleware and role redirect |
| 8 | `7135b41` | feat: module 8 - kategori management CRUD |
| 9 | `75ebb94` | feat: module 9 - event management CRUD with image upload |
| 10 | `240ab90` | feat: module 10 - tiket management |
| 11 | `6b502dc` | feat: module 11 - riwayat transaksi admin |
| 12 | `e7c0508` | feat: module 12 - homepage pembeli |
| 13 | `913ed08` | feat: module 13 - detail event |
| 14 | `79b8ca4` | feat: module 14 - order tiket |
| 15 | `b9dd24e` | docs: add project readme and setup guide |
