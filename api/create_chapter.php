<?php
header("Content-Type: application/json");
require_once "../config.php";

$story_id = intval($_POST["story_id"] ?? 0);
$title = trim($_POST["title"] ?? "");
$content = trim($_POST["content"] ?? "");

if ($story_id <= 0 || $title == "" || $content == "") {
    echo json_encode(["error" => "Missing data"]);
    exit;
}

$sql = "INSERT INTO chapters (story_id, title, content, created_at) 
        VALUES (?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $story_id, $title, $content);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "chapter_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode(["error" => "Insert failed"]);
}
