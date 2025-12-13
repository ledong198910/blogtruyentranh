<?php
require "../config.php";
session_start();


if (!isset($_SESSION['user']['id'])) exit("LOGIN_REQUIRED");


$user = $_SESSION['user']['id'];
$parent = intval($_POST['parent_id']);
$content = $_POST['content'] ?? '';
$chapter_id = intval($_POST['chapter_id']);


$sql = "INSERT INTO comments (chapter_id, story_id, user_id, content, parent_id) VALUES (?, 0, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$chapter_id, $user, $content, $parent]);


echo "OK";
?>