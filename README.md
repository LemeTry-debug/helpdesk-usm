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

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Pertemuan 1 — Ringkasan alur request

Saat browser membuka `/tickets`, permintaan HTTP diterima oleh route `GET /tickets` pada `routes/web.php`.
Route memanggil method `index()` pada `TicketController`.
Controller membuat dua data tiket dummy dan meneruskannya ke view `tickets.index`.
View `resources/views/tickets/index.blade.php` membaca data tersebut dan menghasilkan HTML.
Respons HTML dikirim kembali oleh Laravel ke browser untuk ditampilkan.
Dengan demikian, route menentukan pemetaan URL ke aksi, controller menyiapkan data, dan view bertanggung jawab menyajikan tampilan.

## Pertemuan 2 — Database, relasi, dan seeder

Relasi sederhana:

```text
User 1 --- * Ticket * --- 1 Category
```

- Satu `User` memiliki banyak `Ticket`.
- Satu `Category` memiliki banyak `Ticket`.
- Setiap `Ticket` dimiliki oleh satu `User` dan satu `Category`.

Menjalankan baseline P2:

```bash
php artisan migrate:fresh --seed
php artisan db:seed
php artisan db:seed
```

Jalankan tugas tambahan P2 secara terpisah:

```bash
php artisan db:seed --class=P02AdditionalSeeder
```

Contoh query P2:

```php
$alya = App\Models\User::where('email', 'alya@example.test')->first();
$alya->tickets()->count();

App\Models\Ticket::whereHas('category', fn ($query) =>
    $query->where('name', 'Jaringan')
)->get();

App\Models\Ticket::where('priority', 'high')->get();

App\Models\Ticket::with(['user', 'category'])->first()->toArray();
```

`category_id` sebaiknya foreign key agar setiap tiket hanya merujuk kategori yang benar-benar ada dan perubahan/penghapusan data dapat dikendalikan konsisten oleh constraint database.

## Pertemuan 7 — Kontrak Endpoint API

Endpoint P7 didaftarkan pada `routes/web.php`, memakai session cookie/middleware `web` dan `auth`, serta harus dipanggil dari origin yang sama. Endpoint bukan API bearer-token/Sanctum.

### Daftar tiket

- **Method/URL:** `GET /api/tickets`
- **Parameter:** `q` opsional (maks. 120 karakter), `status` opsional (`open`, `in_progress`, `resolved`), `priority` opsional (`low`, `medium`, `high`), dan `page` bawaan pagination.
- **Sukses:** `200` dengan:

```json
{
  "data": [],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "total": 0
  }
}
```

- **Contoh filter:** `GET /api/tickets?status=open&priority=high&page=2`

### Buat tiket

- **Method/URL:** `POST /api/tickets`
- **Header:** `Accept: application/json`, `Content-Type: application/json`, dan `X-CSRF-TOKEN` yang diambil dari meta CSRF; request memakai cookie session origin yang sama.
- **Body contoh:**

```json
{
  "title": "Wi-Fi ruang praktikum terputus",
  "description": "Koneksi terputus saat latihan selama beberapa menit.",
  "category_id": 1,
  "priority": "high"
}
```

- **Sukses:** `201` dan objek tiket pada `data`, dengan `status` otomatis `open`.
- **Error:** `422` dengan `errors` untuk input tidak valid.

### Detail tiket

- **Method/URL:** `GET /api/tickets/{ticket}`
- **Sukses:** `200` dan objek tiket pada `data`.
- **Error kepemilikan:** `403` jika tiket bukan milik user login.
- **Tidak ada:** `404` jika ID tidak ditemukan.

### Respons error lain

- `401`: tidak login dan request meminta JSON.
- `403`: Gate kepemilikan menolak detail tiket pengguna lain.
- `404`: tiket tidak ada.
- `422`: parameter filter atau body create tidak memenuhi validasi.

Catatan request browser:

```javascript
const res = await fetch('/api/tickets', {
  credentials: 'same-origin',
  headers: {'Accept': 'application/json'}
});
console.log(res.status, await res.json());
```

Untuk POST, ambil token dari `<meta name="csrf-token">`, kirim `X-CSRF-TOKEN`, dan sertakan `credentials: 'same-origin'`. Request POST tanpa token dari browser/origin yang tidak sah dapat ditolak proteksi Laravel; request dengan Accept JSON dapat menampilkan respons JSON ketika konteks request memang memenuhi alur token.

## Pertemuan 10 — Reproduksi dan rilis demo

### Prasyarat

- Windows, PHP 8.4.28 atau versi kompatibel Laravel 13
- Laravel 13.48.0
- Composer
- Git
- SQLite/PDO SQLite

Versi frontend lokal:

- jQuery 3.7.1
- Underscore 1.13.7
- Backbone.js 1.6.0
- Vue 3.5.13

Vendor frontend disimpan di `public/vendor/` dan diambil dari distribusi paket/resmi registry. Pertahankan pemberitahuan lisensi yang disertakan distribusi.

### Instalasi dari clone baru

```powershell
composer install
Copy-Item .env.example .env
New-Item database/database.sqlite -ItemType File -Force
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
php artisan test
php artisan serve
```

Pastikan `.env` disiapkan dengan `DB_CONNECTION=sqlite` dan `DB_DATABASE` menunjuk database SQLite yang digunakan. Jangan commit `.env`, credential, atau `database/database.sqlite` latihan jika kebijakan repository tidak mengizinkannya.

### Akun demo lokal

- `alya@example.test` / `Latihan-123!`
- `bima@example.test` / `Latihan-123!`

Akun demo hanya untuk lingkungan latihan lokal.

### Halaman dan arsitektur

- `/tickets`: CRUD MVC Laravel.
- `/mvp`: pemisahan Model/Collection, Passive View, Presenter, dan Repository dengan Backbone.
- `/mvvm`: binding reaktif Vue 3; pencarian/filter berlaku pada halaman API pertama yang dimuat.
- `/api/tickets`: kontrak JSON berbasis session cookie/origin yang sama dan dilindungi autentikasi/CSRF.

Pengujian P10:

```powershell
php artisan test --filter=TicketFeatureTest
php artisan test
```
