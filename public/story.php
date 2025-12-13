<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_GET['id'])) {
    die("Thiếu ID truyện.");
}

$story_id = intval($_GET['id']);

// Lấy thông tin truyện
$stmt = $pdo->prepare("SELECT id, title, cover_image, description, status, created_at 
                       FROM stories WHERE id = ?");
$stmt->execute([$story_id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$story) {
    die("Truyện không tồn tại.");
}

// Lấy danh sách chương
$chaptersStmt = $pdo->prepare("
    SELECT id, chapter_number, title, created_at
    FROM chapters
    WHERE story_id = ?
    ORDER BY chapter_number ASC
");
$chaptersStmt->execute([$story_id]);
$chapters = $chaptersStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($story['title']) ?></title>
<style>
body { background:#0d1117; color:#fff; margin:0; font-family:Arial; }
.container { max-width:900px; margin:20px auto; padding:20px; background:#161b22; border-radius:10px; }
.cover { float:left; width:200px; height:280px; object-fit:cover; border-radius:8px; margin-right:20px; }
.title { font-size:28px; font-weight:bold; }
.desc { white-space:pre-line; margin-top:12px; font-size:15px; color:#ddd; }
h2 { margin-top:40px; }
.chapter-list a { color:#58a6ff; text-decoration:none; }
.chapter-list a:hover { text-decoration:underline; }
.chapter-item { padding:8px 0; border-bottom:1px solid #333; }
</style>
</head>

<body>

<div class="container">

    <img src="/blogtruyen/<?= htmlspecialchars($story['cover_image']) ?>" class="cover">

    <div class="title"><?= htmlspecialchars($story['title']) ?></div>
    <div class="desc"><?= nl2br(htmlspecialchars($story['description'])) ?></div>

    <div style="clear:both;"></div>

    <h2>Danh sách chương</h2>

    <div class="chapter-list">
        <?php foreach ($chapters as $c): ?>
            <div class="chapter-item">
                <a href="chapter.php?id=<?= $c['id'] ?>">
                    Chương <?= $c['chapter_number'] ?> — <?= htmlspecialchars($c['title']) ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>
