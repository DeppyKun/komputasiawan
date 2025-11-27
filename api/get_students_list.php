<?php
// api/get_students_list.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

// hanya admin
require_login();
$user = current_user();
$role = strtolower($user['role'] ?? '');
if ($role !== 'admin') {
    json_response(['success' => false, 'message' => 'Anda harus login sebagai admin'], 403);
}

try {
    // ambil semua siswa + daftar kelas (jika lebih dari satu -> digabung)
    $sql = "
        SELECT 
            s.id,
            s.nisn,
            s.name,
            s.gender,
            s.phone,
            s.email,
            GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS kelas
        FROM students s
        LEFT JOIN class_students cs ON cs.student_id = s.id
        LEFT JOIN classes c ON c.id = cs.class_id
        GROUP BY s.id, s.nisn, s.name, s.gender, s.phone, s.email
        ORDER BY s.name ASC
    ";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    json_response([
        'success'  => true,
        'students' => $rows,
    ]);

} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Gagal mengambil data siswa',
        'error'   => $e->getMessage(),
    ], 500);
}
