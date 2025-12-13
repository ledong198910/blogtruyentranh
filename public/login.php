<?php
session_start();


// --------------------
// include DB
// --------------------
$maybeDbPaths = [
    __DIR__ . '/../config/db.php',
    __DIR__ . '/../includes/db.php',
    __DIR__ . '/config/db.php',
    __DIR__ . '/includes/db.php'
];

$got = false;
foreach ($maybeDbPaths as $p) {
    if (file_exists($p)) {
        require_once $p;
        $got = true;
        break;
    }
}
if (!$got) {
    die("Không tìm thấy file config/db.php");
}

$message = "";

// --------------------
// Xử lý đăng nhập
// --------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === "" || $password === "") {
        $message = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([":username" => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $message = "Sai username hoặc mật khẩu.";
        } else {
            if (password_verify($password, $user["password"])) {

                $_SESSION["user"] = [
                    "id" => $user["id"],
                    "username" => $user["username"],
                    "email" => $user["email"],
                    "role" => $user["role"]
                ];

                header("Location: index.php");
                exit;
            } else {
                $message = "Sai username hoặc mật khẩu.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng nhập</title>
<style>
body { background:#0d1117; color:#fff; font-family:Arial; margin:0; padding:20px; }
.container { max-width:400px; margin:auto; background:#161b22; padding:20px; border-radius:8px; }
input { width:100%; padding:10px; margin-top:10px; border-radius:6px; border:none; background:#0c1117; color:#fff; }
button { width:100%; padding:10px; margin-top:15px; background:#238636; color:#fff; border:none; border-radius:6px; cursor:pointer; }
a { color:#58a6ff; text-decoration:none; }
.alert { margin-bottom:10px; background:#4a1616; color:#ffb3b3; padding:10px; border-radius:6px; }
</style>
</head>
<body>

<div class="container">
    <h2>Đăng nhập</h2>

    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Mật khẩu:</label>
        <input type="password" name="password" required>

        <button type="submit">Đăng nhập</button>
    </form>

    <p style="margin-top:15px;">Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
</div>

</body>
</html>
