<?php
session_start();
require_once __DIR__ . '/../config/db.php'; // PDO $pdo

if (!isset($_SESSION['user'])) {
    header('Location: /blogtruyen/public/login.php');
    exit;
}

$userId = $_SESSION['user']['id'];
$flash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];

    if ($file['error'] === 0) {

        $allowedExt = ['jpg','jpeg','png','webp'];
        $maxSize = 2 * 1024 * 1024;

        $fileSize = $file['size'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // --- Check extension
        if (!in_array($fileExt, $allowedExt)) {
            $flash = "Avatar phải là ảnh JPG, PNG hoặc WEBP.";
        }
        // --- Check file size
        elseif ($fileSize > $maxSize) {
            $flash = "Kích thước ảnh không được vượt quá 2MB.";
        }
        else {
            // --- MIME VALIDATION
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);
            $validMime = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($mimeType, $validMime)) {
                $flash = "File không phải là ảnh hợp lệ!";
            } 
            else {

                // Ensure upload folder exists
                $uploadDir = __DIR__ . '/../uploads/avatars';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Generate new safe filename
                $newName = "u{$userId}_" . bin2hex(random_bytes(8)) . '.' . $fileExt;
                $targetPath = $uploadDir . '/' . $newName;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    // Save to DB
                    $dbPath = "uploads/avatars/$newName";
                    $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                    $stmt->execute([$dbPath, $userId]);

                    $_SESSION['user']['avatar'] = $dbPath;
                    $flash = "Cập nhật avatar thành công!";
                } else {
                    $flash = "Không thể lưu file.";
                }
            }
        }
    } else {
        $flash = "Vui lòng chọn file ảnh.";
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Cập nhật Avatar</title>
<style>
body { background:#0d1117; color:#fff; font-family:Arial; margin:0; padding:30px; }
.container { max-width:500px; margin:0 auto; background:#161b22; padding:20px; border-radius:10px; }
input[type=file] { width:100%; padding:10px; margin-bottom:15px; }
button { background:#2ecc71; color:#fff; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; }
button:hover { background:#27ae60; }
.flash { color:#0ff; font-weight:bold; margin-bottom:15px; }
.avatar-preview { width:100px; height:100px; object-fit:cover; border-radius:50%; margin-bottom:15px; border:2px solid #0ff; }
</style>
</head>
<body>

<div class="container">
<h2>🖼 Cập nhật Avatar</h2>

<?php if ($flash): ?>
    <div class="flash"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<?php if (!empty($_SESSION['user']['avatar'])): ?>
    <img src="/blogtruyen/<?= htmlspecialchars($_SESSION['user']['avatar']) ?>" class="avatar-preview">
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="avatar" accept="image/*" required>
    <button type="submit">Cập nhật</button>
</form>

<p style="margin-top:15px;">
    <a href="/blogtruyen/public/index.php" style="color:#0ff;">← Quay về trang chủ</a>
</p>

</div>
</body>
</html>
