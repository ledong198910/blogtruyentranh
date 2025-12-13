<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /blogtruyen/public/login.php');
    exit;
}
require_once __DIR__ . '/header.php';

$defaultAvatar = '/blogtruyen/public/assets/default_avatar.png';
$userAvatar = $_SESSION['user']['avatar'] ?? $defaultAvatar;
?>

<style>
.settings-section {
    background: #1c232c;
    padding: 25px;
    border-radius: 14px;
    margin-top: 25px;
    border: 1px solid #2d3742;
    box-shadow: 0 0 12px rgba(0,0,0,0.4);
}
.settings-title {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #4fb0ff;
}
.avatar-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #4fb0ff;
    box-shadow: 0 0 10px #4fb0ff75;
    margin-bottom: 15px;
}
.input-field {
    width: 100%;
    padding: 10px;
    background: #212931;
    border: 1px solid #32414d;
    border-radius: 10px;
    color: #fff;
    margin-top: 6px;
    margin-bottom: 14px;
}
.input-field:focus {
    outline: none;
    border-color: #4fb0ff;
    box-shadow: 0 0 7px #4fb0ff80;
}
.btn-main {
    width: 100%;
    background: #4fb0ff;
    border: none;
    padding: 12px;
    border-radius: 10px;
    font-weight: bold;
    color: #000;
    cursor: pointer;
    transition: .2s;
    margin-top: 10px;
}
.btn-main:hover {
    background: #7acaff;
}
.btn-warning-custom {
    background: #ffb74a;
}
.btn-warning-custom:hover {
    background: #ffc870;
}
</style>

<div class="container" style="max-width:850px;margin:30px auto;color:#fff;">
    <h2 style="margin-bottom:15px;">⚙ Cài đặt thông tin cá nhân</h2>
    <p>User: <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></p>

    <!-- Đổi Avatar -->
    <div class="settings-section">
        <div class="settings-title">🖼 Đổi ảnh đại diện</div>

        <img src="<?= htmlspecialchars($userAvatar) ?>" class="avatar-preview" id="preview-avatar" alt="avatar">

        <form action="update_avatar.php" method="POST" enctype="multipart/form-data">
            <label>Chọn ảnh mới:</label>
            <input type="file" name="avatar" class="input-field" accept="image/*" id="avatar-input" required>
            <button type="submit" class="btn-main">Lưu ảnh đại diện</button>
        </form>
    </div>

    <!-- Đổi mật khẩu -->
    <div class="settings-section">
        <div class="settings-title">🔐 Đổi mật khẩu</div>

        <form action="update_password.php" method="POST">
            <label>Mật khẩu hiện tại:</label>
            <input type="password" name="current_password" class="input-field" required>

            <label>Mật khẩu mới:</label>
            <input type="password" name="new_password" class="input-field" minlength="6" required>

            <label>Nhập lại mật khẩu mới:</label>
            <input type="password" name="confirm_password" class="input-field" minlength="6" required>

            <button type="submit" class="btn-main btn-warning-custom">Cập nhật mật khẩu</button>
        </form>
    </div>
</div>

<script>
// Hiển thị ảnh preview khi chọn file
document.getElementById('avatar-input').addEventListener('change', function(e) {
    const preview = document.getElementById('preview-avatar');
    preview.src = URL.createObjectURL(e.target.files[0]);
});
</script>
