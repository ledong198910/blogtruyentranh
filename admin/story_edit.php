<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Check admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /blogtruyen/auth/login.php");
    exit;
}

// Lấy ID truyện
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID không hợp lệ");
}

// Lấy thông tin truyện
$stmt = $pdo->prepare("SELECT * FROM stories WHERE id = ?");
$stmt->execute([$id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$story) {
    die("Không tìm thấy truyện!");
}

// Nếu submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title  = trim($_POST['title']);
    $status = trim($_POST['status']);

    // Giữ ảnh bìa cũ
    $cover_image = $story['cover_image'];

    // Nếu upload ảnh mới
    if (!empty($_FILES['cover']['name'])) {
        $file = $_FILES['cover'];

        if ($file['error'] === 0) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];

            if (!in_array($ext, $allowed)) {
                $_SESSION['flash'] = "Ảnh bìa phải thuộc kiểu JPG, PNG hoặc WEBP.";
                header("Location: story_edit.php?id=$id");
                exit;
            }

            $newName = "uploads/covers/story_{$id}_" . time() . "." . $ext;
            $target  = __DIR__ . '/../' . $newName;

            // Tạo thư mục nếu chưa có
            if (!is_dir(__DIR__ . '/../uploads/covers')) {
                mkdir(__DIR__ . '/../uploads/covers', 0777, true);
            }

            move_uploaded_file($file['tmp_name'], $target);
            $cover_image = $newName;
        }
    }

    // Cập nhật DB
    $update = $pdo->prepare("
        UPDATE stories SET title = ?, status = ?, cover_image = ? WHERE id = ?
    ");
    $update->execute([$title, $status, $cover_image, $id]);

    $_SESSION['flash'] = "Cập nhật truyện thành công!";
    header("Location: stories.php");
    exit;
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Sửa truyện</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f0f2f5;
}
.topbar {
    background: #1e1e2f;
    color: #fff;
    padding: 14px 20px;
    font-size: 20px;
    font-weight: bold;
}
.container {
    max-width: 700px;
    margin: 25px auto;
    padding: 25px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
}
label { font-weight: bold; }
input[type=text], select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
}
.btn {
    background: #3498db;
    color: #fff;
    padding: 8px 16px;
    text-decoration: none;
    border-radius: 6px;
    display: inline-block;
    margin-right: 8px;
}
.btn:hover { background: #2980b9; }
.btn-green { background: #2ecc71; }
.btn-green:hover { background: #27ae60; }
.cover {
    width: 120px;
    height: 170px;
    object-fit: cover;
    border-radius: 6px;
    background: #ddd;
}
</style>
</head>
<body>

<div class="topbar">Sửa truyện #<?= $story['id'] ?></div>

<div class="container">

    <?php if (!empty($_SESSION['flash'])): ?>
        <p style="color:green;font-weight:bold;"><?= $_SESSION['flash'] ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <a href="stories.php" class="btn">← Quay lại</a>

    <form method="post" enctype="multipart/form-data">

        <label>Tiêu đề truyện:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($story['title']) ?>" required>

        <label>Trạng thái:</label>
        <select name="status">
    <option value="pending"   <?= $story['status']=="pending"?"selected":"" ?>>Pending</option>
    <option value="approved"  <?= $story['status']=="approved"?"selected":"" ?>>Approved</option>
    <option value="rejected"  <?= $story['status']=="rejected"?"selected":"" ?>>Rejected</option>
</select>


       <label>Ảnh bìa hiện tại:</label><br>
<?php
$cover = $story['cover_image'];

// Nếu chỉ có tên file → tự động thêm thư mục
if ($cover && !str_contains($cover, 'uploads/covers/')) {
    $cover = 'uploads/covers/' . $cover;
}
?>
<img src="/blogtruyen/<?= $cover ?>" class="cover">



        <label>Ảnh bìa mới (nếu muốn thay):</label>
        <input type="file" name="cover" accept="image/*">

        <br><br>

        <button class="btn-green">Cập nhật</button>

    </form>

</div>

</body>
</html>
