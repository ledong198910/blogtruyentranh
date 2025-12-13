<?php
// Kết nối database
require_once __DIR__ . "/includes/db.php";

if (!isset($_GET["id"])) {
    die("Thiếu ID truyện");
}

$story_id = intval($_GET["id"]);

$stmt = $db->prepare("SELECT * FROM stories WHERE id = ?");
$stmt->execute([$story_id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$story) {
    die("Không tìm thấy truyện");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($story["title"]); ?></title>
<style>
    body { font-family: Arial; max-width: 800px; margin: auto; padding: 20px; }
    h1 { color: #333; }
    .chapter { margin-top: 20px; padding: 10px; background: #f5f5f5; border-radius: 5px; }
</style>
</head>
<body>

<h1><?php echo htmlspecialchars($story["title"]); ?></h1>

<p><b>Tác giả:</b> <?php echo htmlspecialchars($story["author"]); ?></p>
<p><b>Ngày đăng:</b> <?php echo $story["created_at"]; ?></p>

<hr>

<div class="chapter">
    <?php echo nl2br(htmlspecialchars($story["content"])); ?>
</div>

</body>
</html>
