<?php
session_start();
require_once "./db.php";


/* ==========================================
CHECK LOGIN (Chỉ admin hoặc tác giả mới upload)
========================================== */
if (!isset($_SESSION["user"])) {
die("Bạn phải đăng nhập mới được upload chương.");
}
$user_id = $_SESSION["user"]["id"];


/* ==========================================
LẤY DANH SÁCH TRUYỆN CỦA USER
========================================== */
$stmt = $pdo->prepare("SELECT id, title FROM stories WHERE author_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$stories = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ==========================================
XỬ LÝ FORM UPLOAD CHƯƠNG
========================================== */
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$story_id = intval($_POST["story_id"]);
$chapter_number = intval($_POST["chapter_number"]);
$title = trim($_POST["title"]);


// Kiểm tra truyện có phải của user không
$stmt = $pdo->prepare("SELECT id FROM stories WHERE id = ? AND author_id = ?");
$stmt->execute([$story_id, $user_id]);
if ($stmt->rowCount() === 0) {
die("Bạn không có quyền thêm chương cho truyện này.");
}


// Upload nhiều ảnh
if (!empty($_FILES["images"])) {
$files = $_FILES["images"];
$total = count($files["name"]);


$chapter_dir = "./uploads/chapters/{$story_id}_{$chapter_number}";
if (!is_dir($chapter_dir)) {
mkdir($chapter_dir, 0777, true);
}


$image_list = [];


for ($i = 0; $i < $total; $i++) {
if ($files["error"][$i] === 0) {
$ext = pathinfo($files["name"][$i], PATHINFO_EXTENSION);
$safeFilename = "page_" . ($i + 1) . "." . $ext;
$dest = $chapter_dir . "/" . $safeFilename;
move_uploaded_file($files["tmp_name"][$i], $dest);
$image_list[] = "{$story_id}_{$chapter_number}/{$safeFilename}";
}
}


// Lưu vào DB
$stmt = $pdo->prepare("INSERT INTO chapters (story_id, chapter_number, title, content, created_at)
VALUES (?, ?, ?, ?, NOW())");
$stmt->execute([
$story_id,
$chapter_number,
$title,
json_encode($image_list, JSON_UNESCAPED_SLASHES)
]);


$message = "Upload chương thành công!";
}
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Upload Chương</title>
<style>
body { background: #0c1117; color: #fff; font-family: Arial; padding: 20px; }
input, select { padding: 8px; width: 100%; margin: 6px 0; }
button { padding: 10px 15px; background: #00b4ff; border: none; color: #000; font-weight: bold; cursor: pointer; }
</style>
</head>
<body>
<h2>Upload Chương Mới</h2>
<?php if ($message): ?>
<p style="color: #00ff99; font-weight: bold;">✔ <?= $message ?></p>
<?php endif; ?>


<form method="post" enctype="multipart/form-data">
<label>Chọn Truyện:</label>
<select name="story_id" required>
<?php foreach ($stories as $s): ?>
<option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['title']) ?></option>
<?php endforeach; ?>
</select>


<label>Số Chương:</label>
<input type="number" name="chapter_number" required>


<label>Tiêu Đề Chương:</label>
<input type="text" name="title" required>


<label>Upload Ảnh (nhiều file):</label>
<input type="file" name="images[]" multiple required>


<button type="submit">Upload Chương</button>
</form>


</body>
</html>