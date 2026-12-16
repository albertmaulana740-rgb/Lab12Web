<nav>
    <a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
    <a href="<?= BASE_URL ?>/artikel/api-demo">Demo API (Fetch)</a>
<?php if (Auth::check()): ?>
    <a href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
    <a href="<?= BASE_URL ?>/dashboard/profil">Profil</a>
    <a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
    <a href="<?= BASE_URL ?>/admin/kelola">Kelola User (Admin)</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
<?php else: ?>
    <a href="<?= BASE_URL ?>/auth/login">Login</a>
    <a href="<?= BASE_URL ?>/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
