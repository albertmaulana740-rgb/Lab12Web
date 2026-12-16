<?php
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

try {
    $db = new Database();
    $artikel = $db->getAllArticles();
    $error = "";
} catch (Throwable $e) {
    error_log($e->getMessage());
    $artikel = [];
    $error = "Data tidak dapat dimuat saat ini.";
}
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Daftar Artikel</h2>
<?php if ($flash): ?><div class="alert ok"><?= $e($flash) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert err"><?= $e($error) ?></div><?php endif; ?>

<?php if (Auth::check()): ?>
<p><a href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a></p>
<?php endif; ?>

<?php if (!$artikel && !$error): ?>
<p>Belum ada artikel.</p>
<?php endif; ?>

<?php foreach ($artikel as $a): ?>
<article>
    <h3><?= $e($a["judul"]) ?></h3>
    <p><?= nl2br($e($a["isi"])) ?></p>
    <?php if (Auth::check()): ?>
    <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
    <form class="inline" method="post" action="<?= BASE_URL ?>/artikel/hapus"
          onsubmit="return confirm('Yakin hapus artikel ini?');">
        <input type="hidden" name="csrf_token" value="<?= $e(Auth::csrfToken()) ?>">
        <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
        <button type="submit" class="danger">Hapus</button>
    </form>
    <?php endif; ?>
</article>
<?php endforeach; ?>
