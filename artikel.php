<?php
require_once __DIR__ . '/class/Auth.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$csrfToken = Auth::csrfToken();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Artikel - Fetch API</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 25px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea, button {
            width: 100%;
            padding: 11px;
            margin: 7px 0;
            box-sizing: border-box;
        }

        textarea {
            min-height: 120px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .artikel {
            border: 1px solid #ddd;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
        }

        .edit {
            background: #16a34a;
        }

        .hapus {
            background: #dc2626;
        }

        #pesan {
            margin: 12px 0;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Manajemen Artikel</h1>
    <p>REST API menggunakan Fetch AJAX</p>

    <div id="pesan"></div>

    <h2>Form Artikel</h2>

    <form id="formArtikel">

        <input type="hidden" id="id">

        <input
            type="text"
            id="judul"
            placeholder="Masukkan judul artikel"
            required
        >

        <textarea
            id="isi"
            placeholder="Masukkan isi artikel"
            required
        ></textarea>

        <button type="submit" id="tombolSimpan">
            Tambah Artikel
        </button>

        <button type="button" onclick="resetForm()">
            Batal Edit
        </button>

    </form>

    <hr>

    <h2>Daftar Artikel</h2>

    <div id="hasil">Memuat data...</div>

</div>

<script>

const API = "api/artikel.php";
const CSRF_TOKEN = <?= json_encode($csrfToken) ?>;

const pesan = document.getElementById("pesan");
const hasil = document.getElementById("hasil");

function tampilkanPesan(teks) {
    pesan.textContent = teks;
}

function escapeHTML(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

// Menampilkan semua artikel
async function tampilkanArtikel() {

    hasil.textContent = "Memuat data...";

    try {

        const response = await fetch(API);
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Gagal mengambil data");
        }

        hasil.innerHTML = "";

        result.data.forEach(artikel => {

            hasil.innerHTML += `
                <div class="artikel">

                    <h3>${escapeHTML(artikel.judul)}</h3>

                    <p>${escapeHTML(artikel.isi)}</p>

                    <small>ID: ${artikel.id}</small>

                    <button class="edit"
                        onclick="editArtikel(${artikel.id})">
                        Edit
                    </button>

                    <button class="hapus"
                        onclick="hapusArtikel(${artikel.id})">
                        Hapus
                    </button>

                </div>
            `;

        });

        if (result.data.length === 0) {
            hasil.textContent = "Belum ada artikel.";
        }

    } catch (error) {

        hasil.textContent = error.message;

    }
}

// Menambahkan dan memperbarui artikel
document.getElementById("formArtikel").addEventListener(
    "submit",
    async function(e) {

        e.preventDefault();

        const id = document.getElementById("id").value;
        const judul = document.getElementById("judul").value.trim();
        const isi = document.getElementById("isi").value.trim();

        const method = id ? "PUT" : "POST";

        const url = id
            ? API + "?id=" + encodeURIComponent(id)
            : API;

        try {

            const response = await fetch(url, {

                method: method,

                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-Token": CSRF_TOKEN
                },

                body: JSON.stringify({
                    judul: judul,
                    isi: isi
                })

            });

            const result = await response.json();

            tampilkanPesan(result.message || "Permintaan selesai.");

            if (!response.ok || !result.success) {
                return;
            }

            resetForm();
            tampilkanArtikel();

        } catch (error) {

            tampilkanPesan("Terjadi kesalahan: " + error.message);

        }

    }
);

// Mengambil data artikel untuk diedit
async function editArtikel(id) {

    try {

        const response = await fetch(API);
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Gagal mengambil artikel");
        }

        const artikel = result.data.find(
            item => Number(item.id) === Number(id)
        );

        if (!artikel) {
            throw new Error("Artikel tidak ditemukan");
        }

        document.getElementById("id").value = artikel.id;
        document.getElementById("judul").value = artikel.judul;
        document.getElementById("isi").value = artikel.isi;

        document.getElementById("tombolSimpan").textContent =
            "Perbarui Artikel";

        window.scrollTo(0, 0);

    } catch (error) {

        tampilkanPesan(error.message);

    }

}

// Menghapus artikel
async function hapusArtikel(id) {

    if (!confirm("Yakin ingin menghapus artikel ini?")) {
        return;
    }

    try {

        const response = await fetch(
            API + "?id=" + encodeURIComponent(id),
            {
                method: "DELETE",

                headers: {
                    "X-CSRF-Token": CSRF_TOKEN
                }
            }
        );

        const result = await response.json();

        tampilkanPesan(result.message || "Permintaan selesai.");

        if (!response.ok || !result.success) {
            return;
        }

        tampilkanArtikel();

    } catch (error) {

        tampilkanPesan("Terjadi kesalahan: " + error.message);

    }

}

// Mengosongkan form
function resetForm() {

    document.getElementById("formArtikel").reset();

    document.getElementById("id").value = "";

    document.getElementById("tombolSimpan").textContent =
        "Tambah Artikel";

}

// Jalankan ketika halaman dibuka
tampilkanArtikel();

</script>

</body>
</html>
