<?php
// api/get_dashboard_counts.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Pastikan sudah login
require_login();
$currentUser = current_user();
$role = strtolower($currentUser['role'] ?? '');

// Hanya role admin yang boleh akses dashboard ini
if ($role !== 'admin') {
    json_response([
        'success' => false,
        'message' => 'Anda harus login sebagai admin'
    ], 403);
}

try {
    // Total siswa (tabel students)
    $totalSiswa = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

    // Menyiapkan array awal
    $counts = [
        'guru'  => 0,
        'staff' => 0,
        'admin' => 0,   // termasuk yang role-nya 'administrator'
    ];

    // Ambil total user per role
    // Sertakan 'administrator' karena beberapa user lama mungkin masih menggunakan role itu
    $stmt = $pdo->query("
        SELECT role, COUNT(*) AS total
        FROM users
        WHERE role IN ('guru', 'staff', 'admin', 'administrator')
        GROUP BY role
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $r = strtolower($row['role']);

        // Satukan 'administrator' ke dalam hitungan 'admin'
        if ($r === 'administrator') {
            $r = 'admin';
        }

        if (isset($counts[$r])) {
            $counts[$r] = (int)$row['total'];
        }
    }

    json_response([
        'success' => true,
        'data' => [
            'total_siswa' => $totalSiswa,
            'total_guru'  => $counts['guru'],
            'total_staff' => $counts['staff'],
            'total_admin' => $counts['admin'],
        ],
    ]);

} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Gagal mengambil data dashboard',
        'error'   => $e->getMessage()
    ], 500);
}
