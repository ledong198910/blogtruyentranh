<?php
// public/story_view.php
require_once __DIR__ . '/../includes/db.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT s.*, u.username
    FROM stories s
    LEFT JOIN users u ON u.id = s.user_id
    WHERE s.id = ?
");
$stmt->execute([$id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$story) {
    die("Truyện không tồn tại.");
}

$chapters = $pdo->prepare("
    SELECT id, title, chapter_number
    FROM chapters
    WHERE story_id = ?
    ORDER BY chapter_number ASC
");
$chapters->execute([$id]);
$chapList = $chapters->fetchAll(PDO::FETCH_ASSOC);

// cover
$cover = $story["cover_image"]
        ? "/blogtruyen/uploads/covers/" . $story["cover_image"]
        : "";
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title><?= htmlspecialchars($story['title']) ?></title>
<style>
body {
    font-family: Arial;
    max-width: 900px;
    margin: auto;
    padding: 20px;
}
.cover {
    width: 240px;
    height: 330px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 12px;
}
.chapter-item { margin: 6px 0; }
</style>
</head>
<body>

<h1><?= htmlspecialchars($story['title']) ?></h1>

<?php if ($cover): ?>
    <img src="<?= $cover ?>" class="cover">
<?php endif; ?>

<p><strong>Tác giả đăng:</strong> <?= htmlspecialchars($story['username']) ?></p>

<p><strong>Mô tả:</strong><br>
<?= nl2br(htmlspecialchars($story['description'])) ?></p>

<h2>Danh sách chương</h2>
<ul>
<?php foreach ($chapList as $c): ?>
    <li class="chapter-item">
        <a href="chapter.php?id=<?= $c['id'] ?>">
            Chương <?= $c['chapter_number'] ?> — <?= htmlspecialchars($c['title']) ?>
        </a>
    </li>
<?php endforeach; ?>
</ul>

</body>
</html>
