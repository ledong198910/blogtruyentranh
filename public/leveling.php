<?php
session_start();
require_once __DIR__ . '/../config/db.php'; // PDO $pdo

$userId = $_SESSION['user']['id'] ?? 0;
if (!$userId) {
    die("Bạn chưa đăng nhập!");
}

// Lấy thông tin level hiện tại
$stmt = $pdo->prepare("SELECT * FROM user_levels WHERE user_id = ?");
$stmt->execute([$userId]);
$levelData = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu chưa có record → tạo mặc định
if (!$levelData) {
    $stmt = $pdo->prepare("INSERT INTO user_levels (user_id, system_type, level, exp) VALUES (?, 'None', 1, 0)");
    $stmt->execute([$userId]);
    $levelData = [
        'system_type' => 'None',
        'level' => 1,
        'exp' => 0
    ];
}

// Xử lý submit đổi hệ tu luyện
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['system_type'])) {
    $newSystem = $_POST['system_type'];
    $allowed = ['None','Tu tiên','Game','Ma Vương','Pháp sư','Tinh không'];
    if (in_array($newSystem, $allowed)) {
        $stmt = $pdo->prepare("UPDATE user_levels SET system_type = ? WHERE user_id = ?");
        $stmt->execute([$newSystem, $userId]);
        $levelData['system_type'] = $newSystem;
        $levelData['level'] = 1;
        $msg = "✅ Bạn đã đổi hệ tu luyện thành <b>$newSystem</b>!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Leveling - Hệ Tu Luyện</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #0d1117;
    color: #fff;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 800px;
    margin: 40px auto;
    padding: 20px;
}
.card {
    background: #161b22;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    margin-bottom: 20px;
}
.card h2 {
    margin: 0 0 10px;
    color: #58a6ff;
}
.card .level {
    font-size: 24px;
    font-weight: bold;
    margin: 10px 0;
}
.card .exp {
    font-size: 14px;
    color: #aaa;
    margin-bottom: 15px;
}
select {
    padding: 8px 12px;
    border-radius: 6px;
    border: none;
    font-size: 16px;
    margin-right: 10px;
}
button {
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    background: #2ecc71;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
}
button:hover {
    background: #27ae60;
}
.msg {
    margin-bottom: 20px;
    font-weight: bold;
    color: #0ff;
    text-align: center;
}
</style>
</head>
<body>
<div class="container">

    <?php if ($msg): ?>
        <div class="msg"><?= $msg ?></div>
    <?php endif; ?>

    <div class="card">
    <h2>Hệ tu luyện hiện tại: <?= htmlspecialchars($levelData['system_type']) ?></h2>
    <div class="level">Cấp độ: <?= $levelData['level'] ?></div>
    <div class="exp">EXP hiện tại: <?= $levelData['exp'] ?></div>

    <form method="post" style="margin-bottom: 15px;">
        <label for="system_type">Đổi hệ tu luyện:</label>
        <select name="system_type" id="system_type">
            <?php
            $systems = ['None','Tu tiên','Game','Ma Vương','Pháp sư','Tinh không'];
            foreach($systems as $sys) {
                $selected = $levelData['system_type']==$sys?'selected':'';
                echo "<option value=\"$sys\" $selected>$sys</option>";
            }
            ?>
        </select>
        <button type="submit">Cập nhật</button>
    </form>

    <a href="/blogtruyen/public/index.php" 
       style="display:inline-block; padding:8px 15px; background:#3498db; color:#fff; border-radius:6px; text-decoration:none; font-weight:bold;">
       Quay về trang chủ
    </a>
</div>


</div>
</body>
</html>
