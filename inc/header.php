<?php
// /inc/header.php
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?= $title ?? "Blog Truyện" ?></title>
<style>
body {
    background: #0d1117;
    color: #eef3ff;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}
header {
    background: #161b22;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
}
header a {
    color: #58a6ff;
    text-decoration: none;
    margin-left: 15px;
}
nav a {
    font-weight: bold;
}
.container {
    max-width: 900px;
    margin: auto;
    padding: 20px;
}
</style>
</head>
<body>

<header>
    <nav>
        <a href="/blogtruyen/public/index.php">Trang chủ</a>
        <a href="/blogtruyen/public/story_add.php">Đăng truyện</a>
    </nav>

    <div>
        <?php if (isset($_SESSION["user"])): ?>
            Xin chào, <?= e($_SESSION["user"]["username"]) ?> |
            <a href="/blogtruyen/public/logout.php">Thoát</a>
        <?php else: ?>
            <a href="/blogtruyen/public/login.php">Đăng nhập</a>
        <?php endif; ?>
    </div>
</header>

<div class="container">
