<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /blogtruyen/public/login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/header.php';

$story_id = intval($_GET['story_id'] ?? 0);
if ($story_id <= 0) {
    die("Truyện không hợp lệ.");
}

// Kiểm tra truyện có tồn tại và thuộc về user
$stmt = $pdo->prepare("SELECT * FROM stories WHERE id = ? AND user_id = ?");
$stmt->execute([$story_id, $_SESSION['user']['id']]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$story) {
    die("Truyện không tồn tại hoặc bạn không có quyền chỉnh sửa.");
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $chapter_number = intval($_POST['chapter_number'] ?? 0);

    if (!$title) $errors[] = "Tiêu đề chương không được để trống.";
    if ($chapter_number <= 0) $errors[] = "Số chương phải là số lớn hơn 0.";
    if (!isset($_FILES['chapter_images']) || empty($_FILES['chapter_images']['name'][0])) {
        $errors[] = "Bạn phải chọn ít nhất 1 ảnh cho chương.";
    }

    // Nếu không có lỗi validate ban đầu
    if (empty($errors)) {
        try {
            // Bắt đầu transaction
            $pdo->beginTransaction();

            // 1) Tạo record chương tạm thời (content = '[]') để lấy chapter_id
            $stmt = $pdo->prepare("INSERT INTO chapters (story_id, title, content, chapter_number, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$story_id, $title, json_encode([], JSON_UNESCAPED_SLASHES), $chapter_number]);
            $chapter_id = $pdo->lastInsertId();

            // 2) Tạo thư mục cho chương
            $uploadBase = __DIR__ . '/../uploads/chapters/';
            $chapterDir = $uploadBase . $chapter_id . '/';
            if (!is_dir($chapterDir)) {
                if (!mkdir($chapterDir, 0777, true)) {
                    throw new Exception("Không tạo được thư mục lưu ảnh.");
                }
            }

            // 3) Xử lý upload từng file
            $uploaded_files = [];
            $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxFileSize = 5 * 1024 * 1024; // 5MB mỗi file (tuỳ chỉnh)

            foreach ($_FILES['chapter_images']['tmp_name'] as $key => $tmp_name) {
                // skip nếu không có file ở vị trí này
                if (empty($tmp_name)) continue;

                $originalName = $_FILES['chapter_images']['name'][$key];
                $error = $_FILES['chapter_images']['error'][$key];
                $size = $_FILES['chapter_images']['size'][$key];

                if ($error !== UPLOAD_ERR_OK) {
                    throw new Exception("Lỗi upload file: {$originalName}");
                }

                if ($size > $maxFileSize) {
                    throw new Exception("File {$originalName} vượt quá giới hạn kích thước ({$maxFileSize} bytes).");
                }

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tmp_name);
                finfo_close($finfo);

                if (!in_array($mime, $allowedMime)) {
                    throw new Exception("File {$originalName} không phải ảnh hợp lệ.");
                }

                // đặt tên an toàn: {timestamp}_{index}_{cleanname}
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $safeBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
                $newName = time() . '_' . $key . '_' . $safeBase . '.' . $ext;
                $targetFile = $chapterDir . $newName;

                if (!move_uploaded_file($tmp_name, $targetFile)) {
                    throw new Exception("Không thể di chuyển file {$originalName}.");
                }

                // Lưu đường dẫn tương đối để hiển thị (tương tự folder public)
                $uploaded_files[] = 'uploads/chapters/' . $chapter_id . '/' . $newName;
            }

            if (empty($uploaded_files)) {
                throw new Exception("Không có file nào được upload thành công.");
            }

            // 4) Cập nhật lại bản ghi chapter với content JSON chứa mảng ảnh
            $images_json = json_encode($uploaded_files, JSON_UNESCAPED_SLASHES);
            $stmt = $pdo->prepare("UPDATE chapters SET content = ? WHERE id = ?");
            $stmt->execute([$images_json, $chapter_id]);

            // Commit transaction
            $pdo->commit();

            $_SESSION['flash'] = "Thêm chương mới thành công!";
            header("Location: /blogtruyen/public/my_stories.php");
            exit;
        } catch (Exception $e) {
            // rollback và xóa file nếu đã di chuyển 1 phần
            $pdo->rollBack();
            // cố gắng xóa các file đã upload (nếu có)
            if (!empty($uploaded_files)) {
                foreach ($uploaded_files as $p) {
                    $full = __DIR__ . '/../' . $p;
                    if (file_exists($full)) @unlink($full);
                }
            }
            // cũng có thể xóa thư mục rỗng
            if (isset($chapterDir) && is_dir($chapterDir)) {
                @rmdir($chapterDir);
            }

            $errors[] = "Có lỗi khi thêm chương: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width:700px;margin:50px auto;background:#161b22;padding:25px;border-radius:10px;color:#fff;">
    <h2>Thêm chương mới cho: <?= htmlspecialchars($story['title']) ?></h2>

    <?php if ($errors): ?>
        <div style="background:#c53030;padding:10px;border-radius:6px;margin-bottom:15px;">
            <?php foreach ($errors as $err) echo htmlspecialchars($err) . "<br>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Tiêu đề chương:</label><br>
        <input type="text" name="title" value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>" style="width:100%;padding:8px;margin-bottom:10px;background:#0d1117;border:1px solid #30363d;color:#fff;border-radius:6px;" required>

        <label>Hình ảnh chương:</label><br>
        <input type="file" name="chapter_images[]" multiple accept="image/*" required style="margin-bottom:10px;">

        <label>Số chương:</label><br>
        <input type="number" name="chapter_number" value="<?= isset($_POST['chapter_number']) ? intval($_POST['chapter_number']) : '' ?>" style="width:100%;padding:8px;margin-bottom:10px;background:#0d1117;border:1px solid #30363d;color:#fff;border-radius:6px;" required>

        <button type="submit" style="padding:10px 20px;background:#0dcaf0;color:#000;border:none;border-radius:6px;font-weight:bold;">
            💾 Thêm chương
        </button>
    </form>
</div>
