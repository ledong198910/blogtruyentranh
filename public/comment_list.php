<?php
require "../config.php";

$story_id   = intval($_GET["story_id"]);
$chapter_id = intval($_GET["chapter_id"]);
$offset     = intval($_GET["offset"]);
$limit      = 10;

$sql = "SELECT c.*, u.username,
        (SELECT COUNT(*) FROM comment_likes WHERE comment_id = c.id) AS likes
        FROM comments c
        JOIN users u ON u.id = c.user_id
        WHERE chapter_id = ? AND parent_id = 0
        ORDER BY c.id DESC
        LIMIT $offset, $limit";

$stmt = $pdo->prepare($sql);
$stmt->execute([$chapter_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy Reply con
foreach ($comments as &$c) {
    $stmt2 = $pdo->prepare("SELECT c.*, u.username FROM comments c 
                            JOIN users u ON u.id = c.user_id
                            WHERE parent_id = ?");
    $stmt2->execute([$c["id"]]);
    $c["replies"] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
}

echo json_encode($comments);
