<?php
// Akses sudah dibatasi di router (Auth::requireRole('admin')).
// Pemeriksaan ulang sebagai pertahanan berlapis:
Auth::requireRole("admin");
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
try {
    $db = new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $users = [];
}
?>
<h2>Kelola User (Admin)</h2>
<table border="1">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= $h($u["nama"]) ?></td>
        <td><?= $h($u["email"]) ?></td>
        <td><?= $h($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
