<?php
// api/get_classes.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

try {
    // Ambil semua kelas + jumlah siswa
    $sql = "
        SELECT 
            c.id,
            c.name,
            c.tahun_ajaran,
            COALESCE((
                SELECT COUNT(*)
                FROM class_students cs
                WHERE cs.class_id = c.id
            ), 0) AS student_count
        FROM classes c
        ORDER BY c.name
    ";
    
    $stmt = $pdo->query($sql);
    $classes = $stmt->fetchAll();

    json_response([
        'success' => true,
        'classes' => $classes
    ]);
} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Gagal mengambil data kelas',
        'error'   => $e->getMessage()
    ], 500);
}
