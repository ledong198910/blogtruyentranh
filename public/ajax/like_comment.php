<?php
require "../config.php"; // file tạo PDO $conn

if (!isset($_POST["comment_id"])) {
    die("No data");
}

$id = intval($_POST["comment_id"]);

$stmt = $conn->prepare("UPDATE comments SET likes = likes + 1 WHERE id = ?");
$stmt->execute([$id]);

echo "OK";
