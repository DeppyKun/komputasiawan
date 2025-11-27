<?php
// api/save_nilai.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

// ---------- CEK SESSION & ROLE GURU ----------
$userId = $_SESSION['user']['id'] ?? ($_SESSION['user_id'] ?? null);
if (!$userId) {
    json_response(['success' => false, 'message' => 'Anda harus login sebagai guru'], 403);
}

// Ambil user dari DB
$stmt = $pdo->prepare("SELECT id, role, mata_pelajaran FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    json_response(['success' => false, 'message' => 'User tidak ditemukan'], 403);
}

$role = strtolower($user['role'] ?? '');
if (strpos($role, 'guru') === false) {
    json_response(['success' => false, 'message' => 'Hanya guru yang boleh menginput nilai'], 403);
}

$mapel = $user['mata_pelajaran'] ?: 'Umum';

// ---------- BACA BODY JSON ----------
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    json_response(['success' => false, 'message' => 'Body JSON tidak valid'], 400);
}

$kelas = trim($data['kelas'] ?? '');
$jenis = trim($data['jenis'] ?? '');
$items = $data['nilai'] ?? [];

if ($kelas === '' || $jenis === '' || !is_array($items)) {
    json_response(['success' => false, 'message' => 'Parameter kelas, jenis, dan nilai wajib diisi'], 400);
}

// ---------- CARI CLASS_ID ----------
$stmt = $pdo->prepare("SELECT id FROM classes WHERE name = :name LIMIT 1");
$stmt->execute([':name' => $kelas]);
$class = $stmt->fetch();

if (!$class) {
    json_response(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
}
$class_id = (int)$class['id'];

// ---------- SIMPAN / UPDATE NILAI ----------
try {
    $pdo->beginTransaction();

    $stmtGetStudent = $pdo->prepare("SELECT id FROM students WHERE nisn = :nisn LIMIT 1");

    // cek dulu apakah index unik sudah ada atau belum?
    // kita pakai SELECT+UPDATE/INSERT supaya aman walaupun belum ada UNIQUE KEY
    $stmtCheck = $pdo->prepare("
        SELECT id 
        FROM grades 
        WHERE student_id = :student_id 
          AND class_id   = :class_id 
          AND jenis      = :jenis 
          AND mapel      = :mapel
        LIMIT 1
    ");

    $stmtInsert = $pdo->prepare("
        INSERT INTO grades (student_id, class_id, jenis, mapel, nilai, predikat, recorded_by)
        VALUES (:student_id, :class_id, :jenis, :mapel, :nilai, :predikat, :recorded_by)
    ");

    $stmtUpdate = $pdo->prepare("
        UPDATE grades
        SET nilai = :nilai, predikat = :predikat, recorded_by = :recorded_by, recorded_at = NOW()
        WHERE id = :id
    ");

    $rowsSaved = 0;

    foreach ($items as $row) {
        $nisn  = trim($row['nisn'] ?? '');
        $nilai = $row['nilai'] ?? null;

        if ($nisn === '' || $nilai === null || $nilai === '') {
            continue; // skip data kosong
        }

        $nilai = floatval(str_replace(',', '.', $nilai));
        if ($nilai < 0 || $nilai > 100) {
            continue; // skip nilai tidak wajar
        }

        // hitung predikat
        if ($nilai >= 85)      $predikat = 'A';
        elseif ($nilai >= 75)  $predikat = 'B';
        elseif ($nilai >= 60)  $predikat = 'C';
        else                   $predikat = 'D';

        // ambil student_id
        $stmtGetStudent->execute([':nisn' => $nisn]);
        $stu = $stmtGetStudent->fetch();
        if (!$stu) {
            continue; // nisn tidak ada di tabel students
        }
        $student_id = (int)$stu['id'];

        // cek apakah sudah ada nilai sebelumnya
        $stmtCheck->execute([
            ':student_id' => $student_id,
            ':class_id'   => $class_id,
            ':jenis'      => $jenis,
            ':mapel'      => $mapel
        ]);
        $existing = $stmtCheck->fetch();

        if ($existing) {
            // update
            $stmtUpdate->execute([
                ':nilai'       => $nilai,
                ':predikat'    => $predikat,
                ':recorded_by' => $userId,
                ':id'          => $existing['id']
            ]);
        } else {
            // insert baru
            $stmtInsert->execute([
                ':student_id'  => $student_id,
                ':class_id'    => $class_id,
                ':jenis'       => $jenis,
                ':mapel'       => $mapel,
                ':nilai'       => $nilai,
                ':predikat'    => $predikat,
                ':recorded_by' => $userId
            ]);
        }

        $rowsSaved++;
    }

    $pdo->commit();

    json_response([
        'success'    => true,
        'message'    => "Nilai berhasil disimpan",
        'affected'   => $rowsSaved,
        'kelas'      => $kelas,
        'jenis'      => $jenis,
        'mapel'      => $mapel
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    json_response([
        'success' => false,
        'message' => 'Terjadi kesalahan saat menyimpan nilai',
        'error'   => $e->getMessage()
    ], 500);
}
