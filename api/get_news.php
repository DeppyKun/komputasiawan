<?php
// api/get_news.php
require_once __DIR__ . '/../inc/init.php';
require_once __DIR__ . '/../inc/helpers.php';

try {
    $stmt = $pdo->prepare("SELECT id,title,slug,excerpt,DATE_FORMAT(published_date,'%Y-%m-%d') AS published_date,status FROM news WHERE status = 'published' ORDER BY published_date DESC");
    $stmt->execute();
    $rows = $stmt->fetchAll();
    json_response(['success'=>true,'news'=>$rows]);
} catch (Exception $e) {
    json_response(['success'=>false,'error'=>$e->getMessage()],500);
}
