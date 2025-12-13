<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/header.php';

// Phân trang
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Lấy 3 truyện nổi bật (featured)
$featuredStmt = $pdo->prepare("
    SELECT s.id, s.title, s.cover_image, s.description, u.username, s.created_at,
           (SELECT COUNT(*) FROM chapters WHERE story_id = s.id) as chapter_count
    FROM stories s
    LEFT JOIN users u ON s.user_id = u.id
    WHERE s.status = 'approved'
    ORDER BY s.created_at DESC
    LIMIT 3
");
$featuredStmt->execute();
$featuredStories = $featuredStmt->fetchAll(PDO::FETCH_ASSOC);

// Chỉ lấy stories đã approved (bỏ qua 3 featured)
$total = (int) $pdo->query("SELECT COUNT(*) FROM stories WHERE status = 'approved'")->fetchColumn();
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

// Helper function for cover image
function getCoverUrl($cover)
{
    if (!$cover) {
        return '/blogtruyen/public/assets/default_cover.png';
    }

    if (!str_starts_with($cover, 'uploads/covers/')) {
        $cover = 'uploads/covers/' . $cover;
    }

    $realPath = $_SERVER['DOCUMENT_ROOT'] . '/blogtruyen/' . $cover;

    if (file_exists($realPath)) {
        return '/blogtruyen/' . $cover;
    }

    return '/blogtruyen/public/assets/default_cover.png';
}

// Helper function to check if story is new (created within 7 days)
function isNewStory($created_at)
{
    $created = strtotime($created_at);
    $now = time();
    $diff = $now - $created;
    return $diff <= (7 * 24 * 60 * 60); // 7 days
}
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Truyện Tranh - Đọc Truyện Online Miễn Phí</title>
    <meta name="description"
        content="Đọc truyện tranh online miễn phí với giao diện hiện đại, cập nhật liên tục các bộ truyện hot nhất">
    <link rel="stylesheet" href="/blogtruyen/assets/css/modern.css">
</head>

<body>

    <div class="container">
        <!-- Featured Stories Section -->
        <section class="featured-section">
            <div class="section-header">
                <span class="section-icon">⭐</span>
                <h2 class="section-title">Truyện Nổi Bật</h2>
            </div>

            <div class="featured-grid">
                <?php foreach ($featuredStories as $index => $story): ?>
                    <?php $coverUrl = getCoverUrl($story['cover_image']); ?>
                    <a href="/blogtruyen/public/story_view.php?id=<?= $story['id'] ?>" class="featured-card">
                        <img src="<?= htmlspecialchars($coverUrl) ?>" alt="<?= htmlspecialchars($story['title']) ?>"
                            class="featured-thumbnail">

                        <div class="featured-info">
                            <div class="featured-badges">
                                <?php if ($index === 0): ?>
                                    <span class="badge badge-hot">🔥 HOT</span>
                                <?php endif; ?>
                                <?php if (isNewStory($story['created_at'])): ?>
                                    <span class="badge badge-new">MỚI</span>
                                <?php endif; ?>
                            </div>

                            <h3 class="featured-title"><?= htmlspecialchars($story['title']) ?></h3>
                            <p class="featured-author">Tác giả: <?= htmlspecialchars($story['username'] ?? 'Ẩn danh') ?></p>

                            <p class="featured-desc">
                                <?php
                                $desc = $story['description'] ?? 'Khám phá câu chuyện thú vị với những tình tiết hấp dẫn và nhân vật đầy màu sắc. Đọc ngay để không bỏ lỡ!';
                                echo htmlspecialchars(mb_substr($desc, 0, 120)) . (mb_strlen($desc) > 120 ? '...' : '');
                                ?>
                            </p>

                            <button class="featured-btn">Đọc Ngay →</button>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- All Stories Section -->
        <section class="stories-section">
            <div class="section-header">
                <span class="section-icon">📖</span>
                <h2 class="section-title">Mới Cập Nhật</h2>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <button class="filter-tab active">Tất cả</button>
                <button class="filter-tab">Đang Hot</button>
                <button class="filter-tab">Truyện Mới</button>
                <button class="filter-tab">Hoàn Thành</button>
                <button class="filter-tab">Theo Dõi</button>
            </div>

            <div class="grid">
                <?php if (empty($stories)): ?>
                    <p class="no-stories">Chưa có truyện nào được duyệt.</p>
                <?php endif; ?>

                <?php foreach ($stories as $s): ?>
                    <?php $coverUrl = getCoverUrl($s['cover_image']); ?>
                    <a href="/blogtruyen/public/story_view.php?id=<?= $s['id'] ?>" class="card">
                        <div class="card-image-wrapper">
                            <img src="<?= htmlspecialchars($coverUrl) ?>" alt="<?= htmlspecialchars($s['title']) ?>">
                            <div class="card-overlay">Xem Chi Tiết</div>
                        </div>
                        <div class="card-title"><?= htmlspecialchars($s['title']) ?></div>
                        <div class="card-user"><?= htmlspecialchars($s['username'] ?? 'Ẩn danh') ?></div>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=1">« Đầu</a>
                        <a href="?page=<?= $page - 1 ?>">‹ Trước</a>
                    <?php endif; ?>

                    <?php
                    $start = max(1, $page - 2);
                    $end = min($pages, $page + 2);
                    for ($i = $start; $i <= $end; $i++):
                        ?>
                        <?= $i == $page ? "<strong>$i</strong>" : "<a href='?page=$i'>$i</a>" ?>
                    <?php endfor; ?>

                    <?php if ($page < $pages): ?>
                        <a href="?page=<?= $page + 1 ?>">Sau ›</a>
                        <a href="?page=<?= $pages ?>">Cuối »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

    </div>

    <script>
        // Filter tabs functionality (placeholder - can be enhanced with AJAX)
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                // Add AJAX filtering logic here if needed
            });
        });

        // Add smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>

</body>

</html>