<?php
// inc/config.php
// Ubah nilai berikut sesuai konfigurasi lokal (phpMyAdmin)
define('DB_HOST', 'localhost');
define('DB_NAME', 'raudhatululum'); // ganti jika DB kamu beda
define('DB_USER', 'root');
define('DB_PASS', ''); // default XAMPP: kosong
define('DB_CHARSET', 'utf8mb4');

$options = [    
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}
