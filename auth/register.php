<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username == '' || $email == '' || $password == '') {
    die("Thiếu thông tin!");
}

// check username tồn tại chưa
$check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$check->execute([$username]);
if ($check->fetch()) {
    die("Username đã tồn tại!");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, created_at) VALUES (?, ?, ?, 'user', NOW())");
$stmt->execute([$username, $email, $hash]);

// tự động đăng nhập luôn
$_SESSION['user'] = [
    'id' => $pdo->lastInsertId(),
    'username' => $username,
    'role' => 'user'
];

header("Location: /blogtruyen/public/index.php");
exit;
