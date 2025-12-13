<?php
require_once "config.php";

$id = intval($_GET["id"] ?? 0);

/* Lấy chapter */
$sql = "SELECT c.*, s.title AS story_title
        FROM chapters c
        JOIN stories s ON s.id = c.story_id
        WHERE c.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$chapter = $stmt->get_result()->fetch_assoc();

$story_id = $chapter["story_id"];

/* Previous chapter */
$sql = "SELECT id FROM chapters 
        WHERE story_id = ? AND id < ? 
        ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $story_id, $id);
$stmt->execute();
$prev = $stmt->get_result()->fetch_assoc();

/* Next chapter */
$sql = "SELECT id FROM chapters 
        WHERE story_id = ? AND id > ?
        ORDER BY id ASC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $story_id, $id);
$stmt->execute();
$next = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title><?= $chapter["title"] ?></title>
</head>
<body>

<h1><?= $chapter["title"] ?></h1>

<div class="nav">
    <?php if ($prev): ?>
        <a href="chapter_view.php?id=<?= $prev['id'] ?>">← Chương trước</a>
    <?php endif; ?>

    <a href="chapter_list.php?id=<?= $story_id ?>">Danh sách chương</a>

    <?php if ($next): ?>
        <a href="chapter_view.php?id=<?= $next['id'] ?>">Chương sau →</a>
    <?php endif; ?>
</div>

<div class="content">
    <?= nl2br($chapter["content"]) ?>
</div>

</body>
</html>
