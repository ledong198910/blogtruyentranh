<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /blogtruyen/auth/login.php');
    exit;
}

// Thống kê
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalStories = $pdo->query("SELECT COUNT(*) FROM stories")->fetchColumn();
$totalChapters = $pdo->query("SELECT COUNT(*) FROM chapters")->fetchColumn();
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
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

.cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.card {
    flex: 1;
    min-width: 250px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: 0.25s;
}

.card:hover {
    transform: translateY(-4px);
}

.card h2 {
    margin: 0;
    font-size: 26px;
    color: #333;
}

.card p {
    margin-top: 10px;
    font-size: 18px;
    color: #666;
}

.menu {
    margin-top: 40px;
}

.menu a {
    display: inline-block;
    margin: 10px 12px 0 0;
    padding: 10px 16px;
    background: #3498db;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.25s;
}

.menu a:hover {
    background: #2980b9;
}

.logout {
    background: #e74c3c !important;
}
.logout:hover {
    background: #c0392b !important;
}
</style>
</head>
<body>

<div class="topbar">
    Admin Dashboard
</div>

<div class="container">

    <div class="cards">
        <div class="card">
            <h2><?= $totalUsers ?></h2>
            <p>Tổng người dùng</p>
        </div>

        <div class="card">
            <h2><?= $totalStories ?></h2>
            <p>Tổng số truyện</p>
        </div>

        <div class="card">
            <h2><?= $totalChapters ?></h2>
            <p>Tổng số chương</p>
        </div>
    </div>

    <div class="menu">
        <a href="stories.php">📘 Quản lý truyện</a>
        <a href="chapters_all.php">📄 Quản lý chương</a>
        <a href="users.php">👤 Quản lý người dùng</a>
        <a href="/blogtruyen/auth/logout.php" class="logout">🚪 Đăng xuất</a>
    </div>

</div>

</body>
</html>
