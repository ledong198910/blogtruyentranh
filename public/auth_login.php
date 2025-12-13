<?php
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email    = trim($_POST["email"]);
$password = trim($_POST["password"]);

if ($email === "" || $password === "") {
    $_SESSION["auth_error"] = "Vui lòng nhập đầy đủ thông tin!";
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, fullname, email, password FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $_SESSION["auth_error"] = "Sai email hoặc mật khẩu!";
    header("Location: login.php");
    exit;
}

// Kiểm tra mật khẩu
if (!password_verify($password, $user["password"])) {
    $_SESSION["auth_error"] = "Sai email hoặc mật khẩu!";
    header("Location: login.php");
    exit;
}

// Đăng nhập OK
$_SESSION["user"] = [
    "id" => $user["id"],
    "fullname" => $user["fullname"],
    "email" => $user["email"]
];

header("Location: index.php");
exit;
