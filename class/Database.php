<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* Fungsi lainnya tetap berada di dalam class Database */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ================= Praktikum 10: artikel (CRUD) ================= */
    public function getAllArticles(): array
    {
        $result = $this->conn->query("SELECT id, judul, isi FROM artikel ORDER BY id DESC");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $row['id'] = (int) $row['id'];
            $data[] = $row;
        }
        return $data;
    }

    public function getArticleById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi FROM artikel WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function insertArticle(string $judul, string $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param('ss', $judul, $isi);
        $ok = $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $ok ? $id : false;
    }

    public function updateArticle(int $id, string $judul, string $isi): bool
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param('ssi', $judul, $isi, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteArticle(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /* ================= Praktikum 11: autentikasi ================= */
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
