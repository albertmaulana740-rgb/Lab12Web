<?php $user = Auth::user(); $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= $h($user["nama"]) ?>.</p>
<p>Email: <?= $h($user["email"]) ?></p>
<p>Role: <?= $h($user["role"]) ?></p>
<a href="<?= BASE_URL ?>/auth/logout">Logout</a>
