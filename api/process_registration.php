<?php
// api/process_registration.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

// Hanya izinkan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Pastikan request body JSON
require_json_request();

// Pastikan sudah login
require_login();

// Ambil user dari session
$currentUser = current_user();
$role        = strtolower($currentUser['role'] ?? '');

// Hanya staff (dan admin) yang boleh memproses pendaftaran
if (!in_array($role, ['staff', 'admin'], true)) {
    json_response([
        'success' => false,
        'message' => 'Anda harus login sebagai staff'
    ], 403);
}

// Ambil body JSON
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    json_response(['success' => false, 'message' => 'Invalid JSON'], 400);
}

$id       = (int)($data['id'] ?? 0);
$action   = $data['action'] ?? '';
$class_id = isset($data['class_id']) ? (int)$data['class_id'] : null;
// saat ini note belum dipakai di DB, tapi kita baca saja dulu
$note     = trim($data['note'] ?? '');

if ($id <= 0 || !in_array($action, ['accept', 'reject'], true)) {
    json_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
}

// Ambil data pendaftaran
$stmt = $pdo->prepare("SELECT * FROM registrations WHERE id = :id");
$stmt->execute([':id' => $id]);
$reg = $stmt->fetch();

if (!$reg) {
    json_response(['success' => false, 'message' => 'Pendaftaran tidak ditemukan'], 404);
}

// ---- REJECT ----
if ($action === 'reject') {
    $stmt = $pdo->prepare("
        UPDATE registrations
        SET status = 'ditolak', updated_at = NOW()
        WHERE id = :id
    ");
    $stmt->execute([':id' => $id]);

    // kalau nanti ada kolom catatan, di sini bisa di-update juga

    json_response(['success' => true, 'message' => 'Pendaftaran ditolak']);
}

// ---- ACCEPT ----
if (!$class_id) {
    json_response(['success' => false, 'message' => 'Kelas wajib dipilih'], 400);
}

// Cek kelas
$stmt = $pdo->prepare("SELECT id, name FROM classes WHERE id = :id");
$stmt->execute([':id' => $class_id]);
$class = $stmt->fetch();
if (!$class) {
    json_response(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
}

try {
    $pdo->beginTransaction();

    // 1) Cari / buat siswa di tabel students
    $studentId = null;

    if (!empty($reg['nisn'])) {
        $st = $pdo->prepare("SELECT id FROM students WHERE nisn = :nisn");
        $st->execute([':nisn' => $reg['nisn']]);
        $existing = $st->fetch();
        if ($existing) {
            $studentId = (int)$existing['id'];
        }
    }

    if (!$studentId) {
        $st = $pdo->prepare("
            INSERT INTO students
                (nisn, name, gender, agama, tempat_lahir, tanggal_lahir,
                 phone, email, alamat, created_at)
            VALUES
                (:nisn, :name, :gender, :agama, :tempat_lahir, :tanggal_lahir,
                 :phone, :email, :alamat, NOW())
        ");
        $st->execute([
            ':nisn'          => $reg['nisn'] ?: null,
            ':name'          => $reg['nama'],
            ':gender'        => $reg['jenis_kelamin'] ?: 'L',
            ':agama'         => $reg['agama'] ?: 'Islam',
            ':tempat_lahir'  => $reg['tempat_lahir'],
            ':tanggal_lahir' => $reg['tanggal_lahir'],
            ':phone'         => $reg['phone'],
            ':email'         => $reg['email'],
            ':alamat'        => $reg['alamat'],
        ]);
        $studentId = (int)$pdo->lastInsertId();
    }

    // 2) relasi ke kelas
    // cek apakah siswa ini sudah punya record di class_students
    $st = $pdo->prepare("SELECT id FROM class_students WHERE student_id = :sid LIMIT 1");
    $st->execute([':sid' => $studentId]);
    $csRow = $st->fetch();

    if ($csRow) {
        // kalau sudah ada, artinya kita MEMINDAHKAN siswa ke kelas lain
        $st = $pdo->prepare("
            UPDATE class_students
            SET class_id = :cid,
                nisn     = :nisn,
                enrolled_at = CURDATE()
            WHERE id = :id
        ");
        $st->execute([
            ':cid'  => $class_id,
            ':nisn' => $reg['nisn'] ?: null,
            ':id'   => $csRow['id'],
        ]);
    } else {
        // kalau belum ada, buat relasi baru
        $st = $pdo->prepare("
            INSERT INTO class_students (student_id, class_id, nisn, enrolled_at)
            VALUES (:sid, :cid, :nisn, CURDATE())
        ");
        $st->execute([
            ':sid'  => $studentId,
            ':cid'  => $class_id,
            ':nisn' => $reg['nisn'] ?: null,
        ]);
    }


    // 3) Update status pendaftaran
    $st = $pdo->prepare("
        UPDATE registrations
        SET status = 'diterima', updated_at = NOW()
        WHERE id = :id
    ");
    $st->execute([':id' => $id]);

    $pdo->commit();

    json_response([
        'success'    => true,
        'message'    => 'Pendaftaran diterima dan siswa dimasukkan ke kelas ' . $class['name'],
        'student_id' => $studentId,
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    json_response([
        'success' => false,
        'message' => 'Gagal memproses pendaftaran: ' . $e->getMessage(),
    ], 500);
}
