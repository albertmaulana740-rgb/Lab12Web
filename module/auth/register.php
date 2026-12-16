<?php

$pesan = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
        $status = "err";

    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
        $status = "err";

    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $status = "err";

    } else {
        try {
            $db = new Database();

            // Periksa apakah email sudah digunakan
            $user = $db->findUserByEmail($email);

            if ($user) {
                $pesan = "Email sudah terdaftar.";
                $status = "err";

            } else {
                // Enkripsi password menggunakan password_hash
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // Simpan pengguna ke database
                $hasil = $db->registerUser(
                    $nama,
                    $email,
                    $hash
                );

                if ($hasil) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $status = "ok";
                } else {
                    $pesan = "Registrasi gagal. Data tidak berhasil disimpan.";
                    $status = "err";
                }
            }

        } catch (Throwable $e) {
            error_log("Error registrasi: " . $e->getMessage());

            $pesan = "Terjadi kesalahan: " . $e->getMessage();
            $status = "err";
        }
    }
}
?>

<h2>Registrasi Pengguna</h2>

<?php if ($pesan !== ""): ?>
    <p class="alert <?= htmlspecialchars($status) ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nama</label><br>
    <input
        type="text"
        name="nama"
        value="<?= htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8") ?>"
        required
    >
    <br>

    <label>Email</label><br>
    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?>"
        required
    >
    <br>

    <label>Password</label><br>
    <input
        type="password"
        name="password"
        minlength="8"
        required
    >
    <br>

    <label>Konfirmasi Password</label><br>
    <input
        type="password"
        name="konfirmasi"
        minlength="8"
        required
    >
    <br>

    <button type="submit">Daftar</button>

</form>

<p>
    <a href="<?= BASE_URL ?>/auth/login">
        Sudah punya akun? Login
    </a>
</p>
