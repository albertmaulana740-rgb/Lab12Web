<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

// Session dimulai sebelum output.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');


/* ---------- Helper ---------- */
function jsonResponse(int $code, array $payload): void
{
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireLogin(): void
{
    if (!Auth::check()) {
        jsonResponse(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
}

function requireCsrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!Auth::verifyCsrf($token)) {
        jsonResponse(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }
}

function readJsonInput(): array
{
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        jsonResponse(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid']);
    }
    return $input;
}

function getValidId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        jsonResponse(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
    return $id;
}

/* ---------- Routing berdasarkan method ---------- */
$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    jsonResponse(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    $db = new Database();

    switch ($method) {

        case 'GET':
            jsonResponse(200, ['success' => true, 'data' => $db->getAllArticles()]);
            break;

        case 'POST':
            requireLogin();
            requireCsrf();
            $input = readJsonInput();
            $judul = trim((string)($input['judul'] ?? ''));
            $isi   = trim((string)($input['isi'] ?? ''));

            if ($judul === '' || $isi === '') {
                jsonResponse(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            }
            $newId = $db->insertArticle($judul, $isi);
            if ($newId === false) {
                jsonResponse(500, ['success' => false, 'message' => 'Gagal menyimpan artikel']);
            }
            jsonResponse(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => $newId
            ]);
            break;

        case 'PUT':
        case 'PATCH':
            requireLogin();
            requireCsrf();
            $id = getValidId();
            $current = $db->getArticleById($id);
            if (!$current) {
                jsonResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            $input = readJsonInput();
            // PATCH: field yang tidak dikirim memakai nilai lama. PUT: semua field wajib.
            $judul = trim((string)($input['judul'] ?? ($method === 'PATCH' ? $current['judul'] : '')));
            $isi   = trim((string)($input['isi']   ?? ($method === 'PATCH' ? $current['isi']   : '')));

            if ($judul === '' || $isi === '') {
                jsonResponse(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            }
            if (!$db->updateArticle($id, $judul, $isi)) {
                jsonResponse(500, ['success' => false, 'message' => 'Gagal memperbarui artikel']);
            }
            jsonResponse(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
            break;

        case 'DELETE':
            requireLogin();
            requireCsrf();
            $id = getValidId();
            if (!$db->getArticleById($id)) {
                jsonResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            if (!$db->deleteArticle($id)) {
                jsonResponse(500, ['success' => false, 'message' => 'Gagal menghapus artikel']);
            }
            jsonResponse(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
            break;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    jsonResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
