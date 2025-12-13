<?php
if (session_status() == PHP_SESSION_NONE)
    session_start();

$defaultAvatar = '/blogtruyen/public/assets/default_avatar.png';
$userAvatar = $_SESSION['user']['avatar'] ?? $defaultAvatar;
if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $userAvatar)) {
    $userAvatar = $defaultAvatar;
}
?>

<header>
    <a href="/blogtruyen/public/index.php" class="logo">
        <div class="logo-icon">📘</div>
        <span>Blog Truyện Tranh</span>
    </a>

    <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" placeholder="Tìm kiếm truyện tranh...">
        <span class="filter">Tất cả ⌄</span>
    </div>

    <div class="nav-icons">
        <span class="nav-icon" title="Làm mới">⟳</span>
        <span class="nav-icon" title="Chế độ tối">🌙</span>
        <span class="nav-icon" title="Thông báo">🔔</span>
    </div>

    <a href="/blogtruyen/public/story_add.php" class="btn-upload">
        ⬆ Đăng Truyện
    </a>

    <?php if (isset($_SESSION['user'])): ?>
        <div class="user-area" onclick="toggleUserMenu()">
            <div class="user-name">
                <?= htmlspecialchars($_SESSION['user']['username']) ?><br>
                <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                    <span class="user-role">ADMIN</span>
                <?php else: ?>
                    <span style="font-size:11px;color:rgba(255,255,255,0.5);">Thành viên</span>
                <?php endif; ?>
            </div>
            <img src="<?= htmlspecialchars($userAvatar) ?>" class="user-avatar" alt="avatar">

            <div class="dropdown" id="userMenu">
                <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                    <a href="/blogtruyen/admin/stories.php">🛠 Quản lý truyện</a>
                <?php endif; ?>
                <a href="/blogtruyen/public/my_stories.php">📖 Truyện đã đăng</a>
                <a href="/blogtruyen/public/reading_history.php">🕒 Lịch sử đọc</a>
                <a href="/blogtruyen/public/following.php">⭐ Theo dõi</a>
                <a href="/blogtruyen/public/user_settings.php">⚙ Cài đặt</a>
                <a href="/blogtruyen/auth/logout.php" style="color:#ff6b6b;">🚪 Đăng xuất</a>
            </div>
        </div>
    <?php else: ?>
        <a href="/blogtruyen/public/login.php"
            style="color: var(--text-secondary); text-decoration: none; font-weight: 600;">Đăng nhập</a>
        <a href="/blogtruyen/public/register.php"
            style="color: var(--accent-purple); text-decoration: none; font-weight: 600;">Đăng ký</a>
    <?php endif; ?>
</header>

<script>
    function toggleUserMenu() {
        let menu = document.getElementById("userMenu");
        if (menu) {
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        }
    }

    document.addEventListener("click", function (e) {
        const userMenu = document.getElementById("userMenu");
        if (userMenu && !e.target.closest(".user-area")) {
            userMenu.style.display = "none";
        }
    });
</script>