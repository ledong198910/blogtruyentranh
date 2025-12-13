<?php
session_start();
require_once __DIR__ . '/../config/db.php'; 
require_once __DIR__ . '/header.php';

// Phân trang
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Chỉ lấy stories đã approved
$total = (int)$pdo->query("SELECT COUNT(*) FROM stories WHERE status = 'approved'")->fetchColumn();
$pages = max(1, ceil($total / $perPage));

$stmt = $pdo->prepare("
    SELECT s.id, s.title, s.cover_image, u.username
    FROM stories s
    LEFT JOIN users u ON s.user_id = u.id
    WHERE s.status = 'approved'
    ORDER BY s.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$stories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Blog Truyện Tranh</title>

<style>
body { background:#0d1117; margin:0; font-family:Arial; color:#fff; }
.container { max-width:1200px; margin:30px auto; }

/* GRID */
.grid { 
    display:grid; 
    grid-template-columns: repeat(6,1fr); 
    gap:20px; 
}

/* CARD */
.card { 
    background:#161b22; 
    padding:10px; 
    border-radius:10px; 
    text-align:center; 
    transition:0.25s; 
    color:#fff; 
    text-decoration:none; 
}

/* === HIỆN FULL ẢNH (object-fit: contain) === */
.card img { 
    width:100%; 
    height:240px;              /* cao hơn để ảnh đẹp */
    object-fit:contain;        /* HIỂN THỊ ĐẦY ĐỦ KHÔNG BỊ CẮT */
    background:#0d1117;        /* thêm nền đen tránh bị lộ khoảng trắng */
    border-radius:6px; 
    display:block; 
    margin-bottom:8px; 
}

.card-title { font-weight:bold; font-size:15px; }
.card-user { font-size:13px; color:#aaa; }

.pagination { text-align:center; margin-top:25px; }
.pagination a, .pagination strong { 
    background:#21262d; 
    padding:8px 12px; 
    margin:0 4px; 
    border-radius:6px; 
    color:#58a6ff; 
    text-decoration:none; 
}
.pagination strong { background:#238636; color:#fff; }
</style>
</head>
<body>

<div class="container">
    <h2>📚 Danh sách truyện mới nhất</h2>

    <div class="grid">
        <?php if (empty($stories)): ?>
            <p style="grid-column:1/-1; color:#bbb;">Chưa có truyện nào được duyệt.</p>
        <?php endif; ?>

        <?php foreach ($stories as $s): ?>

            <?php
            // xử lý đường dẫn cover
            $cover = $s['cover_image'];

            if (!$cover) {
                $coverUrl = '/blogtruyen/public/assets/default_cover.png';
            } else {
                if (!str_starts_with($cover, 'uploads/covers/')) {
                    $cover = 'uploads/covers/' . $cover;
                }

                $realPath = $_SERVER['DOCUMENT_ROOT'] . '/blogtruyen/' . $cover;

                if (file_exists($realPath)) {
                    $coverUrl = '/blogtruyen/' . $cover;
                } else {
                    $coverUrl = '/blogtruyen/public/assets/default_cover.png';
                }
            }
            ?>

            <a href="/blogtruyen/public/story_view.php?id=<?= $s['id'] ?>" class="card">
                <img src="<?= htmlspecialchars($coverUrl) ?>" alt="cover">
                <div class="card-title"><?= htmlspecialchars($s['title']) ?></div>
                <div class="card-user">Đăng bởi: <?= htmlspecialchars($s['username'] ?? '---') ?></div>
            </a>

        <?php endforeach; ?>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?= $i == $page ? "<strong>$i</strong>" : "<a href='?page=$i'>$i</a>" ?>
        <?php endfor; ?>
    </div>

</div>

</body>
</html>
