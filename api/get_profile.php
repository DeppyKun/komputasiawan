<?php
// api/get_profile.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/helpers.php';

// helpers.php sudah start session kalau belum
// Pastikan login
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    json_response([
        'success' => false,
        'message' => 'Belum login'
    ], 401);
}

// Ambil user dari session, kalau belum lengkap ambil dari DB
$user = $_SESSION['user'] ?? null;

if (!$user && isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $_SESSION['user_id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            json_response([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        unset($row['password']);       // jangan kirim password
        $_SESSION['user'] = $row;      // simpan lengkap ke session
        $user = $row;
    } catch (Exception $e) {
        json_response([
            'success' => false,
            'message' => 'Gagal mengambil profil',
            'error'   => $e->getMessage()
        ], 500);
    }
}

// Pastikan password tidak ikut terkirim
if (isset($user['password'])) {
    unset($user['password']);
}

json_response([
    'success' => true,
    'user'    => $user
]);
