<?php
session_start();
$msg = "";

if (isset($_SESSION["auth_error"])) {
    $msg = $_SESSION["auth_error"];
    unset($_SESSION["auth_error"]);
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng ký</title>
<link rel="stylesheet" href="./assets/css/auth.css">
</head>
<body>

<div class="auth-container">
    <h2>Đăng ký</h2>

    <?php if ($msg): ?>
        <div class="error-box"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="auth_register.php">
        <label>Họ tên:</label>
        <input type="text" name="fullname" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Mật khẩu:</label>
        <input type="password" name="password" required>

        <button type="submit">Tạo tài khoản</button>

        <p class="switch">
            Đã có tài khoản?
            <a href="login.php">Đăng nhập</a>
        </p>
    </form>
</div>

</body>
</html>
