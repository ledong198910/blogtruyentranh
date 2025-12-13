<?php
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

$fullname = trim($_POST["fullname"]);
$email    = trim($_POST["email"]);
$password = trim($_POST["password"]);

if ($fullname === "" || $email === "" || $password === "") {
    $_SESSION["auth_error"] = "Vui lòng nhập đầy đủ thông tin!";
    header("Location: register.php");
    exit;
}

// Kiểm tra email đã tồn tại chưa
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    $_SESSION["auth_error"] = "Email đã được sử dụng!";
    header("Location: register.php");
    exit;
}

// Hash mật khẩu
$hash = password_hash($password, PASSWORD_BCRYPT);

// Lưu user
$stmt = $pdo->prepare("INSERT INTO users(fullname, email, password) VALUES (?, ?, ?)");
$stmt->execute([$fullname, $email, $hash]);

// Đăng ký xong → tự động đăng nhập
$_SESSION["user"] = [
    "id" => $pdo->lastInsertId(),
    "fullname" => $fullname,
    "email" => $email
];

// Chuyển về trang chủ
header("Location: index.php");
exit;
