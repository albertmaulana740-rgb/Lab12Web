# Cara Pengerjaan Praktikum 10, 11, 12 (Step by Step)

Satu project (`Lab10Web`) dikerjakan berurutan. Disarankan commit per praktikum:
`git init` → commit "praktikum 10" → branch `praktikum-11` → branch `praktikum-12`.

## A. Persiapan
1. Install XAMPP/Laragon, nyalakan **Apache** dan **MySQL**.
2. Ekstrak ZIP ke `C:\xampp\htdocs\Lab10Web` (nama folder harus `Lab10Web`).
3. Pastikan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP: `httpd.conf`, restart Apache).
4. phpMyAdmin → tab **Import** → pilih `database.sql`.
5. Cek `config.php` (user `root`, password kosong untuk XAMPP default).
6. Buka `http://localhost/Lab10Web/` — daftar artikel harus tampil.

## B. Praktikum 10 — PHP OOP & Framework Modular
| Langkah | Berkas | Penjelasan |
|---------|--------|-----------|
| 1 | `mobil.php` (latihan, opsional) | Class Mobil/Mahasiswa sesuai modul, buat di folder terpisah untuk screenshot |
| 2 | `class/Form.php` | Class Form dinamis: text, textarea, select, radio, checkbox, password, date, email |
| 3 | `config.php`, `class/Database.php` | Koneksi MySQLi + prepared statement |
| 4 | `template/*` | header, sidebar, footer |
| 5 | `module/artikel/*` | index (read), tambah (create), ubah (update), hapus (delete) |
| 6 | `index.php` | Front controller + whitelist route + halaman 404 |
| 7 | `.htaccess` | URL rewrite supaya `index.php` tidak ditulis di URL |

Uji: `/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=1`, `/admin/rahasia` (harus 404).
Screenshot: class Mobil, Form, koneksi DB, struktur direktori, template, routing, CRUD.

## C. Praktikum 11 — Autentikasi & Session
| Langkah | Berkas | Penjelasan |
|---------|--------|-----------|
| 1 | `database.sql` | Kolom `password_hash` & `role` pada `users` (jika DB lama: jalankan `ALTER TABLE` dari modul) |
| 2 | `Database.php` | Tambah `findUserByEmail()` dan `registerUser()` |
| 3 | `class/Auth.php` | `check`, `user`, `requireLogin`, `requireRole` (+ CSRF) |
| 4 | `index.php` | `session_start()` paling awal, `protectedRoutes`, route auth |
| 5 | `module/auth/*` | register, login, logout |
| 6 | `module/dashboard/*` | dashboard + profil |
| 7 | `template/sidebar.php` | Menu berbeda saat login/belum login |
| 8 | `module/admin/kelola.php` | Hanya role `admin` |

Uji (12 skenario modul): lihat tabel di bawah. Cek `password_hash` di phpMyAdmin (diawali `$2y$`).
Jadikan admin: `UPDATE users SET role='admin' WHERE email='emailanda@...';` lalu logout-login ulang.

## D. Praktikum 12 — REST API, JSON, Fetch
| Langkah | Berkas | Penjelasan |
|---------|--------|-----------|
| 1 | `Database.php` | Method publik `getAllArticles`, `getArticleById`, `insertArticle`, `updateArticle`, `deleteArticle` (enkapsulasi `$conn`) |
| 2 | `api/artikel.php` | GET, POST, PUT/PATCH, DELETE; JSON + status HTTP; login + CSRF untuk aksi tulis |
| 3 | `assets/js/artikel-api.js` | Fetch: loading, empty, error state; POST/PUT/DELETE tanpa reload |
| 4 | `module/artikel/api-demo.php` | Halaman pemanggil API (route `artikel/api-demo` sudah di whitelist) |
| 5 | README.md | Endpoint, format request/response, autentikasi |

