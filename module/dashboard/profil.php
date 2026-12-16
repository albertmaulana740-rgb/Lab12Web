<?php $user = Auth::user(); $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); ?>
<h2>Profil Pengguna</h2>
<table>
    <tr><td>Nama</td><td>: <?= $h($user["nama"]) ?></td></tr>
    <tr><td>Email</td><td>: <?= $h($user["email"]) ?></td></tr>
    <tr><td>Role</td><td>: <?= $h($user["role"]) ?></td></tr>
</table>
