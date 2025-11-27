<?php
// api/submit_registration.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

// Terima JSON (juga terima form-urlencoded fallback)
$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);

// Jika JSON kosong, fallback ke $_POST (form submit)
if (!$data) {
    $data = $_POST;
}

// Basic validation
if (empty($data['nama'])) {
    json_response(['success'=>false, 'message'=>'Field nama wajib diisi'], 400);
}

// sanitize sederhana (PDO prepared akan mengamankan input)
$nama = $data['nama'] ?? null;
$nisn = $data['nisn'] ?? null;
$tempat_lahir = $data['tempat_lahir'] ?? null;
$tanggal_lahir = !empty($data['tanggal_lahir']) ? $data['tanggal_lahir'] : null;
$jenis_kelamin = $data['jenis_kelamin'] ?? null;
$agama = $data['agama'] ?? 'Islam';
$alamat = $data['alamat'] ?? null;
$phone = $data['phone'] ?? null;
$email = $data['email'] ?? null;
$asal_sekolah = $data['asal_sekolah'] ?? null;
$tahun_lulus = !empty($data['tahun_lulus']) ? $data['tahun_lulus'] : null;
$nama_ayah = $data['nama_ayah'] ?? null;
$pekerjaan_ayah = $data['pekerjaan_ayah'] ?? null;
$nama_ibu = $data['nama_ibu'] ?? null;
$pekerjaan_ibu = $data['pekerjaan_ibu'] ?? null;
$penghasilan_orang_tua = $data['penghasilan_orang_tua'] ?? null;

try {
    $stmt = $pdo->prepare("INSERT INTO registrations
        (nama, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, phone, email, asal_sekolah, tahun_lulus,
         nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, penghasilan_orang_tua, created_at)
        VALUES
        (:nama, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :agama, :alamat, :phone, :email, :asal_sekolah, :tahun_lulus,
         :nama_ayah, :pekerjaan_ayah, :nama_ibu, :pekerjaan_ibu, :penghasilan_orang_tua, NOW())");

    $stmt->execute([
        ':nama' => $nama,
        ':nisn' => $nisn,
        ':tempat_lahir' => $tempat_lahir,
        ':tanggal_lahir' => $tanggal_lahir,
        ':jenis_kelamin' => $jenis_kelamin,
        ':agama' => $agama,
        ':alamat' => $alamat,
        ':phone' => $phone,
        ':email' => $email,
        ':asal_sekolah' => $asal_sekolah,
        ':tahun_lulus' => $tahun_lulus,
        ':nama_ayah' => $nama_ayah,
        ':pekerjaan_ayah' => $pekerjaan_ayah,
        ':nama_ibu' => $nama_ibu,
        ':pekerjaan_ibu' => $pekerjaan_ibu,
        ':penghasilan_orang_tua' => $penghasilan_orang_tua
    ]);

    json_response(['success' => true, 'message' => 'Pendaftaran berhasil disimpan']);
} catch (PDOException $e) {
    // debug saat development (jangan tampilkan pesan error di production)
    json_response(['success' => false, 'message' => 'Database error: '.$e->getMessage()], 500);
}
