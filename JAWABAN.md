# Jawaban Pertanyaan Pemahaman

## Praktikum 10
1. **Class vs object:** class adalah cetak biru; object adalah instance-nya. `Mobil` = class, `$mobilA = new Mobil()` = object.
2. **Constructor:** method `__construct()` yang otomatis dijalankan saat object dibuat dengan `new`, untuk menginisialisasi property.
3. **Visibility:** `public` bisa diakses dari mana saja; `private` hanya dari class itu; `protected` dari class itu dan turunannya.
4. **`$this`:** referensi ke object saat ini di dalam method.
5. File class hanya berisi deklarasi; class baru bekerja saat di-`require` dan dibuat object-nya, sehingga bisa dipakai ulang di banyak halaman.
6. Buat object `new Form(action, submit)` → `addField()` per field → `displayForm()` untuk menampilkan HTML.
7. Class Database bertanggung jawab atas koneksi dan operasi data (query, insert, update, delete).
8. Agar konfigurasi mudah diganti tanpa mengubah logika class, dan kredensial tidak tersebar.
9. **Module** berisi fitur/halaman (logika dan konten); **template** berisi layout bersama (header, sidebar, footer).
10. `index.php` adalah gerbang tunggal: menerima semua request, memilih route, memuat template dan module.
11. Aturan `RewriteRule` mengarahkan URL yang bukan file/folder nyata ke `index.php/<path>`; path dibaca lewat `PATH_INFO`.
12. Whitelist mencegah pemanggilan file tak terencana (path traversal/LFI); hanya route terdaftar yang diproses.
13. SQL injection: input disisipkan ke SQL sehingga bisa mengubah query. Prepared statement memisahkan SQL dan data sehingga input tidak pernah dieksekusi sebagai SQL.
14. Browser → Apache + `.htaccess` → `index.php` → route dipilih → `header.php` → module (memakai Form/Database) → `footer.php` → HTML ke browser.

## Praktikum 11
1. Autentikasi memastikan **siapa** pengguna; otorisasi menentukan **apa yang boleh** ia lakukan.
2. Jika database bocor, password asli langsung terbaca. Hash bersifat satu arah.
3. `password_hash()` membuat hash (dengan salt); `password_verify()` mencocokkan password input dengan hash.
4. `session_start()` memulai/melanjutkan session dan mengirim cookie (header), sehingga harus sebelum output.
5. Mencegah *session fixation*: ID lama tidak dapat dipakai penyerang setelah hak akses naik.
6. Data non-sensitif yang diperlukan: id, nama, email, role. Jangan simpan password/hash.
7. Pemeriksaan di browser/menu bisa dilewati; server yang menentukan akses sebenarnya.
8. Menyembunyikan menu hanya kosmetik; membatasi route menolak akses meski URL diketik langsung.
9. Jika bebas memilih, siapa pun bisa mendaftar sebagai admin (privilege escalation). Role diatur server/admin.
10. Form login → `findUserByEmail` → `password_verify` → `session_regenerate_id` → `$_SESSION['user']` diisi → redirect → router memeriksa `protectedRoutes` → dashboard tampil.

## Praktikum 12
1. API = antarmuka komunikasi antar perangkat lunak (umum); REST API = gaya perancangan API berbasis resource dan HTTP method.
2. Endpoint = alamat resource yang menerima request, mis. `GET /api/artikel.php`.
3. GET baca, POST buat, PUT ganti seluruh resource, PATCH ubah sebagian, DELETE hapus.
4. JSON ringan, mudah dibaca, independen bahasa, didukung native oleh JavaScript dan PHP.
5. JSON mendukung struktur bersarang dan tipe data, dibaca lewat `php://input`; form-urlencoded berupa `key=value` datar, dibaca lewat `$_POST`.
6. `fetch` tidak melempar error untuk status 4xx/5xx; tanpa cek `response.ok`, error server dianggap sukses.
7. `JSON.stringify()` mengubah objek JS menjadi string JSON untuk dikirim; `response.json()` mem-parsing body respons menjadi objek JS.
8. Validasi JavaScript dapat dilewati (Postman, curl, DevTools); server harus memvalidasi.
9. Browser otomatis mengirim cookie session, sehingga situs lain dapat memicu request atas nama user. Token CSRF membuktikan request berasal dari halaman kita.
10. **401** belum login; **403** sudah login tapi tidak berhak (atau CSRF salah); **404** resource tidak ada; **500** kesalahan server.
