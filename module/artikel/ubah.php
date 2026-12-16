<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$errors = [];

try {
    $db = new Database();
    $artikel = ($id && $id > 0) ? $db->getArticleById($id) : null;
} catch (Throwable $e) {
    error_log($e->getMessage());
    $artikel = null;
    $errors[] = "Terjadi kesalahan pada server.";
}

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    echo '<a href="' . BASE_URL . '/artikel/index">Kembali</a>';
    return;
}

$judul = $artikel["judul"];
$isi   = $artikel["isi"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) $errors[] = "Token CSRF tidak valid.";
    if ($judul === "") $errors[] = "Judul wajib diisi.";
    if ($isi === "")   $errors[] = "Isi wajib diisi.";

    if (!$errors) {
        try {
            if ($db->updateArticle($id, $judul, $isi)) {
                $_SESSION["flash"] = "Artikel berhasil diperbarui.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $errors[] = "Artikel gagal diperbarui.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Update");
$form->addHidden("csrf_token", Auth::csrfToken());
$form->addField("judul", "Judul", "text", [], $judul, true);
$form->addField("isi", "Isi", "textarea", [], $isi, true);
?>
<h2>Ubah Artikel</h2>
<?php foreach ($errors as $err): ?>
<div class="alert err"><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></div>
<?php endforeach; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/artikel/index">Batal</a></p>
