<?php
require_once("../connect.php");
session_start();

$user_id = $_SESSION["user"]["id"] ?? 0;
$story_id = intval($_POST["story_id"]);
$parent_id = intval($_POST["parent_id"]);
$content = trim($_POST["content"]);

$stmt = $conn->prepare("
    INSERT INTO comments (story_id, user_id, content, parent_id, created_at)
    VALUES (?, ?, ?, ?, NOW())
");

$stmt->execute([$story_id, $user_id, $content, $parent_id]);

echo json_encode(["status" => "success"]);
