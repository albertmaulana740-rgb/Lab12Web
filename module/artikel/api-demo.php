<?php
$isLogin = Auth::check();
$csrf = Auth::csrfToken();
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Daftar Artikel dari API</h2>

<div id="app-artikel"
     data-api="<?= $h(BASE_URL) ?>/api/artikel.php"
     data-csrf="<?= $h($csrf) ?>"
     data-login="<?= $isLogin ? '1' : '0' ?>">

    <?php if ($isLogin): ?>
    <form id="form-artikel">
        <input type="hidden" id="artikel-id" value="">
        <p>
            <label for="judul">Judul</label><br>
            <input type="text" id="judul" required>
        </p>
        <p>
            <label for="isi">Isi</label><br>
            <textarea id="isi" rows="4" required></textarea>
        </p>
        <button type="submit" id="btn-simpan">Simpan Artikel</button>
        <button type="button" id="btn-batal" class="secondary" hidden>Batal Edit</button>
    </form>
    <?php else: ?>
    <p><em>Login terlebih dahulu untuk menambah, mengubah, atau menghapus artikel.</em></p>
    <?php endif; ?>

    <p id="pesan-api" aria-live="polite"></p>

    <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
</div>

<script src="<?= $h(BASE_URL) ?>/assets/js/artikel-api.js" defer></script>
