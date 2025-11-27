<?php
// api/get_users_list.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

require_login();
$user = current_user();
$role = strtolower($user['role'] ?? '');
if ($role !== 'admin') {
    json_response(['success' => false, 'message' => 'Anda harus login sebagai admin'], 403);
}

$filterRole = strtolower(trim($_GET['role'] ?? ''));
$allowed    = ['guru', 'staff', 'admin'];

if (!in_array($filterRole, $allowed, true)) {
    json_response(['success' => false, 'message' => 'Role tidak valid'], 400);
}

try {
    // admin juga bisa berasal dari role 'administrator' lama
    if ($filterRole === 'admin') {
        $stmt = $pdo->prepare("
            SELECT id, username, name, email, phone, nip, role
            FROM users
            WHERE role IN ('admin', 'administrator')
            ORDER BY name ASC
        ");
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("
            SELECT id, username, name, email, phone, nip, role
            FROM users
            WHERE role = :role
            ORDER BY name ASC
        ");
        $stmt->execute([':role' => $filterRole]);
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    json_response([
        'success' => true,
        'users'   => $rows,
    ]);

} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Gagal mengambil data pengguna',
        'error'   => $e->getMessage(),
    ], 500);
}
