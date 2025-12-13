<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/header.php';

$story_id = intval($_GET['story_id'] ?? 0);
if ($story_id <= 0) {
    die("Truyện không hợp lệ.");
}

// Lấy thông tin truyện
$stmt = $pdo->prepare("SELECT * FROM stories WHERE id = ?");
$stmt->execute([$story_id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$story) {
    die("Truyện không tồn tại.");
}

// Lấy danh sách chương theo thứ tự chapter_number
$stmt = $pdo->prepare("SELECT * FROM chapters WHERE story_id = ? ORDER BY chapter_number ASC");
$stmt->execute([$story_id]);
$chapters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div style="max-width:900px;margin:30px auto;color:#fff;">
    <h2><?= htmlspecialchars($story['title']) ?></h2>

    <?php if (empty($chapters)): ?>
        <p>Chưa có chương nào.</p>
    <?php else: ?>
        <?php foreach ($chapters as $ch): ?>
            <div style="margin-bottom:40px;padding:15px;background:#161b22;border-radius:10px;">
                <h3>Chương <?= htmlspecialchars($ch['chapter_number']) ?>: <?= htmlspecialchars($ch['title']) ?></h3>
                
                <?php
                    // content là JSON danh sách ảnh
                    $images = json_decode($ch['content'], true);
                    if ($images && is_array($images)):
                        foreach ($images as $img):
                ?>
                    <img src="/blogtruyen/<?= htmlspecialchars($img) ?>" style="width:100%;max-width:700px;margin-bottom:10px;border-radius:6px;">
                <?php
                        endforeach;
                    else:
                        echo "<p>Nội dung chương trống.</p>";
                    endif;
                ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
