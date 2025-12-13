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
.history-table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    color: #fff;
}
.history-table th, .history-table td {
    padding: 12px;
    border-bottom: 1px solid #333;
}
.history-table th {
    background: #0d6efd;
    text-align: left;
}
.history-table tr:hover {
    background: #1e1e2f;
}
.btn-read {
    padding: 5px 10px;
    background: #198754;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}
.btn-read:hover {
    background: #157347;
}
</style>

<div class="container" style="max-width:1000px;margin:30px auto;color:#fff;">
    <h2>🕒 Lịch sử đọc truyện</h2>
    <p>User: <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></p>

<?php
$sql = "SELECT rh.*, s.title AS story_title, c.title AS chapter_title
        FROM reading_history rh
        LEFT JOIN stories s ON rh.story_id = s.id
        LEFT JOIN chapters c ON rh.chapter_id = c.id
        WHERE rh.user_id = ?
        ORDER BY rh.last_read_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$history) {
    echo "<p>⚠ Bạn chưa đọc truyện nào gần đây.</p></div>";
    exit;
}
?>

    <table class="history-table">
        <thead>
            <tr>
                <th>Truyện</th>
                <th>Chương cuối</th>
                <th>Thời gian đọc</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($history as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['story_title'] ?? 'Đã xóa') ?></td>
                <td><?= htmlspecialchars($row['chapter_title'] ?? 'Đang cập nhật') ?></td>
                <td><?= date("d/m/Y H:i", strtotime($row['last_read_at'])) ?></td>
                <td>
                    <a class="btn-read" href="/blogtruyen/public/chapter.php?id=<?= $row['chapter_id'] ?>">
                        📖 Đọc tiếp
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
