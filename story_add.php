<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Nếu chưa đăng nhập → chặn
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Xử lý khi submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $content = trim($_POST["content"]);
    $user_id = $_SESSION["user"]["id"];

    // Nếu là admin → publish, nếu user → pending
    $status = ($_SESSION["user"]["role"] === "admin") ? "published" : "pending";

    // Upload ảnh bìa
    $cover_path = "uploads/default.jpg";

    if (!empty($_FILES["cover"]["name"])) {
        $fileName = time() . "_" . basename($_FILES["cover"]["name"]);
        $targetDir = __DIR__ . "/uploads/";
        $targetFile = $targetDir . $fileName;

        // Tạo thư mục nếu chưa có
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (move_uploaded_file($_FILES["cover"]["tmp_name"], $targetFile)) {
            $cover_path = "uploads/" . $fileName;
        }
    }

    // Insert vào database
    $stmt = $pdo->prepare("
        INSERT INTO stories (user_id, title, description, content, cover_image, status)
        VALUES (:user_id, :title, :description, :content, :cover_image, :status)
    ");

    $stmt->execute([
        ":user_id" => $user_id,
        ":title" => $title,
        ":description" => $description,
        ":content" => $content,
        ":cover_image" => $cover_path,
        ":status" => $status
    ]);

    // Thông báo
    if ($status === "pending") {
        $message = "🎉 Truyện đã gửi và đang chờ duyệt!";
    } else {
        $message = "🎉 Truyện đã đăng thành công!";
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng truyện</title>

<style>
body {
    background: #0d1117;
    color: #fff;
    font-family: Arial;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 700px;
    margin: auto;
    background: #161b22;
    padding: 20px;
    border-radius: 10px;
}
input, textarea {
    width: 100%;
    padding: 10px;
    margin: 8px 0 16px;
    border-radius: 5px;
    border: none;
}
button {
    background: #238636;
    padding: 12px 18px;
    border: none;
    color: #fff;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #2ea043;
}
.message {
    padding: 10px;
    background: #238636;
    margin-bottom: 15px;
    border-radius: 6px;
}
</style>

</head>
<body>

<?php include __DIR__ . '/header.php'; ?>

<div class="container">
    <h2>📝 Đăng truyện</h2>

    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        
        <label>Tiêu đề:</label>
        <input type="text" name="title" required>

        <label>Mô tả:</label>
        <textarea name="description" rows="3"></textarea>

        <label>Nội dung:</label>
        <textarea name="content" rows="8"></textarea>

        <label>Ảnh bìa (cover):</label>
        <input type="file" name="cover" accept="image/*">

        <button type="submit">Đăng truyện</button>
    </form>
</div>

</body>
</html>
