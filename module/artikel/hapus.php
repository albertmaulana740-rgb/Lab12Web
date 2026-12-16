<?php
// Hanya menerima POST + token CSRF.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<h2>405 - Method tidak diizinkan</h2>";
    return;
}
if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    echo "<h2>403 - Token CSRF tidak valid</h2>";
    return;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
try {
    if ($id && $id > 0) {
        $db = new Database();
        $_SESSION["flash"] = $db->deleteArticle($id)
            ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
    } else {
        $_SESSION["flash"] = "ID tidak valid.";
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $_SESSION["flash"] = "Terjadi kesalahan pada server.";
}
header("Location: " . BASE_URL . "/artikel/index");
exit;
