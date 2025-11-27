<?php
// api/get_nilai.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

// ---------- CEK SESSION & ROLE GURU ----------
$userId = $_SESSION['user']['id'] ?? ($_SESSION['user_id'] ?? null);
if (!$userId) {
    json_response(['success' => false, 'message' => 'Anda harus login sebagai guru'], 403);
}

$stmt = $pdo->prepare("SELECT id, role, mata_pelajaran FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    json_response(['success' => false, 'message' => 'User tidak ditemukan'], 403);
}

$role = strtolower($user['role'] ?? '');
if (strpos($role, 'guru') === false) {
    json_response(['success' => false, 'message' => 'Modul nilai hanya untuk guru'], 403);
}

$mapel = $user['mata_pelajaran'] ?: 'Umum';

// ---------- PARAMETER ----------
$kelas = trim($_GET['kelas'] ?? '');
$jenis = trim($_GET['jenis'] ?? '');

if ($kelas === '' || $jenis === '') {
    json_response(['success' => false, 'message' => 'Parameter kelas & jenis wajib diisi'], 400);
}

// cari class_id
$stmt = $pdo->prepare("SELECT id FROM classes WHERE name = :name LIMIT 1");
$stmt->execute([':name' => $kelas]);
$class = $stmt->fetch();

if (!$class) {
    json_response(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
}
$class_id = (int)$class['id'];

// daftar siswa di kelas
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
        'hp'   => $row['phone']
    ];
}

// ambil nilai yang sudah ada
$stmtNilai = $pdo->prepare("
    SELECT g.student_id, g.nilai, g.predikat, s.nisn
    FROM grades g
    INNER JOIN students s ON s.id = g.student_id
    WHERE g.class_id = :class_id
      AND g.jenis    = :jenis
      AND g.mapel    = :mapel
");
$stmtNilai->execute([
    ':class_id' => $class_id,
    ':jenis'    => $jenis,
    ':mapel'    => $mapel
]);
$nRows = $stmtNilai->fetchAll();

$nilai = [];
foreach ($nRows as $row) {
    $nilai[$row['nisn']] = floatval($row['nilai']);
}

json_response([
    'success'  => true,
    'message'  => 'Data nilai berhasil diambil',
    'kelas'    => $kelas,
    'jenis'    => $jenis,
    'mapel'    => $mapel,
    'students' => $students,
    'nilai'    => $nilai
]);
