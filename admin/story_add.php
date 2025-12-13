<?php
session_start();

// =========================
//  KẾT NỐI DATABASE (MySQL)
// =========================
$DB_HOST = 'localhost';
$DB_NAME = 'blogtruyen';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Database error: ' . $e->getMessage());
}

// =========================
//  CHECK LOGIN
// =========================
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
    header("Location: /blogtruyen/auth/login.php");
    exit;
}

$err = "";
$success = "";

// =========================
//  HANDLE FORM SUBMIT
// =========================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" || $content === "") {
        $err = "Vui lòng nhập tiêu đề và nội dung.";
    } elseif (!isset($_FILES["cover"])) {
        $err = "Thiếu ảnh bìa.";
    } else {

        // --- Upload file ---
        $file = $_FILES["cover"];
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif", "webp"];

        if (!in_array($ext, $allowed)) {
            $err = "Định dạng ảnh không hợp lệ.";
        } else {

            // Tạo filename mới
            $newName = "cover_" . time() . "_" . rand(1000, 9999) . "." . $ext;

            $uploadDir = __DIR__ . "/../uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fullPath = $uploadDir . $newName;

            if (move_uploaded_file($file["tmp_name"], $fullPath)) {

                // Lưu vào DB
                $stmt = $pdo->prepare("
                    INSERT INTO stories (title, content, cover_image, user_id, status, created_at)
                    VALUES (?, ?, ?, ?, 'published', NOW())
                ");

                $stmt->execute([
                    $title,
                    $content,
                    "uploads/" . $newName,   // đường dẫn để frontend truy cập
                    $_SESSION["user"]["id"]
                ]);

                $success = "Đăng truyện thành công!";
            } else {
                $err = "Không thể upload ảnh.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng Truyện Mới</title>
<style>
body { background:#0c1117; color:#eef3ff; font-family:Arial, sans-serif; padding:20px; margin:0; }
.container { max-width:700px; margin:auto; background:#141a22; padding:20px; border-radius:10px; }
input, textarea {
    width:100%; padding:10px; margin:10px 0;
    border-radius:6px; border:1px solid #333;
    background:#0c1117; color:#eef3ff;
}
button { padding:10px 18px; background:#4c8bf5; border:none; border-radius:6px; color:white; cursor:pointer; }
a { color:#79a6ff; text-decoration:none; }
.notice { padding:10px; border-radius:6px; margin-bottom:10px; }
.err { background:#331212; color:#ff9f9f; }
.success { background:#0f3320; color:#9affd1; }
</style>
</head>
<body>

<div class="container">
    <h2>📘 Đăng Truyện Mới</h2>
    <p><a href="stories.php">← Quay lại danh sách</a></p>

    <?php if ($err): ?>
        <div class="notice err"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="notice success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Tiêu đề</label>
        <input type="text" name="title" required>

        <label>Ảnh bìa</label>
        <input type="file" name="cover" accept="image/*" required>

        <label>Nội dung truyện</label>
        <textarea name="content" rows="8" required></textarea>

        <button type="submit">Đăng Truyện</button>
    </form>
</div>

</body>
</html>
