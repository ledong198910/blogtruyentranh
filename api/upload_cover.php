<?php
// api/upload_cover.php
header("Content-Type: application/json");

// Thư mục lưu: ../uploads/story/ (từ api/)
$uploadDir = realpath(__DIR__ . "/../") . "/uploads/story/";

// Tạo thư mục nếu chưa tồn tại
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
        echo json_encode(["status"=>"error","message"=>"Không thể tạo thư mục uploads."]);
        exit;
    }
}

if (!isset($_FILES['cover'])) {
    echo json_encode(["status"=>"error","message"=>"Không có file cover được gửi lên"]);
    exit;
}

$f = $_FILES['cover'];
if ($f['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(["status"=>"error","message"=>"Lỗi upload: " . $f['error']]);
    exit;
}

$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
$allow = ['jpg','jpeg','png','gif','webp'];
if (!in_array($ext, $allow)) {
    echo json_encode(["status"=>"error","message"=>"Định dạng file không hợp lệ"]);
    exit;
}

$newName = time() . "_" . bin2hex(random_bytes(5)) . "." . $ext;
$target = $uploadDir . $newName;

if (!move_uploaded_file($f['tmp_name'], $target)) {
    echo json_encode(["status"=>"error","message"=>"Không thể di chuyển file lên server"]);
    exit;
}

// Trả về đường dẫn lưu trong DB: uploads/story/<file>
echo json_encode([
    "status"=>"success",
    "cover"=>"uploads/story/" . $newName,
    "url"=> "/blogtruyen/uploads/story/" . $newName
]);
