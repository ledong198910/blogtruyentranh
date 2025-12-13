<?php
header("Content-Type: application/json");
require_once "../config.php";

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    echo json_encode(["error" => "Invalid chapter id"]);
    exit;
}

/* Lấy chapter */
$sql = "SELECT c.*, s.title AS story_title 
        FROM chapters c
        JOIN stories s ON s.id = c.story_id
        WHERE c.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$chapter = $stmt->get_result()->fetch_assoc();

if (!$chapter) {
    echo json_encode(["error" => "Chapter not found"]);
    exit;
}

$story_id = $chapter["story_id"];

/* Chương trước */
$sql = "SELECT id, title FROM chapters 
        WHERE story_id = ? AND id < ?
        ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $story_id, $id);
$stmt->execute();
$prev = $stmt->get_result()->fetch_assoc();

/* Chương sau */
$sql = "SELECT id, title FROM chapters 
        WHERE story_id = ? AND id > ?
        ORDER BY id ASC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $story_id, $id);
$stmt->execute();
$next = $stmt->get_result()->fetch_assoc();

echo json_encode([
    "chapter" => $chapter,
    "prev" => $prev,
    "next" => $next
]);
