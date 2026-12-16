# Lab10Web — Praktikum 10, 11, dan 12 (Pemrograman Web)

Aplikasi PHP OOP modular yang dikembangkan bertahap:

| Praktikum | Materi | Hasil di project |
|-----------|--------|------------------|
| 10 | PHP OOP, class library, routing | `Form`, `Database`, front controller, module CRUD artikel, template |
| 11 | Autentikasi & session | Registrasi, login, logout, dashboard, role admin |
| 12 | REST API, JSON, Fetch | `api/artikel.php`, `assets/js/artikel-api.js`, halaman demo API |

## Kebutuhan
- PHP 8.0+ (ekstensi `mysqli`, `mysqlnd`), Apache dengan `mod_rewrite` dan `AllowOverride All`
- MySQL / MariaDB
- XAMPP atau Laragon, browser, VS Code

## Instalasi
1. Salin folder `Lab10Web` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu import `database.sql` (membuat database `latihan_oop`, tabel `users` dan `artikel`).
4. Sesuaikan `config.php` (host, username, password, db_name, `BASE_URL`).
5. Sesuaikan `RewriteBase` di `.htaccess` jika nama folder bukan `Lab10Web`.
6. Buka `http://localhost/Lab10Web/`.

## Konfigurasi Database
`config.php`:
```php
$config = ["host" => "localhost", "username" => "root", "password" => "", "db_name" => "latihan_oop"];
```

### Skema
`users`: `id` (PK), `nama`, `email` (UNIQUE), `password_hash` (VARCHAR 255), `role` (default `user`)
`artikel`: `id` (PK), `judul`, `isi`, `created_at`

## Struktur Folder
```
Lab10Web/
├── .htaccess            URL rewrite -> index.php
├── config.php           Konfigurasi database + BASE_URL
├── database.sql         Skema & data awal
├── index.php            Front controller + routing whitelist
├── api/artikel.php      REST API artikel (JSON)            [P12]
├── assets/css/style.css
├── assets/js/artikel-api.js   Fetch GET/POST/PUT/DELETE    [P12]
├── class/Database.php   Koneksi & query (prepared statement)
├── class/Form.php       Pembuat form dinamis
├── class/Auth.php       Cek login, role, CSRF              [P11]
├── module/artikel/      index, tambah, ubah, hapus, api-demo
├── module/auth/         register, login, logout            [P11]
├── module/dashboard/    index, profil                      [P11]
├── module/admin/        kelola (khusus admin)              [P11]
├── template/            header, sidebar, footer
└── screenshots/         Taruh screenshot laporan di sini
```

## Daftar Route
| Route | Akses | Keterangan |
|-------|-------|------------|
| `/artikel/index` | Publik | Daftar artikel |
| `/artikel/tambah` | Login | Tambah artikel |
| `/artikel/ubah?id=N` | Login | Ubah artikel |
| `/artikel/hapus` | Login, POST + CSRF | Hapus artikel |
| `/artikel/api-demo` | Publik (form butuh login) | Halaman pemanggil API |
| `/auth/register` | Publik | Registrasi |
| `/auth/login` | Publik | Login |
| `/auth/logout` | Login | Logout |
| `/dashboard/index` | Login | Dashboard |
| `/dashboard/profil` | Login | Profil dari session |
| `/admin/kelola` | Role admin | Daftar user (403 jika bukan admin) |
| route lain | - | 404 |

## REST API
Base URL: `http://localhost/Lab10Web/api/artikel.php`

| Method | URL | Auth | Deskripsi | Status |
|--------|-----|------|-----------|--------|
| GET | `/api/artikel.php` | Tidak | Daftar artikel | 200, 500 |
| POST | `/api/artikel.php` | Login + CSRF | Tambah artikel | 201, 400, 401, 403, 500 |
| PUT/PATCH | `/api/artikel.php?id=N` | Login + CSRF | Ubah artikel | 200, 400, 401, 403, 404, 500 |
| DELETE | `/api/artikel.php?id=N` | Login + CSRF | Hapus artikel | 200, 400, 401, 403, 404, 500 |
| lainnya | - | - | - | 405 |

**Request (POST/PUT/PATCH)**
Header: `Content-Type: application/json`, `X-CSRF-Token: <token session>`
```json
{"judul": "Belajar API", "isi": "Isi artikel"}
```
**Response GET (200)**
```json
{"success": true, "data": [{"id": 1, "judul": "Belajar API", "isi": "..."}]}
```
**Response POST (201)**
```json
{"success": true, "message": "Artikel berhasil ditambahkan", "id": 5}
```
**Response gagal**
```json
{"success": false, "message": "Silakan login terlebih dahulu"}
```

## Autentikasi & Keamanan
- Password disimpan dengan `password_hash()`, diverifikasi dengan `password_verify()`.
- `session_regenerate_id(true)` setelah login; logout menghapus session dan cookie.
- Route terlindungi diperiksa di server (`protectedRoutes`), bukan hanya menyembunyikan menu.
- Role admin hanya bisa diatur lewat database, tidak ada pilihan role di registrasi.
- Semua query memakai prepared statement; output di-escape (`htmlspecialchars` / `textContent`).
- Aksi tulis (form HTML dan API) dilindungi token CSRF.
- Detail error tidak dikirim ke client (hanya ke `error_log`).

## Akun Uji
Tidak ada password yang disimpan di repository. Registrasi akun lewat `/auth/register`, lalu jadikan admin:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

## Pengujian
Lihat `CARA_PENGERJAAN.md` (bagian Pengujian) dan folder `screenshots/`.

## Kendala dan Solusi
1. **Headers already sent saat login/redirect** — template `header.php` sudah mengeluarkan HTML sebelum module dijalankan. Solusi: `ob_start()` di awal `index.php`.
2. **Endpoint API mengembalikan HTML** — salah path atau `.htaccess` mengalihkan. Solusi: cek `BASE_URL`, `RewriteBase`; file/folder nyata (`-f`/`-d`) tidak di-rewrite.
3. **`$conn` bersifat protected** — endpoint tidak mengaksesnya langsung; dibuat method publik di `Database.php` (enkapsulasi tetap terjaga).
