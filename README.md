# Laporan Praktikum 12: Integrasi API dan Web Dinamis

Project: Lab10Web (lanjutan Praktikum 10 dan 11)

---

## Bagian A. Latihan dan Tugas Pengembangan

### Latihan 1. Endpoint GET dari tabel project Praktikum 10
**Implementasi:** `api/artikel.php` (case `GET`) memanggil `Database::getAllArticles()`.
```php
case 'GET':
    jsonResponse(200, ['success' => true, 'data' => $db->getAllArticles()]);
```
Method publik di `class/Database.php`:
```php
public function getAllArticles(): array
{
    $result = $this->conn->query("SELECT id, judul, isi FROM artikel ORDER BY id DESC");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $row['id'] = (int) $row['id'];
        $data[] = $row;
    }
    return $data;
}
```
Properti `$conn` bersifat `protected`, jadi endpoint tidak mengaksesnya langsung (enkapsulasi dijaga).
**Bukti:** buka `http://localhost/Lab10Web/api/artikel.php`, hasilnya JSON murni dengan status 200. 
<img width="1920" height="1080" alt="Screenshot (267)" src="https://github.com/user-attachments/assets/e295c9b6-b55f-47d2-bc1d-ca72f290947b" />


### Latihan 2. Frontend Fetch dengan loading, empty state, dan error state
**Implementasi:** `assets/js/artikel-api.js`, fungsi `loadArtikel()`.
| State | Kode | Tampilan |
|-------|------|----------|
| Loading | `container.textContent = 'Memuat data...'` | Teks saat menunggu respons |
| Empty | `if (result.data.length === 0) container.textContent = 'Belum ada artikel.'` | Saat tabel kosong |
| Error | `catch` mengisi `'Gagal memuat data: ' + error.message` | Saat jaringan/server gagal |

Fungsi pembantu `apiRequest()` memeriksa `response.ok`, memastikan respons JSON, dan memeriksa `result.success` sebelum data diproses. Data dirender dengan `textContent` sehingga HTML di dalam data tidak dieksekusi.
**Bukti:** halaman `/artikel/api-demo`; uji empty state (kosongkan tabel) dan error state (DevTools, Network, Offline). 
<img width="1920" height="1080" alt="Screenshot (268)" src="https://github.com/user-attachments/assets/57ecda47-9344-4b34-be34-0bbedabe8337" />

### Latihan 3. POST untuk membuat data tanpa reload
**Implementasi:** form `#form-artikel` di `module/artikel/api-demo.php`, handler `submit` di JavaScript:
```javascript
event.preventDefault();
const result = await apiRequest(API_URL, jsonOptions('POST', payload));
pesan.textContent = result.message;
resetForm();
await loadArtikel();   // daftar diperbarui tanpa reload halaman
```
`jsonOptions()` menyetel `Content-Type: application/json`, header `X-CSRF-Token`, dan `JSON.stringify(payload)` sebagai body. Sisi server membaca body lewat `file_get_contents('php://input')`, memvalidasi judul dan isi (400 jika kosong), lalu menyimpan dengan prepared statement dan mengembalikan 201.
**Bukti:** tab Network menunjukkan request POST berstatus 201, dan data muncul di phpMyAdmin. 
<img width="1920" height="1080" alt="Screenshot (269)" src="https://github.com/user-attachments/assets/d4f200ff-76e9-45f2-95b0-7bfc58bb3349" />


### Latihan 4. POST hanya untuk pengguna yang sudah login
**Implementasi:** helper `requireLogin()` di `api/artikel.php`:
```php
function requireLogin(): void
{
    if (!Auth::check()) {
        jsonResponse(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
}
```
Endpoint mengembalikan **JSON dengan status 401**, bukan redirect HTML (`Auth::requireLogin()` versi halaman sengaja tidak dipakai di API). Selain itu form hanya ditampilkan di halaman demo bila `Auth::check()` benar, tetapi pemeriksaan sebenarnya tetap di server. Aksi tulis juga memerlukan token CSRF (403 bila salah).
**Bukti:** saat logout, jalankan di Console:
```javascript
fetch('/Lab10Web/api/artikel.php', {method:'POST', headers:{'Content-Type':'application/json'},
  body: JSON.stringify({judul:'a', isi:'b'})}).then(r => { console.log(r.status); return r.json(); }).then(console.log);
```
Hasil: `401` dan `{success:false, message:"Silakan login terlebih dahulu"}`. 
<img width="1920" height="1080" alt="Screenshot (270)" src="https://github.com/user-attachments/assets/3c044482-d5f6-4159-9e2a-634b8506b26c" />


