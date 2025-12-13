<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /blogtruyen/public/login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/header.php';

$user_id = $_SESSION['user']['id'];
?>

<style>
.follow-table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    color: #fff;
}
.follow-table th, .follow-table td {
    padding: 12px;
    border-bottom: 1px solid #333;
}
.follow-table th {
    background: #0d6efd;
    text-align: left;
}
.follow-table tr:hover {
    background: #1e1e2f;
}
/* Action button */
.btn-view {
    padding: 5px 10px;
    background: #198754;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}
.btn-view:hover {
    background: #157347;
}
.btn-unfollow {
    padding: 5px 10px;
    background: #ff4d4d;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}
.btn-unfollow:hover {
    background: #d63b3b;
}
</style>

<div class="container" style="max-width:1000px;margin:30px auto;color:#fff;">
    <h2>⭐ Danh sách theo dõi</h2>
    <p>User: <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></p>

<?php
$sql = "SELECT f.*, s.title, s.status, s.updated_at
        FROM following f
        LEFT JOIN stories s ON f.story_id = s.id
        WHERE f.user_id = ?
        ORDER BY s.updated_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$following = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$following) {
    echo "<p>⚠ Bạn chưa theo dõi truyện nào!</p></div>";
    exit;
}
?>

    <table class="follow-table">
        <thead>
            <tr>
                <th>Truyện</th>
                <th>Trạng thái</th>
                <th>Lần cập nhật mới nhất</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($following as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['title'] ?? 'Đã xóa') ?></td>
                <td><?= htmlspecialchars($row['status'] ?? 'Đang cập nhật') ?></td>
                <td><?= $row['updated_at'] ? date("d/m/Y", strtotime($row['updated_at'])) : 'N/A' ?></td>
                <td>
                    <a class="btn-view" href="/blogtruyen/public/story.php?id=<?= $row['story_id'] ?>">Đọc</a>
                    <a class="btn-unfollow" href="/blogtruyen/public/unfollow.php?story_id=<?= $row['story_id'] ?>"
                       onclick="return confirm('Hủy theo dõi truyện này?');">Bỏ theo dõi</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
