<?php
// api/register.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/helpers.php';
require_json_request();

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) json_response(['success'=>false,'message'=>'Invalid JSON'], 400);

$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$name = trim($data['name'] ?? '');
$role = in_array($data['role'] ?? 'guru', ['admin','guru','staff']) ? $data['role'] : 'guru';

// basic validation
if (!$username || !$email || !$password || !$name) {
    json_response(['success'=>false,'message'=>'username, email, name and password are required'], 400);
}

try {
    // check unique username/email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1");
    $stmt->execute([':u'=>$username, ':e'=>$email]);
    if ($stmt->fetch()) {
        json_response(['success'=>false,'message'=>'Username or email already exists'], 409);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, name, role, nip, phone, ttl, pendidikan, mata_pelajaran, wali_kelas, alamat) 
        VALUES (:username,:email,:password,:name,:role,:nip,:phone,:ttl,:pendidikan,:mata_pelajaran,:wali_kelas,:alamat)");
    $stmt->execute([
        ':username'=>$username,
        ':email'=>$email,
        ':password'=>$hash,
        ':name'=>$name,
        ':role'=>$role,
        ':nip'=>$data['nip'] ?? null,
        ':phone'=>$data['hp'] ?? null,
        ':ttl'=>$data['ttl'] ?? null,
        ':pendidikan'=>$data['pendidikan'] ?? null,
        ':mata_pelajaran'=>$data['mata_pelajaran'] ?? ($data['mapel'] ?? null),
        ':wali_kelas'=>$data['wali_kelas'] ?? ($data['wali'] ?? null),
        ':alamat'=>$data['alamat'] ?? null
    ]);

    json_response(['success'=>true,'message'=>'Registered successfully']);
} catch (Exception $e) {
    json_response(['success'=>false,'message'=>'Server error','error'=>$e->getMessage()], 500);
}
