<?php
if (session_status() == PHP_SESSION_NONE) session_start();

// Check admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /blogtruyen/auth/login.php");
    exit;
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Admin Panel</title>
<style>
body { font-family: Arial, sans-serif; margin:0; background:#f0f2f5; }
.topbar { background:#1e1e2f; color:#fff; padding:14px 20px; font-size:20px; font-weight:bold; }
.container { max-width:1200px; margin:20px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
</style>
</head>
<body>
<div class="topbar">Admin Panel</div>
<div class="container">
