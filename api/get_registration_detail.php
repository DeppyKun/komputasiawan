<?php
// api/get_registration_detail.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

require_login();
$user = current_user();
$role = strtolower($user['role'] ?? '');

if ($role !== 'staff' && $role !== 'admin') {
    json_response([
        'success' => false,
        'message' => 'Hanya staff atau admin yang boleh mengakses data pendaftaran'
    ], 403);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    json_response(['success' => false, 'message' => 'ID tidak valid'], 400);
}

try {
    $stmt = $pdo->prepare("SELECT * FROM registrations WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        json_response(['success' => false, 'message' => 'Pendaftaran tidak ditemukan'], 404);
    }

    json_response([
        'success'      => true,
        'registration' => $row
    ]);
} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Gagal mengambil detail pendaftaran',
        'error'   => $e->getMessage()
    ], 500);
}


// Bungkus supaya rapi di frontend
$registration = [
    'id'              => (int)$row['id'],
    'nama'            => $row['nama'],
    'nisn'            => $row['nisn'],
    'tempat_lahir'    => $row['tempat_lahir'],
    'tanggal_lahir'   => $row['tanggal_lahir'],
    'jenis_kelamin'   => $row['jenis_kelamin'],
    'agama'           => $row['agama'],
    'alamat'          => $row['alamat'],
    'phone'           => $row['phone'],
    'email'           => $row['email'],
    'asal_sekolah'    => $row['asal_sekolah'],
    'tahun_lulus'     => $row['tahun_lulus'],
    'nama_ayah'       => $row['nama_ayah'],
    'pekerjaan_ayah'  => $row['pekerjaan_ayah'],
    'nama_ibu'        => $row['nama_ibu'],
    'pekerjaan_ibu'   => $row['pekerjaan_ibu'],
    'phone_orang_tua' => $row['phone_orang_tua'],
    'penghasilan_orang_tua' => $row['penghasilan_orang_tua'],
    'status'          => $row['status'],
    'created_at'      => $row['created_at'],
    'processed_at'    => $row['processed_at'],
    'processed_note'  => $row['processed_note'],
    'class_name'      => $row['class_name'],
    'assigned_class_id'=> $row['assigned_class_id'],
    'student_id'      => $row['student_id'],
    'processed_by'    => $row['processed_by_name'],
];

json_response([
    'success'      => true,
    'registration' => $registration,
]);
