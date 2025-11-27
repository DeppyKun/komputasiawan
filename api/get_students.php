<?php
// api/get_students.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

$kelas = trim($_GET['kelas'] ?? '');
if ($kelas === '') {
    json_response(['success' => false, 'message' => 'Parameter kelas wajib diisi'], 400);
}

// cari class_id: boleh kirim nama ('7A') atau id numerik ('1')
if (ctype_digit($kelas)) {
    // dianggap ID
    $stmt = $pdo->prepare("SELECT id, name FROM classes WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => (int)$kelas]);
} else {
    // dianggap name
    $stmt = $pdo->prepare("SELECT id, name FROM classes WHERE name = :name LIMIT 1");
    $stmt->execute([':name' => $kelas]);
}
$class = $stmt->fetch();

if (!$class) {
    json_response(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
}

$class_id = (int)$class['id'];

$stmtStudents = $pdo->prepare("
    SELECT s.id, s.nisn, s.name, s.gender, s.phone
    FROM students s
    INNER JOIN class_students cs ON cs.student_id = s.id
    WHERE cs.class_id = :class_id
    ORDER BY s.name ASC
");
$stmtStudents->execute([':class_id' => $class_id]);
$rows = $stmtStudents->fetchAll();

$students = [];
$no = 1;
foreach ($rows as $row) {
    $students[] = [
        'no'   => $no++,
        'nisn' => $row['nisn'],
        'nama' => $row['name'],
        'jk'   => $row['gender'],
        'hp'   => $row['phone'],
    ];
}

json_response([
    'success'  => true,
    'kelas'    => $class['name'],
    'class_id' => $class_id,
    'students' => $students
]);