### Latihan 5. Pengayaan PUT/PATCH dan DELETE dengan prepared statement
**Implementasi:** case `PUT`, `PATCH`, `DELETE` di `api/artikel.php`, memakai `Database::updateArticle()` dan `Database::deleteArticle()`:
```php
$stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
$stmt->bind_param('ssi', $judul, $isi, $id);

$stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
$stmt->bind_param('i', $id);
```
- ID dari query string (`?id=5`) divalidasi dengan `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`; tidak valid menghasilkan 400.
- Keberadaan artikel diperiksa dulu lewat `getArticleById()`; tidak ada menghasilkan 404.
- PUT mewajibkan semua field; PATCH memakai nilai lama untuk field yang tidak dikirim.
- Wajib login dan token CSRF.
- Di frontend, tombol **Edit** mengisi form (mode update, memakai PUT) dan tombol **Hapus** memakai DELETE setelah konfirmasi.

**Bukti:** screenshot edit dan hapus di halaman demo beserta Network tab. 
<img width="1920" height="1080" alt="Screenshot (273)" src="https://github.com/user-attachments/assets/2a71a0dc-a0ee-4dea-80c4-78e4da95b6db" />
<img width="1920" height="1080" alt="Screenshot (274)" src="https://github.com/user-attachments/assets/ae472b35-7e2b-4fea-ac3f-0e4a5a0eba8b" />
<img width="1920" height="1080" alt="Screenshot (275)" src="https://github.com/user-attachments/assets/0d4c8cc5-1232-4cd3-9852-a421fa16db3c" />
<img width="1920" height="1080" alt="Screenshot (276)" src="https://github.com/user-attachments/assets/003ae106-a0d7-47c5-9cc2-e87e5b8d1a8c" />

### Latihan 7. CRUD dan autentikasi Praktikum 10 dan 11 tetap berjalan
Struktur class, module, template, routing, dan autentikasi dipertahankan. API ditambahkan sebagai berkas terpisah (`api/artikel.php`), dan halaman demo didaftarkan di whitelist route (`artikel/api-demo`).
Checklist regresi:
- [ ] `/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=N`, hapus berfungsi
   <img width="1920" height="1080" alt="Screenshot (277)" src="https://github.com/user-attachments/assets/cbd460d2-e921-4f97-a2ef-6f83a9fc71e7" />
- [ ] Registrasi, login, logout, dashboard, profil berfungsi
      <img width="1920" height="1080" alt="Screenshot (278)" src="https://github.com/user-attachments/assets/1b1787bf-21de-448e-a316-a2aecde5aae2" />
      <img width="1920" height="1080" alt="Screenshot (279)" src="https://github.com/user-attachments/assets/19dd29aa-cdff-4b06-abc4-e1514f842cb6" />
- [ ] Dashboard tanpa login dialihkan ke login
      <img width="1920" height="1080" alt="Screenshot (280)" src="https://github.com/user-attachments/assets/c792a59b-8168-451e-8fb0-f019f9f13536" />
      <img width="1920" height="1080" alt="Screenshot (281)" src="https://github.com/user-attachments/assets/055be3e9-ecc3-4b28-a877-2b6523ee3b22" />

- [ ] `/admin/kelola` memberi 403 untuk role user
  <img width="1920" height="1080" alt="Screenshot (283)" src="https://github.com/user-attachments/assets/3baaa32e-78d4-433d-9ef1-611271a08cf7" />

- [ ] Route tak terdaftar menampilkan 404
      <img width="1920" height="1080" alt="Screenshot (284)" src="https://github.com/user-attachments/assets/ef26d21b-35ff-4b28-a611-a9345df4c1b3" />

- [ ] Hak akses
      <img width="1920" height="1080" alt="Screenshot (266)" src="https://github.com/user-attachments/assets/9dd2bf6f-6be7-49f4-a7f5-1304df43e384" />


---

## Bagian B. Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**
API (Application Programming Interface) adalah antarmuka yang memungkinkan satu perangkat lunak berkomunikasi dengan perangkat lunak lain; bentuknya bisa apa saja (library, fungsi sistem operasi, SOAP, GraphQL, dan sebagainya). REST API adalah salah satu gaya perancangan API yang berbasis *resource* dan protokol HTTP: resource diidentifikasi lewat URL (`/api/artikel`), operasi dinyatakan dengan HTTP method (GET, POST, PUT, DELETE), bersifat *stateless*, dan umumnya bertukar data dalam JSON. Jadi semua REST API adalah API, tetapi tidak semua API adalah REST API.

**2. Apa fungsi endpoint?**
Endpoint adalah alamat (URL) tempat sebuah resource dapat diakses dan menerima request. Kombinasi method dan URL menentukan operasi yang dijalankan, misalnya `GET /api/artikel.php` untuk membaca daftar artikel dan `POST /api/artikel.php` untuk membuat artikel. Endpoint menjadi "pintu masuk" yang jelas antara client dan logika server.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**
| Method | Fungsi | Body | Idempoten | Contoh |
|--------|--------|------|-----------|--------|
| GET | Membaca data, tidak mengubah state | Tidak ada | Ya | Ambil daftar artikel |
| POST | Membuat resource baru | JSON | Tidak | Tambah artikel |
| PUT | Mengganti seluruh resource | JSON lengkap | Ya | Ubah judul dan isi |
| PATCH | Mengubah sebagian resource | JSON sebagian | Umumnya tidak dijamin | Ubah judul saja |
| DELETE | Menghapus resource | Tidak ada | Ya | Hapus artikel id 5 |

