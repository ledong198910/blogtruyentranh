<?php
session_start(); require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') { header('Location: /blogtruyen/auth/login.php'); exit; }
$story_id = intval($_GET['story_id'] ?? 0);
if ($story_id) {
    $chapters = $pdo->prepare("SELECT * FROM chapters WHERE story_id=? ORDER BY chapter_number ASC"); $chapters->execute([$story_id]);
} else {
    $chapters = $pdo->query("SELECT * FROM chapters ORDER BY created_at DESC");
}
$rows = $chapters->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Chapters</title></head><body>
<h2>Chapters</h2>
<p><a href="dashboard.php">Dashboard</a> | <a href="chapter_add.php">Add Chapter</a></p>
<ul>
<?php foreach($rows as $r): ?>
  <li><?= htmlspecialchars($r['chapter_number'].' - '.$r['title']) ?> — <a href="chapter_edit.php?id=<?= $r['id'] ?>">Edit</a></li>
<?php endforeach; ?>
</ul>
</body></html>
