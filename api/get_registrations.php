<?php
// api/get_registrations.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/helpers.php';

// Hanya boleh GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response([
        'success' => false,
        'message' => 'Method not allowed'
    ], 405);
}

// Harus login
require_login();
$user = current_user();
$role = strtolower($user['role'] ?? '');

// Hanya staff & admin yang boleh lihat pendaftaran
if ($role !== 'staff' && $role !== 'admin') {
    json_response([
        'success' => false,
        'message' => 'Hanya staff atau admin yang boleh mengakses data pendaftaran'
    ], 403);
}

// Ambil parameter
$status = $_GET['status'] ?? 'baru';
$search = trim($_GET['search'] ?? '');

$allowedStatus = ['baru', 'diterima', 'ditolak', 'semua'];
if (!in_array($status, $allowedStatus, true)) {
    $status = 'baru';
}

$sql = "SELECT id, nama, nisn, asal_sekolah, status, created_at
        FROM registrations
        WHERE 1=1";
$params = [];

// filter status
if ($status !== 'semua') {
    $sql .= " AND status = :status";
    $params[':status'] = $status;
}

// filter search
if ($search !== '') {
    $sql .= " AND (nama LIKE :s OR nisn LIKE :s OR asal_sekolah LIKE :s)";
    $params[':s'] = "%{$search}%";
}

$sql .= " ORDER BY created_at DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    json_response([
        'success'        => true,
        'registrations'  => $rows
    ]);
} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Gagal mengambil data pendaftaran',
        'error'   => $e->getMessage()
    ], 500);
}
