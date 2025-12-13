<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false]); exit; }
$user_id = $_SESSION['user']['id'] ?? 0;
if (!$user_id) { echo json_encode(['success'=>false,'message'=>'Login required']); exit; }

$comment_id = intval($_POST['comment_id'] ?? 0);
if ($comment_id <= 0) { echo json_encode(['success'=>false]); exit; }

// check existing
$stmt = $conn->prepare("SELECT id FROM comment_likes WHERE comment_id = ? AND user_id = ?");
$stmt->bind_param("ii", $comment_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows) {
    // unlike: delete and decrement counter if exists
    $conn->begin_transaction();
    $del = $conn->prepare("DELETE FROM comment_likes WHERE comment_id = ? AND user_id = ?");
    $del->bind_param("ii", $comment_id, $user_id);
    $del->execute();
    $upd = $conn->prepare("UPDATE comments SET likes = GREATEST(0, likes - 1) WHERE id = ?");
    $upd->bind_param("i", $comment_id);
    $upd->execute();
    $conn->commit();
    echo json_encode(['success'=>true,'action'=>'unliked']);
    exit;
} else {
    // like: insert and increment
    $conn->begin_transaction();
    $ins = $conn->prepare("INSERT INTO comment_likes (comment_id, user_id, created_at) VALUES (?, ?, NOW())");
    $ins->bind_param("ii", $comment_id, $user_id);
    $ins->execute();
    $upd = $conn->prepare("UPDATE comments SET likes = likes + 1 WHERE id = ?");
    $upd->bind_param("i", $comment_id);
    $upd->execute();
    $conn->commit();
    echo json_encode(['success'=>true,'action'=>'liked']);
    exit;
}
