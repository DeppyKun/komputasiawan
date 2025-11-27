<?php
// api/get_absensi.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}



$kelas   = trim($_GET['kelas']   ?? '');
$tanggal = trim($_GET['tanggal'] ?? '');

if ($kelas === '' || $tanggal === '') {
    json_response(['success' => false, 'message' => 'Parameter kelas & tanggal wajib diisi'], 400);
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    json_response(['success' => false, 'message' => 'Format tanggal tidak valid'], 400);
}

// Cari class_id
$stmt = $pdo->prepare("SELECT id FROM classes WHERE name = :name LIMIT 1");
$stmt->execute([':name' => $kelas]);
$class = $stmt->fetch();

if (!$class) {
    json_response(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
}

$class_id = (int)$class['id'];

// Ambil daftar siswa di kelas tsb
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
        'jk'   => $row['gender'],       // 'L' / 'P'
        'hp'   => $row['phone']
    ];
}

// Ambil data absensi yang sudah tersimpan untuk tanggal tsb
$stmtAbs = $pdo->prepare("
    SELECT a.student_id, a.status, a.keterangan, s.nisn
    FROM attendances a
    INNER JOIN students s ON s.id = a.student_id
    WHERE a.class_id = :class_id AND a.tanggal = :tanggal
");
$stmtAbs->execute([
    ':class_id' => $class_id,
    ':tanggal'  => $tanggal
]);
$absRows = $stmtAbs->fetchAll();

$absensi = [];
foreach ($absRows as $row) {
    $absensi[$row['nisn']] = [
        'status'     => $row['status'],
        'keterangan' => $row['keterangan']
    ];
}

json_response([
    'success' => true,
    'message' => 'Data absensi berhasil diambil',
    'kelas'   => $kelas,
    'tanggal' => $tanggal,
    'students'=> $students,
    'absensi' => $absensi
]);
