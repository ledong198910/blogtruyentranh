<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Check admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /blogtruyen/auth/login.php');
    exit;
}

// Lấy ID user
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("ID không hợp lệ");

// Lấy thông tin user
$stmt = $pdo->prepare("SELECT id, username, email, role, avatar FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) die("Không tìm thấy người dùng");

// Xử lý POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'] ?? 'user';
    $avatar = $user['avatar'];

    // Upload avatar mới nếu có
    if (!empty($_FILES['avatar']['name'])) {

        $file = $_FILES['avatar'];

        if ($file['error'] === 0) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ext, $allowed)) {
                $_SESSION['flash'] = "Avatar phải là JPG, PNG hoặc WEBP.";
                header("Location: user_edit.php?id=$id");
                exit;
            }

            // Tạo thư mục nếu chưa tồn tại
            $uploadDir = __DIR__ . '/../uploads/avatars';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFileName = "user_{$id}_" . time() . "." . $ext;
            $uploadPath = $uploadDir . '/' . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $avatar = "uploads/avatars/" . $newFileName;
            }
        }
    }

    // Cập nhật DB
    $update = $pdo->prepare("UPDATE users SET username=?, email=?, role=?, avatar=? WHERE id=?");
    $update->execute([$username, $email, $role, $avatar, $id]);

    $_SESSION['flash'] = "Cập nhật người dùng thành công!";
    header("Location: users.php");
    exit;
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Sửa người dùng #<?= $user['id'] ?></title>
    <style>
        body { background:#f5f5f5; font-family:Arial; color:#111; margin:0; }
        .topbar { background:#eee; padding:14px 20px; font-size:20px; font-weight:bold; }
        .container { max-width:700px; margin:25px auto; padding:25px; background:#fff; border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        label { font-weight:bold; display:block; margin-top:12px; }
        input[type=text], input[type=email], select {
            width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:6px;
        }
        .btn { background:#3498db; color:#fff; padding:8px 16px; border-radius:6px;
            text-decoration:none; display:inline-block; margin-top:12px; }
        .btn:hover { background:#2980b9; }
        .avatar { width:100px; height:100px; border-radius:50%; object-fit:cover; margin-top:6px; }
        .flash { color:green; font-weight:bold; margin-bottom:12px; }
    </style>
</head>
<body>
<div class="topbar">Sửa người dùng #<?= $user['id'] ?></div>

<div class="container">

    <?php if(!empty($_SESSION['flash'])): ?>
        <div class="flash"><?= $_SESSION['flash'] ?></div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <a href="users.php" class="btn">← Quay lại danh sách</a>

    <form method="post" enctype="multipart/form-data">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Role:</label>
        <select name="role">
            <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        </select>

        <label>Avatar hiện tại:</label><br>
        <?php if($user['avatar']): ?>
            <img src="/blogtruyen/<?= htmlspecialchars($user['avatar']) ?>" class="avatar"><br>
        <?php else: ?>
            <span>Chưa có avatar</span><br>
        <?php endif; ?>

        <label>Đổi avatar:</label>
        <input type="file" name="avatar" accept="image/*">

        <br><br>
        <button class="btn">Cập nhật</button>
    </form>
</div>

</body>
</html>
