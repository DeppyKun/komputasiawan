<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../inc/config.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['class']) || empty($data['tanggal']) || empty($data['records'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}
$className = $data['class'];
$tanggal = $data['tanggal'];
$records = $data['records'];

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("SELECT id FROM classes WHERE name = ? LIMIT 1");
    $stmt->execute([$className]);
    $c = $stmt->fetch();
    $class_id = $c ? $c['id'] : null;

    $insert = $pdo->prepare("INSERT INTO attendances (student_id,class_id,tanggal,status,keterangan,recorded_by) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status), keterangan=VALUES(keterangan), recorded_at=CURRENT_TIMESTAMP");

    foreach ($records as $r) {
        $stmt = $pdo->prepare("SELECT id FROM students WHERE nisn = ? LIMIT 1");
        $stmt->execute([$r['nisn']]);
        $s = $stmt->fetch();
        if (!$s) continue;
        $sid = $s['id'];
        $recorded_by = $_SESSION['user']['id'] ?? null;
        $insert->execute([$sid, $class_id, $tanggal, $r['status'], $r['keterangan'] ?? null, $recorded_by]);
    }
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Absensi tersimpan']);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
