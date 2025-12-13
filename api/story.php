<?php
header('Content-Type: application/json');
require_once __DIR__.'/../includes/db.php';
$id = intval($_GET['id'] ?? 0); if (!$id) { http_response_code(400); echo json_encode(['error'=>'Missing id']); exit; }
$stmt = $pdo->prepare("SELECT * FROM stories WHERE id=?"); $stmt->execute([$id]); $story = $stmt->fetch();
if (!$story) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }
$ch = $pdo->prepare("SELECT id,chapter_number,title FROM chapters WHERE story_id=? ORDER BY chapter_number ASC"); $ch->execute([$id]); $chapters = $ch->fetchAll();
echo json_encode(['story'=>$story,'chapters'=>$chapters]);
