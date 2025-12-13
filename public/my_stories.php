<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /blogtruyen/public/login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php'; // đảm bảo $pdo được định nghĩa
require_once __DIR__ . '/header.php';

$user_id = $_SESSION['user']['id'];

// Mặc định an toàn
$stories = [];

try {
    $sql = "SELECT id, title, status, created_at FROM stories WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $stories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $fetchError = "Đã có lỗi khi lấy dữ liệu. Vui lòng thử lại sau.";
}
?>
<style>
.story-container {
    max-width: 1100px;
    margin: 40px auto;
    color: #fff;
    padding: 20px;
}

.section-header {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 10px;
}

.story-table-wrapper {
    background: #1c232c;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 0 12px rgba(0,0,0,0.4);
    border: 1px solid #2e3944;
}

.story-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.story-table th {
    background: #0075ff;
    padding: 12px;
    border: none;
    font-weight: bold;
    text-align: center;
    color: #fff;
}

.story-table td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #2e3944;
}

.story-table td.title-cell {
    text-align: left;
}

.story-table tr:hover {
    background: #24303a;
    transition: 0.25s ease;
}

.badge {
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    display: inline-block;
    margin: 2px;
}

.badge-success {
    background: #28a745;
    color: #fff;
}

.badge-warning {
    background: #ffc107;
    color: #000;
}

.badge-info {
    background: #0dcaf0;
    color: #000;
}

.btn-add {
    display: inline-block;
    background: #0dcaf0;
    padding: 9px 15px;
    border-radius: 10px;
    font-weight: bold;
    color: #000;
    margin-bottom: 12px;
    text-decoration: none;
    transition: .2s;
}
.btn-add:hover {
    background: #5ee1ff;
}

.empty-info {
    text-align: center;
    padding: 30px;
    font-size: 18px;
    color: #b5b5b5;
}
.empty-info i {
    font-size: 52px;
    margin-bottom: 10px;
    display: block;
}
</style>

<div class="story-container">
    <div class="section-header">📚 Truyện đã đăng</div>
    <p>👤 Tác giả: <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></p>

    <a class="btn-add" href="/blogtruyen/public/story_create.php">➕ Đăng truyện mới</a>

    <div class="story-table-wrapper">

    <?php if (!empty($fetchError)): ?>
        <div class="empty-info"><?= htmlspecialchars($fetchError) ?></div>
    <?php elseif (empty($stories)): ?>
        <div class="empty-info">
            <i>📘</i>
            Chưa có truyện nào được đăng — hãy bắt đầu ngay!
        </div>
    <?php else: ?>
        <table class="story-table" aria-describedby="your-stories">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Trạng thái</th>
                    <th>Ngày đăng</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($stories as $story): ?>
                <tr>
                    <td class="title-cell"><?= htmlspecialchars($story['title']) ?></td>
                    <td>
                        <?php
                            $statusClass = 'badge-success';
                            if ($story['status'] === 'pending') $statusClass = 'badge-warning';
                            elseif ($story['status'] === 'rejected') $statusClass = 'badge-warning';
                        ?>
                        <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($story['status'] ?? 'Cập nhật') ?></span>
                    </td>
                    <td><?= htmlspecialchars(date("d/m/Y", strtotime($story['created_at']))) ?></td>
                    <td>
                        <a class="badge badge-success" href="/blogtruyen/public/story.php?id=<?= $story['id'] ?>">Xem</a>
                        <a class="badge badge-warning" href="/blogtruyen/public/story_edit.php?id=<?= $story['id'] ?>">Sửa</a>
                        <a class="badge badge-info" href="/blogtruyen/public/chapter_add.php?story_id=<?= $story['id'] ?>">Thêm chương mới</a>
                        <a class="badge" style="background:#6c757d; color:#fff;" href="/blogtruyen/public/chapters.php?story_id=<?= $story['id'] ?>">Danh sách chương</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    </div>
</div>
