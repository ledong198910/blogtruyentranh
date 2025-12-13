<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION["user"]["id"])) {
    die(json_encode(["status" => false, "message" => "Chưa đăng nhập"]));
}

$user_id = $_SESSION["user"]["id"];
$title = trim($_POST["title"]);
$description = trim($_POST["description"]);

// ADMIN auto approved
$is_admin = ($_SESSION["user"]["role"] ?? "") === "admin";
$status = $is_admin ? 1 : 0;

$stmt = $conn->prepare("
    INSERT INTO stories (user_id, title, description, status, created_at)
    VALUES (?, ?, ?, ?, NOW())
");
$stmt->bind_param("issi", $user_id, $title, $description, $status);
$stmt->execute();

$story_id = $stmt->insert_id;

// Tạo thư mục uploads/truyện
$folder = "../uploads/story/" . $story_id;
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

echo json_encode([
    "status" => true,
    "story_id" => $story_id,
    "message" => $is_admin ? "Admin đăng → truyện duyệt tự động" : "Đã gửi duyệt"
]);
