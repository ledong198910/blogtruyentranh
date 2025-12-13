<?php
header("Content-Type: application/json");
require_once "../config.php";

$id = intval($_GET["id"] ?? 0);
if ($id <= 0) {
    echo json_encode(["error" => "Invalid story id"]);
    exit;
}

/* Lấy truyện */
$sql = "SELECT id, title, description, cover_image, author, created_at 
        FROM stories WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$story = $stmt->get_result()->fetch_assoc();

if (!$story) {
    echo json_encode(["error" => "Story not found"]);
    exit;
}

/* Lấy tổng chapter */
$sql = "SELECT COUNT(*) AS total FROM chapters WHERE story_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()["total"];

/* Lấy 20 chapter mới nhất */
$sql = "SELECT id, title, created_at 
        FROM chapters 
        WHERE story_id = ?
        ORDER BY id DESC
        LIMIT 20";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$chapters = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

/* Trả dữ liệu về FE */
echo json_encode([
    "story" => $story,
    "chapters" => $chapters,
    "total_chapters" => $total
]);
?>
