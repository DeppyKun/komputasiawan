<?php
// api/get_student_profile.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

// hanya GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

// semua user yang login boleh lihat
require_login();

// ambil parameter
$id  = isset($_GET['id'])  ? (int)$_GET['id'] : 0;
$nisn = trim($_GET['nisn'] ?? '');

if ($id <= 0 && $nisn === '') {
    json_response(['success' => false, 'message' => 'Parameter id atau nisn wajib diisi'], 400);
}

// query siswa + kelas terakhir (kalau ada)
if ($nisn !== '') {
    $sql = "
        SELECT s.*,
               c.name AS class_name
        FROM students s
        LEFT JOIN class_students cs ON cs.student_id = s.id
        LEFT JOIN classes c ON c.id = cs.class_id
        WHERE s.nisn = :nisn
        ORDER BY cs.enrolled_at DESC, cs.id DESC
        LIMIT 1
    ";
    $params = [':nisn' => $nisn];
} else {
    $sql = "
        SELECT s.*,
               c.name AS class_name
        FROM students s
        LEFT JOIN class_students cs ON cs.student_id = s.id
        LEFT JOIN classes c ON c.id = cs.class_id
        WHERE s.id = :id
        ORDER BY cs.enrolled_at DESC, cs.id DESC
        LIMIT 1
    ";
    $params = [':id' => $id];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$row = $stmt->fetch();

if (!$row) {
    json_response(['success' => false, 'message' => 'Data siswa tidak ditemukan'], 404);
}

$student = [
    'id'            => (int)$row['id'],
    'nisn'          => $row['nisn'],
    'name'          => $row['name'],
    'gender'        => $row['gender'],
    'agama'         => $row['agama'],
    'tempat_lahir'  => $row['tempat_lahir'],
    'tanggal_lahir' => $row['tanggal_lahir'],
    'phone'         => $row['phone'],
    'email'         => $row['email'],
    'alamat'        => $row['alamat'],
    'class_name'    => $row['class_name'],
];

json_response([
    'success' => true,
    'student' => $student,
]);
