<?php
// admin/story_delete.php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: /blogtruyen/auth/login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: stories.php'); exit; }

// fetch story to remove cover and chapters files
$stmt = $pdo->prepare("SELECT cover_image FROM stories WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

// Begin transaction
$pdo->beginTransaction();
try {
    // delete chapter_images files + records
    $q = $pdo->prepare("SELECT id, image_url FROM chapter_images WHERE chapter_id IN (SELECT id FROM chapters WHERE story_id = ?)");
    $q->execute([$id]);
    $imgs = $q->fetchAll(PDO::FETCH_ASSOC);
    foreach ($imgs as $im) {
        $path = __DIR__ . '/../' . $im['image_url'];
        if (file_exists($path)) @unlink($path);
    }
    // delete chapter_images records
    $pdo->prepare("DELETE ci FROM chapter_images ci JOIN chapters c ON ci.chapter_id = c.id WHERE c.story_id = ?")->execute([$id]);
    // delete chapters
    $pdo->prepare("DELETE FROM chapters WHERE story_id = ?")->execute([$id]);
    // delete story record
    $pdo->prepare("DELETE FROM stories WHERE id = ?")->execute([$id]);

    // delete cover file
    if (!empty($story['cover_image'])) {
        $cpath = __DIR__ . '/../' . $story['cover_image'];
        if (file_exists($cpath)) @unlink($cpath);
    }

    $pdo->commit();
    $_SESSION['flash'] = 'Xóa truyện thành công';
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash'] = 'Lỗi khi xóa: ' . $e->getMessage();
}

header('Location: stories.php');
exit;
