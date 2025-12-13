<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../../config.php'; // tới root config.php, sửa nếu khác

$method = $_SERVER['REQUEST_METHOD'];

// GET -> load comments (with replies)
if ($method === 'GET') {
    $chapter_id = intval($_GET['chapter_id'] ?? 0);
    $offset = intval($_GET['offset'] ?? 0);
    $limit = intval($_GET['limit'] ?? 5);
    if ($chapter_id <= 0) { echo json_encode(['success'=>false,'message'=>'Thiếu chapter_id']); exit; }

    // parent comments
    $stmt = $conn->prepare("SELECT c.id, c.user_id, c.content, c.created_at, c.likes, u.username 
        FROM comments c LEFT JOIN users u ON c.user_id = u.id
        WHERE c.chapter_id = ? AND (c.parent_id = 0 OR c.parent_id IS NULL)
        ORDER BY c.id DESC
        LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $chapter_id, $limit, $offset);
    $stmt->execute();
    $res = $stmt->get_result();
    $comments = [];
    while ($r = $res->fetch_assoc()) {
        $cid = intval($r['id']);
        // get replies
        $rp = $conn->prepare("SELECT c.id, c.user_id, c.content, c.created_at, u.username FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE c.parent_id = ? ORDER BY c.id ASC");
        $rp->bind_param("i", $cid);
        $rp->execute();
        $rres = $rp->get_result();
        $replies = $rres->fetch_all(MYSQLI_ASSOC);
        $r['replies'] = $replies;
        $comments[] = $r;
    }

    // check if has more
    $cntQ = $conn->prepare("SELECT COUNT(*) AS total FROM comments WHERE chapter_id = ? AND (parent_id = 0 OR parent_id IS NULL)");
    $cntQ->bind_param("i", $chapter_id);
    $cntQ->execute();
    $total = $cntQ->get_result()->fetch_assoc()['total'] ?? 0;
    $has_more = ($offset + $limit) < $total;

    echo json_encode(['success'=>true,'comments'=>$comments,'has_more'=>$has_more]);
    exit;
}

// POST -> add comment
if ($method === 'POST') {
    $user_id = $_SESSION['user']['id'] ?? 0;
    if (!$user_id) { echo json_encode(['success'=>false,'message'=>'Bạn phải đăng nhập']); exit; }

    $chapter_id = intval($_POST['chapter_id'] ?? 0);
    $story_id   = intval($_POST['story_id'] ?? 0);
    $parent_id  = intval($_POST['parent_id'] ?? 0);
    $content    = trim($_POST['content'] ?? '');

    if ($chapter_id <= 0 || $story_id <= 0) { echo json_encode(['success'=>false,'message'=>'Thiếu IDs']); exit; }
    if ($content === '') { echo json_encode(['success'=>false,'message'=>'Nội dung trống']); exit; }

    $stmt = $conn->prepare("INSERT INTO comments (chapter_id, story_id, user_id, parent_id, content, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiiis", $chapter_id, $story_id, $user_id, $parent_id, $content);
    $ok = $stmt->execute();
    if (!$ok) {
        echo json_encode(['success'=>false,'message'=>'DB error']);
        exit;
    }

    echo json_encode(['success'=>true,'insert_id'=> $conn->insert_id]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Method not allowed']);