## E. Pengujian
**Praktikum 11**
| No | Skenario | Hasil |
|----|----------|-------|
| 1 | `/auth/register` | Form tampil |
| 2 | Data kosong / email tidak valid | Ditolak server |
| 3 | Password < 8 karakter | Ditolak |
| 4 | Email sama | "Email sudah terdaftar" |
| 5 | Registrasi valid | Tersimpan, password berupa hash |
| 6 | Login password salah | Pesan umum |
| 7 | Login benar | Masuk dashboard |
| 8 | Dashboard tanpa login | Redirect ke login |
| 9 | Refresh dashboard | Tetap login |
| 10 | Logout lalu buka dashboard | Ditolak |
| 11 | Route tak terdaftar | 404 |
| 12 | User biasa buka `/admin/kelola` | 403 |

**Praktikum 12**
| No | Skenario | Cara uji | Hasil |
|----|----------|----------|-------|
| 1 | GET | Buka `/api/artikel.php` | 200 + JSON |
| 2 | Tabel kosong | `DELETE FROM artikel` sementara | `"data":[]` + "Belum ada artikel." |
| 3 | POST kosong | Login, kirim judul kosong (Postman/Console) | 400 |
| 4 | POST tanpa login | Console (kode di bawah), kondisi logout | 401 JSON |
| 5 | POST valid | Isi form di halaman demo | 201, data di phpMyAdmin |
| 6 | Method tak didukung | `OPTIONS` via Postman | 405 |
| 7 | DB mati | Stop MySQL, buka endpoint | 500 pesan umum |
| 8 | Jaringan gagal | DevTools → Network → Offline | Pesan error di halaman |
| 9 | Karakter HTML | Judul `<b>x</b><script>alert(1)</script>` | Tampil sebagai teks |
| 10 | CSRF | POST tanpa header `X-CSRF-Token` | 403 |

Console (uji 401, saat logout):
```javascript
fetch('/Lab10Web/api/artikel.php', {method:'POST', headers:{'Content-Type':'application/json'},
  body: JSON.stringify({judul:'a', isi:'b'})}).then(r => { console.log(r.status); return r.json(); }).then(console.log);
```

## F. Screenshot untuk Laporan (simpan di `screenshots/`)
1. Struktur direktori di VS Code
2. Class Mobil, Form, koneksi Database (Praktikum 10)
3. Daftar artikel, tambah, ubah, hapus, 404
4. Registrasi, hash password di phpMyAdmin, login, dashboard, logout, akses tanpa login, 403 role
5. JSON endpoint di browser, tab Network (GET dan POST: payload + response)
6. POST berhasil + data di database, POST tanpa login (401), POST kosong (400)

## G. Pengumpulan
1. Buat repository **Lab10Web** di GitHub, lalu:
   ```
   git init
   git add .
   git commit -m "Praktikum 10-12"
   git branch -M main
   git remote add origin https://github.com/<username>/Lab10Web.git
   git push -u origin main
   ```
2. Tulis kendala + solusi di README (sudah ada 3 contoh, ganti dengan pengalaman Anda).
3. Kirim URL repository lewat e-learning.

## H. Troubleshooting
| Gejala | Solusi |
|--------|--------|
| 404 semua route | Aktifkan `mod_rewrite`, `AllowOverride All`, cek `RewriteBase /Lab10Web/` |
| Headers already sent | Pastikan `ob_start()` ada di `index.php`, tidak ada spasi sebelum `<?php` |
| Class not found | Cek `require_once` dan `__DIR__` |
| Koneksi database gagal | Cek `config.php`, MySQL menyala, database sudah di-import |
| API mengembalikan HTML | Cek URL `/Lab10Web/api/artikel.php` dan `BASE_URL` |
| 403 CSRF di API | Muat ulang halaman demo (token dibuat per session) |
| 403 semua akun di admin | Cek kolom `role` di DB, logout-login ulang |
| Folder bukan `Lab10Web` | Ubah `BASE_URL` di `config.php` dan `RewriteBase` di `.htaccess` |
