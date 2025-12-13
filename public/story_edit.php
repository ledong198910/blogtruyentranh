<?php
session_start();
require_once __DIR__ . '/../config/db.php'; // Kết nối PDO

// 1. Kiểm tra người dùng (chỉ admin mới được sửa truyện)
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /blogtruyen/public/login.php");
    exit;
}

// 2. Lấy ID truyện từ URL
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID truyện không hợp lệ");
}

// 3. Lấy thông tin truyện từ DB
$stmt = $pdo->prepare("SELECT * FROM stories WHERE id = ?");
$stmt->execute([$id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

// 4. Nếu không tìm thấy truyện
if (!$story) {
    die("Không tìm thấy truyện với ID = $id");
}

// 5. Từ đây mới dùng $story để điền form
?>

<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash"><?= $_SESSION['flash'] ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<a href="stories.php" class="btn btn-secondary btn-back">← Quay lại danh sách truyện</a>

<form method="post" enctype="multipart/form-data">
    <label>Tiêu đề:</label>
    <input type="text" name="title" class="form-control"
        value="<?= htmlspecialchars($story['title']) ?>" required>

    <label>Trạng thái:</label>
    <select name="status" class="form-select">
        <option value="pending"  <?= $story['status']=='pending' ? 'selected' : '' ?>>Pending</option>
        <option value="approved" <?= $story['status']=='approved' ? 'selected' : '' ?>>Approved</option>
        <option value="rejected" <?= $story['status']=='rejected' ? 'selected' : '' ?>>Rejected</option>
    </select>

    <label>Ảnh bìa hiện tại:</label><br>
    <?php if ($story['cover_image']): ?>
        <img src="/blogtruyen/<?= htmlspecialchars($story['cover_image']) ?>" class="cover">
    <?php else: ?>
        <span style="color:#aaa;">Chưa có ảnh bìa</span>
    <?php endif; ?>

    <label>Thay ảnh bìa mới:</label>
    <input type="file" name="cover" class="form-control" accept="image/*">

    <button type="submit" class="btn btn-primary btn-save">💾 Lưu cập nhật</button>
</form>
</div> </body> </html>