<?php
if (session_status() == PHP_SESSION_NONE) session_start();

$defaultAvatar = '/blogtruyen/public/assets/default_avatar.png';
$userAvatar = $_SESSION['user']['avatar'] ?? $defaultAvatar;
if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $userAvatar)) {
    $userAvatar = $defaultAvatar;
}
?>

<style>
header {
    background:#fff;
    padding:10px 25px;
    display:flex;
    align-items:center;
    gap:20px;
    border-bottom:1px solid #eee;
    font-family:Arial;
}

/* Logo thương hiệu */
.logo {
    display:flex;
    align-items:center;
    font-size:20px;
    font-weight:bold;
    color:#111;
    gap:10px;
}
.logo-icon {
    background:#7b5bff;
    padding:8px;
    border-radius:12px;
    color:#fff;
    font-weight:bold;
}

/* Tìm kiếm */
.search-box {
    flex:1;
    display:flex;
    background:#f3f4f6;
    border-radius:25px;
    padding:8px 12px;
    align-items:center;
    gap:10px;
}
.search-box input {
    border:none;
    background:transparent;
    width:100%;
    outline:none;
}
.search-box .filter {
    border-left:1px solid #ccc;
    padding-left:10px;
}

/* Menu icon */
.nav-icons {
    display:flex;
    gap:18px;
    color:#555;
    font-size:18px;
    cursor:pointer;
}
.nav-icons i:hover {
    color:#7b5bff;
}

/* Nút đăng truyện */
.btn-upload {
    background:linear-gradient(90deg,#7b5bff,#5a3aff);
    border:none;
    color:white;
    padding:8px 18px;
    border-radius:18px;
    font-size:14px;
    cursor:pointer;
    font-weight:bold;
}
.btn-upload:hover {
    opacity:.85;
}

/* User login dropdown */
.user-area {
    display:flex;
    align-items:center;
    gap:8px;
    cursor:pointer;
    position:relative;
}
.user-name {
    text-align:right;
    line-height:1.1;
    font-size:12px;
}
.user-role {
    color:#e74c3c;
    font-size:11px;
    font-weight:bold;
}
.user-avatar {
    width:34px;
    height:34px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #ddd;
}

.dropdown {
    position:absolute;
    right:0;
    top:45px;
    background:#fff;
    min-width:180px;
    border-radius:8px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.15);
    display:none;
    z-index:999;
}
.dropdown a {
    padding:10px 14px;
    text-decoration:none;
    color:#333;
    display:block;
    font-size:14px;
}
.dropdown a:hover {
    background:#f2f2f2;
}
</style>

<header>
    <div class="logo">
        <div class="logo-icon">📘</div>
        Blog Truyện Tranh
    </div>

    <div class="search-box">
        🔍 <input type="text" placeholder="Tìm kiếm trên Blog Truyện Tranh...">
        <span class="filter">Tất cả ⌄</span>
    </div>

    <div class="nav-icons">
        ⟳ <span title="Chế độ tối">🌙</span> ⬇
    </div>

    <a href="/blogtruyen/public/story_add.php">
        <button class="btn-upload">⬆ Đăng Truyện</button>
    </a>

    <?php if(isset($_SESSION['user'])): ?>
    <div class="user-area" onclick="toggleUserMenu()">
        <div class="user-name">
            <?= htmlspecialchars($_SESSION['user']['username']) ?><br>
            <?php if($_SESSION['user']['role']=='admin'): ?>
                <span class="user-role">QUẢN TRỊ VIÊN</span>
            <?php else: ?>
                <span style="font-size:11px;color:#999;">Thành viên</span>
            <?php endif; ?>
        </div>
        <img src="<?= htmlspecialchars($userAvatar) ?>" class="user-avatar" alt="avatar">

        <div class="dropdown" id="userMenu">
            <?php if($_SESSION['user']['role']=='admin'): ?>
                <a href="/blogtruyen/admin/stories.php">🛠 Quản lý truyện</a>
            <?php endif; ?>
            <a href="/blogtruyen/public/my_stories.php">📖 Truyện đã đăng</a>
            <a href="/blogtruyen/public/reading_history.php">🕒 Lịch sử đọc</a>
            <a href="/blogtruyen/public/following.php">⭐ Theo dõi</a>
            <a href="/blogtruyen/public/user_settings.php">⚙ Cài đặt</a>
            <a href="/blogtruyen/auth/logout.php" style="color:#e74c3c;">🚪 Đăng xuất</a>
        </div>
    </div>
    <?php else: ?>
        <a href="/blogtruyen/public/login.php">Đăng nhập</a>
        <a href="/blogtruyen/public/register.php">Đăng ký</a>
    <?php endif; ?>
</header>


<script>
function toggleUserMenu(){
    let menu = document.getElementById("userMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function(e){
    if (!e.target.closest(".user-area")){
        document.getElementById("userMenu").style.display = "none";
    }
});
</script>
