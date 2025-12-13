<?php
// public/story_pending.php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

// Kết nối DB
$dbPaths = [
    __DIR__ . '/../config/db.php',
    __DIR__ . '/config/db.php',
    __DIR__ . '/../includes/db.php'
];
foreach ($dbPaths as $p) {
    if (file_exists($p)) { require_once $p; break; }
}

// Lấy ID truyện
$story_id = intval($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM stories WHERE id = ?");
$stmt->execute([$story_id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$story) {
    die("❌ Không tìm thấy truyện.");
}

// Nếu admin → chuyển về trang xem truyện
if ($_SESSION["user"]["role"] === "admin") {
    header("Location: story_view.php?id=" . $story_id);
    exit;
}

?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Truyện đang chờ duyệt</title>
<style>
body { background:#0d1117; color:white; font-family:Arial; padding:20px; }
.box { max-width:700px; margin:auto; background:#161b22; padding:20px; border-radius:10px; }
h1 { margin-top:0; }
a { color:#58a6ff; }
.status { padding:10px; background:#4b3500; border-radius:6px; color:#ffd36a; margin-bottom:15px; }
.cover { margin-top:15px; }
.cover img { max-width:200px; border-radius:6px; }
</style>
</head>
<body>

<div class="box">
    <h1>⏳ Truyện đang chờ duyệt</h1>

    <div class="status">
        Truyện <b><?= htmlspecialchars($story["title"]) ?></b> đã gửi và đang chờ admin duyệt.
    </div>

    <?php if (!empty($story["cover_image"])): ?>
        <?php 
            // FIX CHÍNH XÁC ĐƯỜNG DẪN ẢNH
            $coverUrl = "/blogtruyen/uploads/covers/" . $story["cover_image"];
        ?>
        <div class="cover">
            <img src="<?= htmlspecialchars($coverUrl) ?>" alt="Cover">
        </div>
    <?php endif; ?>

    <p><b>Mô tả:</b><br>
        <?= nl2br(htmlspecialchars($story["description"] ?? '')) ?>
    </p>

    <a href="index.php">← Về trang chủ</a>
</div>

</body>
</html>
