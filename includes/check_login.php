<?php
// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra xem user đã đăng nhập chưa
if (!isset($_SESSION["user"]) || empty($_SESSION["user"]["id"])) {
    // Nếu chưa đăng nhập → chuyển về trang đăng nhập
    header("Location: /blogtruyen/public/login.php");
    exit;
}
