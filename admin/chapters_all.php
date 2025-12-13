<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /blogtruyen/auth/login.php');
    exit;
}

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$total = $pdo->query("SELECT COUNT(*) FROM chapters")->fetchColumn();
$pages = max(1, ceil($total / $perPage));

// Fetch chapters
$stmt = $pdo->prepare("
    SELECT c.id, c.chapter_number, c.title, c.created_at,
           s.title AS story_title
    FROM chapters c
    LEFT JOIN stories s ON c.story_id = s.id
    ORDER BY c.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$chapters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Admin — Quản lý chương</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef1f5;
}

.topbar {
    background: #1e1e2f;
    color: #fff;
    padding: 15px 25px;
    font-size: 22px;
    font-weight: bold;
}

.container {
    max-width: 1200px;
    margin: 25px auto;
    padding: 0 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

th {
    background: #fafafa;
    text-align: left;
}

a.btn {
    padding: 6px 10px;
    background: #3498db;
    color: white;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
}

a.btn:hover {
    background: #2980b9;
}

.btn-delete {
    background: #e74c3c !important;
}
.btn-delete:hover {
    background: #c0392b !important;
}

.pagination {
    margin-top: 15px;
}
.pagination a, .pagination strong {
    margin-right: 5px;
    padding: 6px 10px;
    background: white;
    border-radius: 4px;
    text-decoration: none;
}
.pagination strong {
    background: #3498db;
    color: white;
}
</style>
</head>
<body>

<div class="topbar">Quản lý chương</div>

<div class="container">

    <p>
        <a href="dashboard.php" class="btn">← Dashboard</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Thuộc truyện</th>
            <th>Chương</th>
            <th>Tiêu đề</th>
            <th>Tạo lúc</th>
            <th>Hành động</th>
        </tr>

        <?php foreach ($chapters as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['story_title']) ?></td>
            <td>Chapter <?= $c['chapter_number'] ?></td>
            <td><?= htmlspecialchars($c['title']) ?></td>
            <td><?= $c['created_at'] ?></td>
            <td>
                <a class="btn" href="chapter_edit.php?id=<?= $c['id'] ?>">Sửa</a>
                <a class="btn btn-delete" 
                   href="chapter_delete.php?id=<?= $c['id'] ?>"
                   onclick="return confirm('Xóa chương này?')">
                   Xóa
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($pages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php if ($i == $page): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

</div>

</body>
</html>
