<?php
// api/save_absensi.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}



require_json_request();

$input   = json_decode(file_get_contents('php://input'), true);
$kelas   = trim($input['kelas'] ?? '');
$tanggal = $input['tanggal'] ?? '';
$items   = $input['absensi'] ?? [];

if ($kelas === '' || $tanggal === '' || !is_array($items)) {
    json_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
}

// Validasi format tanggal (YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    json_response(['success' => false, 'message' => 'Format tanggal tidak valid'], 400);
}

// Cari class_id dari nama kelas (7A, 7B, 8A, dst)
$stmt = $pdo->prepare("SELECT id FROM classes WHERE name = :name LIMIT 1");
$stmt->execute([':name' => $kelas]);
$class = $stmt->fetch();

if (!$class) {
    json_response(['success' => false, 'message' => 'Kelas tidak ditemukan di database'], 404);
}

$class_id    = (int)$class['id'];
$recorded_by = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;

// Siapkan statement untuk cari student_id dari NISN + class
$stmtStudent = $pdo->prepare("
    SELECT s.id
    FROM students s
    INNER JOIN class_students cs ON cs.student_id = s.id
    WHERE cs.class_id = :class_id AND s.nisn = :nisn
    LIMIT 1
");

// Statement insert/update attendances
$stmtUpsert = $pdo->prepare("
    INSERT INTO attendances (student_id, class_id, tanggal, status, keterangan, recorded_by)
    VALUES (:student_id, :class_id, :tanggal, :status, :keterangan, :recorded_by)
    ON DUPLICATE KEY UPDATE
        class_id     = VALUES(class_id),
        status       = VALUES(status),
        keterangan   = VALUES(keterangan),
        recorded_by  = VALUES(recorded_by),
        recorded_at  = CURRENT_TIMESTAMP
");

$allowedStatus = ['Hadir', 'Izin', 'Sakit', 'Alpha'];

$pdo->beginTransaction();
$skipped = [];

try {
    foreach ($items as $row) {
        $nisn = trim($row['nisn'] ?? '');
        if ($nisn === '') {
            continue;
        }

        $status = $row['status'] ?? 'Hadir';
        $ket    = trim($row['keterangan'] ?? '');

        if (!in_array($status, $allowedStatus, true)) {
            $status = 'Hadir';
        }

        // cari student_id
        $stmtStudent->execute([
            ':class_id' => $class_id,
            ':nisn'     => $nisn
        ]);
        $st = $stmtStudent->fetch();

        if (!$st) {
            // siswa dengan NISN ini tidak terdaftar di kelas tsb -> lewati saja
            $skipped[] = $nisn;
            continue;
        }

        $student_id = (int)$st['id'];

        $stmtUpsert->execute([
            ':student_id'  => $student_id,
            ':class_id'    => $class_id,
            ':tanggal'     => $tanggal,
            ':status'      => $status,
            ':keterangan'  => $ket,
            ':recorded_by' => $recorded_by
        ]);
    }

    $pdo->commit();

    json_response([
        'success'      => true,
        'message'      => 'Data absensi berhasil disimpan',
        'skipped_nisn' => $skipped   // hanya info tambahan; boleh diabaikan di front-end
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    json_response([
        'success' => false,
        'message' => 'Gagal menyimpan absensi',
        'error'   => $e->getMessage()
    ], 500);
}
