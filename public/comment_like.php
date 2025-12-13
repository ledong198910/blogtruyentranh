<?php
session_start();
require "../config.php";

$user_id = $_SESSION["user"]["id"] ?? 0;
if (!$user_id) { echo "NOT_LOGIN"; exit; }

$comment_id = intval($_POST["comment_id"]);

$stmt = $pdo->prepare("SELECT id FROM comment_likes WHERE user_id = ? AND comment_id = ?");
$stmt->execute([$user_id, $comment_id]);

if ($stmt->rowCount() > 0) {
    // Hủy like
    $pdo->prepare("DELETE FROM comment_likes WHERE user_id = ? AND comment_id = ?")
        ->execute([$user_id, $comment_id]);

    echo "UNLIKE";
} else {
    // Like
    $pdo->prepare("INSERT INTO comment_likes(comment_id, user_id) VALUES (?, ?)")
        ->execute([$comment_id, $user_id]);

    echo "LIKE";
}
