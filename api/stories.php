<?php
header('Content-Type: application/json');
require_once __DIR__.'/../includes/db.php';
$stmt = $pdo->query("SELECT id,title,slug,description,cover_image,created_at FROM stories ORDER BY created_at DESC");
echo json_encode($stmt->fetchAll());
