<?php
require_once "../inc/db.php";
require_once "../inc/functions.php";
require_once "../inc/admin_auth.php"; // kiểm tra admin đăng nhập
require_once "../inc/admin_header.php";

// Kiểm tra ID truyện
if (!isset($_GET["id"])) {
    echo "<p>Thiếu ID truyện!</p>";
    require_once "../inc/admin_footer.php";
    exit;
}

$id = intval($_GET["id"]);

// Lấy dữ liệu truyện
$stmt = $pdo->prepare("SELECT s.*, u.username 
                       FROM stories s 
                       LEFT JOIN users u ON u.id = s.user_id 
                       WHERE s.id = ?");
$stmt->execute([$id]);
$story = $stmt->fetch();

if (!$story) {
    echo "<p>Không tìm thấy truyện!</p>";
    require_once "../inc/admin_footer.php";
    exit;
}

// Duyệt truyện
if (isset($_GET["approve"])) {
    $stmt = $pdo->prepare("UPDATE stories SET status = 'approved' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: story_list_pending.php?msg=approved");
    exit;
}

// Xóa / từ chối truyện
if (isset($_GET["delete"])) {
    $stmt = $pdo->prepare("DELETE FROM stories WHERE id = ?");
    $stmt->execute([$id]);

    // Xóa ảnh nếu có
    if ($story["cover"] && file_exists("../uploads/".$story["cover"])) {
        unlink("../uploads/".$story["cover"]);
    }

    header("Location: story_list_pending.php?msg=deleted");
    exit;
}
?>

<div class="container" style="margin-top:30px;">
    <h2>📘 Xem & Duyệt truyện</h2>

    <p><b>ID:</b> <?= $story["id"] ?></p>
    <p><b>Tiêu đề:</b> <?= htmlspecialchars($story["title"]) ?></p>
    <p><b>Tác giả gửi:</b> <?= htmlspecialchars($story["username"]) ?></p>
    <p><b>Ngày gửi:</b> <?= $story["created_at"] ?></p>
    <p><b>Trạng thái:</b> 
        <?php if ($story["status"] == "pending"): ?>
            <span style="color: orange;">Đang chờ duyệt</span>
        <?php else: ?>
            <span style="color: green;">Đã duyệt</span>
        <?php endif; ?>
    </p>

    <?php if ($story["cover"]): ?>
        <div style="margin:20px 0;">
            <img src="../uploads/<?= $story["cover"] ?>" 
                 style="max-width:250px; border-radius:10px;">
        </div>
    <?php endif; ?>

    <h3>Mô tả</h3>
    <p><?= nl2br(htmlspecialchars($story["description"])) ?></p>

    <hr>

    <div style="margin-top:20px;">
        <?php if ($story["status"] == "pending"): ?>
            <a href="?id=<?= $id ?>&approve=1" 
               style="padding:10px 20px; background:green; color:white; border-radius:5px; margin-right:20px;">
                ✔ DUYỆT
            </a>
        <?php endif; ?>

        <a href="?id=<?= $id ?>&delete=1" 
           onclick="return confirm('Bạn chắc chắn muốn xóa truyện này?');"
           style="padding:10px 20px; background:red; color:white; border-radius:5px;">
            ❌ XÓA / TỪ CHỐI
        </a>
    </div>

    <br>
    <a href="story_list_pending.php">← Quay lại danh sách truyện chờ duyệt</a>
</div>

<?php require_once "../inc/admin_footer.php"; ?>
