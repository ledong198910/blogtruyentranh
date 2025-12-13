<?php
require_once "config.php";

$story_id = intval($_GET["id"] ?? 0);

$sql = "SELECT title FROM stories WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $story_id);
$stmt->execute();
$story = $stmt->get_result()->fetch_assoc();

$sql = "SELECT id, title, created_at 
        FROM chapters 
        WHERE story_id = ?
        ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $story_id);
$stmt->execute();
$chapters = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title><?= $story["title"] ?> – Danh sách chương</title>
</head>
<body>
<h1><?= $story["title"] ?></h1>

<ul>
<?php foreach ($chapters as $c): ?>
    <li>
        <a href="chapter_view.php?id=<?= $c['id'] ?>">
            <?= $c["title"] ?>
        </a>
    </li>
<?php endforeach; ?>
</ul>

</body>
</html>
