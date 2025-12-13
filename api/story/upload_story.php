<?php
header("Content-Type: application/json");
session_start();
require_once "../config.php";

// CHECK LOGIN
if (!isset($_SESSION["user"]["id"])) {
    echo json_encode(["status" => "error", "message" => "Bạn chưa đăng nhập"]);
    exit;
}

$user_id = $_SESSION["user"]["id"];
$user_role = $_SESSION["user"]["role"] ?? "member";

// INPUT
$title       = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$cover       = trim($_POST["cover"] ?? "");

// VALIDATION
if ($title === "" || $description === "") {
    echo json_encode(["status" => "error", "message" => "Thiếu tiêu đề hoặc mô tả"]);
    exit;
}

// ⚡ QUY TẮC TỰ ĐỘNG DUYỆT
if ($user_role === "admin") {
    $status = "approved";  // tự duyệt
    $published = 1;        // hiển thị ngoài trang chủ
} else {
    $status = "pending";   // chờ duyệt
    $published = 0;
}

// INSERT INTO DATABASE
$sql = "INSERT INTO stories (title, description, cover_image, user_id, status, published, created_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssissi", $title, $description, $cover, $user_id, $status, $published);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Đăng truyện thành công"]);
} else {
    echo json_encode(["status" => "error", "message" => "Lỗi database!"]);
}
?>
