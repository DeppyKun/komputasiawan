<?php
// api/submit_service.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

require_json_request();
$in = json_decode(file_get_contents('php://input'), true);

if (empty($in['layanan']) || empty($in['nama'])) json_response(['success'=>false,'error'=>'layanan and nama required'],400);

try {
    $stmt = $pdo->prepare("INSERT INTO service_requests (layanan,nama,email,keterangan,created_at) VALUES (:layanan,:nama,:email,:keterangan,NOW())");
    $stmt->execute([
        ':layanan'=>$in['layanan'],
        ':nama'=>$in['nama'],
        ':email'=>$in['email'] ?? null,
        ':keterangan'=>$in['keterangan'] ?? null
    ]);
    json_response(['success'=>true,'message'=>'Service request submitted']);
} catch (Exception $e) {
    json_response(['success'=>false,'error'=>$e->getMessage()],500);
}
