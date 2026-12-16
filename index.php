<?php
// Menampilkan pesan error PHP untuk membantu pemeriksaan
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// Memulai output buffering dan session
ob_start();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Memanggil file konfigurasi dan class
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Membaca alamat halaman dari URL
$path = $_GET["url"] ?? ($_SERVER["PATH_INFO"] ?? "artikel/index");

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

// Daftar halaman yang tersedia
$routes = [
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",

    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",

    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php"
];

// Halaman yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus"
];

// Pemeriksaan login
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Pemeriksaan hak akses admin
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

// Periksa apakah file halaman benar-benar tersedia
if (!isset($routes[$routeKey])) {
    http_response_code(404);
    echo "<h2>404 - Halaman tidak ditemukan</h2>";
} elseif (!file_exists($routes[$routeKey])) {
    http_response_code(500);
    echo "<h2>File halaman tidak ditemukan:</h2>";
    echo htmlspecialchars($routes[$routeKey]);
} else {
    // Tampilkan template dan halaman
    include __DIR__ . "/template/header.php";

    require $routes[$routeKey];

    include __DIR__ . "/template/footer.php";
}

// Mengirim output
ob_end_flush();
