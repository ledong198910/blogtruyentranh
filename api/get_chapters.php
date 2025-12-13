<?php
header("Content-Type: application/json");
require_once "../config.php";

$story_id = intval($_GET["story_id"] ?? 0);

if ($story_id <= 0) {
    echo json_encode(["error" => "Invalid story id"]);
    exit;
}

$sql = "SELECT id, title, created_at 
        FROM chapters 
        WHERE story_id = ?
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $story_id);
$stmt->execute();
$result = $stmt->get_result();

$chapters = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "story_id" => $story_id,
    "chapters" => $chapters,
    "total" => count($chapters)
]);
