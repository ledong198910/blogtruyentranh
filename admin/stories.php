<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Check admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /blogtruyen/auth/login.php');
    exit;
}

$info = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$totalStmt = $pdo->query("SELECT COUNT(*) FROM stories");
$total = (int)$totalStmt->fetchColumn();
$pages = max(1, ceil($total / $perPage));

// Lấy danh sách truyện
$stmt = $pdo->prepare("
    SELECT s.id, s.title, s.cover_image, s.status, s.created_at, u.username AS owner
    FROM stories s
    LEFT JOIN users u ON s.user_id = u.id
    ORDER BY s.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$stories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Chuẩn hóa status
function renderStatus($status) {
    switch ($status) {
        case "pending":
            return "<span class='status pending'>Pending</span>";
        case "approved":
            return "<span class='status approved'>Approved</span>";
        case "rejected":
            return "<span class='status rejected'>Rejected</span>";
        default:
            return "<span class='status unknown'>Unknown</span>";
    }
}

// Chuẩn hóa đường dẫn ảnh
function renderCover($cover) {
    if (!$cover) return "<span style='color:#888;font-size:12px'>No cover</span>";

    // Nếu cover có chứa thư mục, bỏ phần uploads/covers/ đi (sanitize)
    $filename = basename($cover);

    $url = "/blogtruyen/uploads/covers/" . $filename;

    return "<img src='$url' class='cover'>";
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Admin — Quản lý truyện</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f0f2f5;
}
.topbar {
    background: #1e1e2f;
    padding: 14px 20px;
    color: #fff;
    font-size: 20px;
    font-weight: bold;
}
.container {
    max-width: 1200px;
    margin: 20px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.btn {
    background: #3498db;
    color: #fff;
    padding: 7px 12px;
    text-decoration: none;
    border-radius: 6px;
    margin-right: 5px;
    display: inline-block;
    font-size: 13px;
}
.btn:hover { background: #2980b9; }
.btn-red { background: #e74c3c; }
.btn-red:hover { background: #c0392b; }
.btn-green { background: #2ecc71; }
.btn-green:hover { background: #27ae60; }
.btn-gray { background: #7f8c8d; }
.btn-gray:hover { background: #636e72; }

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
}
th {
    background: #fafafa;
    border-bottom: 2px solid #ddd;
    padding: 12px;
    text-align: left;
    font-weight: bold;
}
td {
    border-bottom: 1px solid #eee;
    padding: 10px;
}

.cover {
    width: 80px;
    height: 110px;
    object-fit: cover;
    border-radius: 6px;
}

/* STATUS BADGES */
.status {
    padding: 5px 10px;
    border-radius: 5px;
    color: #fff;
    font-size: 13px;
    font-weight: bold;
}
.status.pending { background: #f39c12; }
.status.approved { background: #27ae60; }
.status.rejected { background: #e74c3c; }
.status.unknown { background: #7f8c8d; }

.pagination a, .pagination strong {
    padding: 6px 10px;
    margin: 0 4px;
    background: #eee;
    color: #333;
    text-decoration: none;
    border-radius: 4px;
}
.pagination strong {
    background: #3498db;
    color: #fff;
}
</style>
</head>
<body>

<div class="topbar">Admin Panel — Quản lý truyện</div>

<div class="container">

    <div class="actions">
        <a href="dashboard.php" class="btn">← Dashboard</a>
        <a href="story_add.php" class="btn btn-green">+ Tạo truyện mới</a>
    </div>

    <?php if ($info): ?>
        <p style="color:green; font-weight:bold;"><?= htmlspecialchars($info) ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Cover</th>
            <th>Tiêu đề</th>
            <th>Người đăng</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>

        <?php foreach ($stories as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>

            <td><?= renderCover($s['cover_image']) ?></td>

            <td><?= htmlspecialchars($s['title']) ?></td>
            <td><?= htmlspecialchars($s['owner']) ?></td>

            <td><?= renderStatus($s['status']) ?></td>

            <td><?= $s['created_at'] ?></td>

            <td>
                <a href="story_edit.php?id=<?= $s['id'] ?>" class="btn">Sửa</a>
                <a href="chapters.php?story_id=<?= $s['id'] ?>" class="btn btn-gray">Chương</a>

                <a href="/blogtruyen/public/story_view.php?id=<?= $s['id'] ?>" 
                   class="btn btn-green" target="_blank">Xem</a>

                <a href="story_delete.php?id=<?= $s['id'] ?>" 
                   class="btn btn-red" 
                   onclick="return confirm('Xóa truyện này?');">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($pages > 1): ?>
        <div class="pagination" style="margin-top:20px;">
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
