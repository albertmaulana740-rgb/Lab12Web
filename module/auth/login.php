<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();

        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];

            header("Location: " . BASE_URL . "/dashboard/index");
            exit;

        } else {
            $pesan = "Email atau password tidak sesuai.";
        }

    } catch (Throwable $e) {
        error_log("Error login: " . $e->getMessage());
        $pesan = "Terjadi kesalahan saat login: " . $e->getMessage();
    }
}
?>

<h2>Login</h2>

<?php if ($pesan !== ""): ?>
    <p class="alert err">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Email</label><br>
    <input type="email" name="email" required>
    <br>

    <label>Password</label><br>
    <input type="password" name="password" required>
    <br>

    <button type="submit">Login</button>

</form>

<p>
    <a href="<?= BASE_URL ?>/auth/register">
        Belum punya akun? Registrasi
    </a>
</p>
