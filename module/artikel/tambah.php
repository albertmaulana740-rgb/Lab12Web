<?php
$errors = [];
$judul = "";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
        $errors[] = "Token CSRF tidak valid. Muat ulang halaman.";
    }
    if ($judul === "") $errors[] = "Judul wajib diisi.";
    if ($isi === "")   $errors[] = "Isi wajib diisi.";

    if (!$errors) {
        try {
            $db = new Database();
            if ($db->insertArticle($judul, $isi) !== false) {
                $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $errors[] = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan");
$form->addHidden("csrf_token", Auth::csrfToken());
$form->addField("judul", "Judul", "text", [], $judul, true);
$form->addField("isi", "Isi", "textarea", [], $isi, true);
?>
<h2>Tambah Artikel</h2>
<?php foreach ($errors as $err): ?>
<div class="alert err"><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></div>
<?php endforeach; ?>
<?php $form->displayForm(); ?>
