<?php
// api/login.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/helpers.php';

require_json_request();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    json_response(['success' => false, 'message' => 'Invalid JSON'], 400);
}

$username = trim($data['username'] ?? '');
$password = (string)($data['password'] ?? '');

if ($username === '' || $password === '') {
    json_response([
        'success' => false,
        'message' => 'Username dan password wajib diisi'
    ], 400);
}

try {
    // cari user berdasarkan username atau email
    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE username = :u OR email = :u
        LIMIT 1
    ");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        json_response(['success' => false, 'message' => 'User tidak ditemukan'], 401);
    }

    if (!password_verify($password, $user['password'])) {
        json_response(['success' => false, 'message' => 'Username atau password salah'], 401);
    }

    // --- LOGIN BERHASIL ---

    // amankan session id
    session_regenerate_id(true);

    // siapkan role (lowercase + mapping administrator -> admin)
    $roleRaw = strtolower($user['role'] ?? '');
    if ($roleRaw === 'administrator') {
        $role = 'admin';
    } else {
        $role = $roleRaw; // admin, staff, guru, siswa, dll
    }

    // simpan id (kompatibilitas lama)
    $_SESSION['user_id'] = (int)$user['id'];

    // simpan data user lengkap di session -> dipakai current_user()
    $_SESSION['user'] = [
        'id'            => (int)$user['id'],
        'username'      => $user['username'],
        'name'          => $user['name'],
        'email'         => $user['email'],
        'role'          => $role,
        'nip'           => $user['nip'] ?? null,
        'phone'         => $user['phone'] ?? null,
        'ttl'           => $user['ttl'] ?? null,
        'pendidikan'    => $user['pendidikan'] ?? null,
        'mata_pelajaran'=> $user['mata_pelajaran'] ?? null,
        'wali_kelas'    => $user['wali_kelas'] ?? null,
        'alamat'        => $user['alamat'] ?? null,
    ];

    // untuk API lama yang cek $_SESSION['role']
    $_SESSION['role'] = $role;

    // data yang dikirim ke frontend (tanpa password)
    $safeUser = $_SESSION['user'];

    json_response([
        'success' => true,
        'message' => 'Login berhasil',
        'user'    => $safeUser
    ]);
} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
        'error'   => $e->getMessage()
    ], 500);
}
