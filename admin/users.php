<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../includes/db.php'; // Kết nối PDO $pdo

// Kiểm tra admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /blogtruyen/public/login.php');
    exit;
}

// Phân trang
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Tổng số user
$total = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$pages = max(1, ceil($total / $perPage));

// Lấy danh sách user
$stmt = $pdo->prepare("
    SELECT id, username, email, role, avatar, created_at
    FROM users
    ORDER BY created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Quản lý người dùng — Admin</title>
<style>
    body {
        background:#fff;
        color:#111;
        font-family:Arial;
        margin:0;
    }
    .container {
        max-width:1200px;
        margin:30px auto;
        background:#161b22;
        padding:20px;
        border-radius:10px;
        box-shadow:0 4px 10px rgba(0,0,0,0.25);
    }
    table {
        width:100%;
        border-collapse:collapse;
    }
    th, td {
        padding:10px;
        border-bottom:1px solid #333;
    }
    th {
        background:#fff;
    }
    tr:hover {
        background:#f0f0f0;
    }
    .avatar {
        width:40px;
        height:40px;
        border-radius:50%;
        object-fit:cover;
        border:2px solid #0ff;
    }
    .btn {
        padding:6px 10px;
        border-radius:5px;
        text-decoration:none;
        font-size:13px;
        margin-right:5px;
        display:inline-block;
        color:#fff;
    }
    .btn-edit { background:#2ecc71; }
    .btn-edit:hover { background:#27ae60; }
    .btn-delete { background:#e74c3c; }
    .btn-delete:hover { background:#c0392b; }
    .pagination { text-align:center; margin-top:20px; }
    .pagination a, .pagination strong {
        padding:6px 10px;
        background:#333;
        margin:0 3px;
        border-radius:4px;
        text-decoration:none;
        color:#fff;
    }
    .pagination strong {
        background:#0ff;
        color:#000;
        font-weight:bold;
    }
</style>
</head>
<body>

<?php require_once __DIR__ . '/../includes/admin_header.php'; ?>

<div class="container">
    <h2>🧑‍💼 Quản lý người dùng</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Avatar</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>

        <?php foreach($users as $u): ?>
            <?php 
                $avatar = $u['avatar'] ?: 'uploads/default/avatar.png';
                if (!file_exists(__DIR__ . '/../public/' . $avatar)) {
                    $avatar = 'uploads/default/avatar.png';
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($u['id']) ?></td>
                <td><img src="/blogtruyen/public/<?= htmlspecialchars($avatar) ?>" class="avatar"></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td><?= htmlspecialchars($u['created_at']) ?></td>
                <td>
                    <a href="user_edit.php?id=<?= $u['id'] ?>" class="btn btn-edit">Sửa</a>
                    <a href="user_delete.php?id=<?= $u['id'] ?>" class="btn btn-delete" onclick="return confirm('Bạn chắc chắn xóa?');">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php for($i=1;$i <= $pages;$i++): ?>
            <?php if($i == $page): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
</div>

</body>
</html>
