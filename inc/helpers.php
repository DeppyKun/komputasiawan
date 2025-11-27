<?php
// inc/helpers.php

function json_response($data, int $status = 200): void
{
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);
    }

    echo json_encode($data);
    exit;
}

/**
 * Wajibkan request bertipe JSON, dipakai di endpoint yang menerima body JSON (POST/PUT/PATCH).
 */
function require_json_request(): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // Hanya cek untuk method yang wajar punya body
    if (!in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
        return;
    }

    $ct = $_SERVER['CONTENT_TYPE'] ?? '';

    if (stripos($ct, 'application/json') === false) {
        json_response([
            'success' => false,
            'message' => 'Content-Type must be application/json'
        ], 400);
    }
}

// Pastikan session aktif sekali di seluruh aplikasi
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Pastikan user sudah login, kalau tidak kirim JSON 401.
 */
function require_login(): void
{
    if (empty($_SESSION['user'])) {
        json_response([
            'success' => false,
            'message' => 'Anda harus login terlebih dahulu'
        ], 401);
    }
}

/**
 * Mengambil data user yang sedang login dari session.
 *
 * @return array|null
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}