**4. Mengapa API sering menggunakan JSON?**
JSON ringan dan ringkas dibanding XML, mudah dibaca manusia, tidak bergantung bahasa pemrograman, mendukung struktur objek dan array bersarang, serta didukung langsung oleh JavaScript (`JSON.parse`, `JSON.stringify`) dan PHP (`json_encode`, `json_decode`). Karena itu JSON menjadi format standar pertukaran data antara browser dan server.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**
- **Form-urlencoded** (`application/x-www-form-urlencoded`) berbentuk pasangan datar `judul=Belajar&isi=Isi`, tipe datanya semua string, dan di PHP terbaca otomatis lewat `$_POST`.
- **JSON** (`application/json`) mendukung objek bersarang, array, angka, boolean, dan `null`. PHP tidak mengisi `$_POST` untuk JSON, sehingga body dibaca dengan `file_get_contents('php://input')` lalu `json_decode()`.
Pada praktikum ini JSON dipilih karena lebih cocok dengan struktur data API dan Fetch.

**6. Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch?**
Promise `fetch()` hanya ditolak (reject) ketika terjadi kegagalan jaringan. Respons dengan status 4xx atau 5xx tetap dianggap berhasil diterima, sehingga tidak masuk ke `catch`. Jika `response.ok` (status 200-299) tidak diperiksa, pesan error dari server bisa terproses seolah data valid, misalnya `result.data` bernilai `undefined` dan memicu error lanjutan. Dengan memeriksanya, kita bisa melempar error dan menampilkan pesan yang tepat kepada pengguna.

**7. Apa fungsi `JSON.stringify()` dan `response.json()`?**
- `JSON.stringify(objek)` mengubah objek JavaScript menjadi string JSON agar dapat dikirim sebagai body request, misalnya `JSON.stringify({judul, isi})`.
- `response.json()` membaca body respons dan mem-parsing string JSON menjadi objek JavaScript. Fungsi ini asinkron (mengembalikan Promise), jadi dipanggil dengan `await`.

**8. Mengapa POST harus divalidasi di server?**
Validasi di JavaScript atau atribut HTML (`required`) hanya membantu kenyamanan pengguna dan dapat dilewati dengan mudah (Postman, curl, DevTools, atau mematikan JavaScript). Server adalah satu-satunya tempat yang dapat dipercaya. Validasi server melindungi integritas data (judul/isi tidak kosong), keamanan (mencegah input berbahaya), dan stabilitas aplikasi.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**
Browser otomatis menyertakan cookie session pada setiap request ke domain yang sama, termasuk request yang dipicu dari situs lain. Penyerang dapat membuat halaman yang diam-diam mengirim POST/DELETE ke API kita; karena cookie ikut terkirim, server mengira itu permintaan sah dari pengguna yang sedang login. Perlindungannya: token CSRF acak yang disimpan di session dan harus dikirim lewat header khusus (`X-CSRF-Token`). Situs penyerang tidak bisa membaca token tersebut, sehingga request palsunya ditolak (403). Pada project ini token dibuat di `Auth::csrfToken()` dan diverifikasi dengan `hash_equals()`.

**10. Apa perbedaan status 401, 403, 404, dan 500?**
| Status | Arti | Contoh pada project |
|--------|------|---------------------|
| 401 Unauthorized | Belum terautentikasi | POST tanpa login |
| 403 Forbidden | Sudah dikenali tetapi tidak berhak, atau permintaan ditolak | Token CSRF salah, role user membuka halaman admin |
| 404 Not Found | Resource tidak ditemukan | `PUT ?id=9999` untuk artikel yang tidak ada |
| 500 Internal Server Error | Kesalahan di sisi server | Database mati; pesan ke client dibuat umum |

---

## Bagian C. Kendala dan Debugging (contoh, sesuaikan dengan pengalaman Anda)
| Kendala | Penyebab | Langkah debugging dan solusi |
|---------|----------|------------------------------|
| Fetch menghasilkan 404 | Prefix `/Lab10Web` tidak sesuai nama folder | Cek URL di tab Network, sesuaikan `BASE_URL` |
| Respons berupa HTML, bukan JSON | `.htaccess` atau path salah, atau ada output sebelum JSON | Buka endpoint langsung di browser, periksa spasi sebelum `<?php` |
| `$conn` tidak bisa diakses | Properti `protected` | Buat method publik di `Database.php` |
| POST 403 | Token CSRF tidak cocok | Muat ulang halaman demo, periksa header `X-CSRF-Token` di Network |
| Data tidak tersimpan | Nama tabel/kolom tidak sesuai | Periksa `error_log` PHP dan struktur tabel di phpMyAdmin |

## Bagian D. Kesimpulan
Praktikum ini menambahkan lapisan REST API berformat JSON ke aplikasi modular, memakai Fetch untuk memperbarui tampilan tanpa reload, dan menerapkan validasi server, autentikasi, serta perlindungan CSRF pada operasi tulis. Fitur Praktikum 10 dan 11 tetap berjalan.
