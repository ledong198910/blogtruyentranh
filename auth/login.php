<?php
session_start();
require_once __DIR__ . '/../inc/db.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Sai tài khoản hoặc mật khẩu!");
}

if (!password_verify($password, $user['password'])) {
    die("Sai tài khoản hoặc mật khẩu!");
}

$_SESSION['user'] = [
    'id' => $user['id'],
    'username' => $user['username'],
    'role' => $user['role']
];

header("Location: /blogtruyen/public/index.php");
exit;
