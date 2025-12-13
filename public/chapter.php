<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Lấy id chương
$chapter_id = intval($_GET['id'] ?? 0);
if ($chapter_id <= 0) {
    die("Thiếu ID chương");
}

// Lấy thông tin chương + story_id
$stmt = $pdo->prepare("
    SELECT c.*, s.title AS story_title, s.id as story_id
    FROM chapters c 
    JOIN stories s ON c.story_id = s.id 
    WHERE c.id = ? 
    LIMIT 1
");
$stmt->execute([$chapter_id]);
$chapter = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$chapter)
    die("Không tìm thấy chương.");

$story_id = intval($chapter['story_id']);
$user_id = $_SESSION['user']['id'] ?? 0;
$username = $_SESSION['user']['username'] ?? '';
$user_role = $_SESSION['user']['role'] ?? '';

// Lấy ảnh chương
$stmt_images = $pdo->prepare("
    SELECT image_path 
    FROM chapter_images 
    WHERE chapter_id = ? 
    ORDER BY image_order ASC
");
$stmt_images->execute([$chapter_id]);
$images = $stmt_images->fetchAll(PDO::FETCH_COLUMN);

// Lấy comments với thông tin user
$stmt_comments = $pdo->prepare("
    SELECT c.*, u.username, u.role 
    FROM comments c 
    LEFT JOIN users u ON c.user_id = u.id 
    WHERE c.chapter_id = ? AND c.parent_id = 0 
    ORDER BY c.created_at DESC
");
$stmt_comments->execute([$chapter_id]);
$comments = $stmt_comments->fetchAll(PDO::FETCH_ASSOC);

// Get all replies for all parent comments
$stmt_replies = $pdo->prepare("
    SELECT c.*, u.username, u.role 
    FROM comments c 
    LEFT JOIN users u ON c.user_id = u.id 
    WHERE c.chapter_id = ? AND c.parent_id > 0 
    ORDER BY c.created_at ASC
");
$stmt_replies->execute([$chapter_id]);
$all_replies = $stmt_replies->fetchAll(PDO::FETCH_ASSOC);

// Group replies by parent_id
$replies_by_parent = [];
foreach ($all_replies as $reply) {
    $parent = $reply['parent_id'];
    if (!isset($replies_by_parent[$parent])) {
        $replies_by_parent[$parent] = [];
    }
    $replies_by_parent[$parent][] = $reply;
}

// Function to get avatar (placeholder for now)
function getAvatar($username)
{
    $firstLetter = strtoupper(substr($username, 0, 2));
    return $firstLetter;
}

// Get user avatar
$userAvatar = $_SESSION['user']['avatar'] ?? null;
if ($userAvatar && !file_exists($_SERVER['DOCUMENT_ROOT'] . $userAvatar)) {
    $userAvatar = null;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($chapter['story_title']) ?> - <?= htmlspecialchars($chapter['title']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0d1117;
            color: #c9d1d9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
        }

        /* Header */
        .header {
            background: #161b22;
            padding: 15px 20px;
            border-bottom: 1px solid #21262d;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 18px;
            color: #fff;
        }

        .back-btn {
            background: #21262d;
            border: 1px solid #30363d;
            color: #c9d1d9;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .back-btn:hover {
            background: #2d333b;
        }

        /* Chapter Content */
        .chapter-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .chapter-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 30px 20px;
            background: #161b22;
            border-radius: 12px;
        }

        .chapter-header h2 {
            font-size: 24px;
            color: #fff;
            margin-bottom: 10px;
        }

        .chapter-header p {
            color: #8b949e;
            font-size: 14px;
        }

        /* Chapter Images */
        .chapter-images {
            margin-bottom: 40px;
        }

        .chapter-images img {
            width: 100%;
            display: block;
            margin-bottom: 5px;
            border-radius: 8px;
        }

        .chapter-end {
            text-align: center;
            padding: 40px 20px;
            background: #161b22;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .chapter-end h3 {
            color: #fff;
            margin-bottom: 15px;
        }

        /* Comments Section */
        .comments-section {
            background: #1c2128;
            border-radius: 12px;
            padding: 25px;
        }

        .comments-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .comments-header h3 {
            color: #fff;
            font-size: 18px;
        }

        .comment-count {
            background: #30363d;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 13px;
            color: #8b949e;
        }

        /* Comment Input */
        .comment-input-container {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
            align-items: flex-start;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .comment-input-wrapper {
            flex: 1;
        }

        .comment-textarea {
            width: 100%;
            background: #2d333b;
            border: 1px solid #444c56;
            border-radius: 8px;
            padding: 12px 15px;
            color: #c9d1d9;
            font-size: 14px;
            resize: vertical;
            min-height: 80px;
            outline: none;
            font-family: inherit;
        }

        .comment-textarea:focus {
            border-color: #58a6ff;
            background: #22272e;
        }

        .comment-textarea::placeholder {
            color: #6e7681;
        }

        .comment-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-comment {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #238636;
            color: #fff;
        }

        .btn-primary:hover {
            background: #2ea043;
        }

        .btn-primary:disabled {
            background: #30363d;
            color: #6e7681;
            cursor: not-allowed;
        }

        /* Comment List */
        .comment-item {
            padding: 20px 0;
            border-bottom: 1px solid #21262d;
        }

        .comment-item:last-child {
            border-bottom: none;
        }

        .comment-content {
            display: flex;
            gap: 12px;
        }

        .comment-body {
            flex: 1;
        }

        .comment-author {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .author-name {
            color: #58a6ff;
            font-weight: 600;
            font-size: 14px;
        }

        .admin-badge {
            background: #f85149;
            color: #fff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .verified-badge {
            background: #ffa657;
            color: #0d1117;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .comment-time {
            color: #6e7681;
            font-size: 12px;
        }

        .comment-text {
            background: #2d333b;
            padding: 12px 15px;
            border-radius: 8px;
            color: #c9d1d9;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .comment-meta {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .meta-btn {
            background: transparent;
            border: none;
            color: #8b949e;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }

        .meta-btn:hover {
            color: #58a6ff;
        }

        .meta-btn.liked {
            color: #58a6ff;
        }

        .login-notice {
            text-align: center;
            padding: 30px;
            background: #161b22;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .login-notice a {
            color: #58a6ff;
            text-decoration: none;
        }

        .login-notice a:hover {
            text-decoration: underline;
        }

        /* Reply Form */
        .reply-form {
            margin-top: 15px;
            padding-left: 54px;
            display: none;
        }

        .reply-form.active {
            display: block;
        }

        .reply-input {
            width: 100%;
            background: #2d333b;
            border: 1px solid #444c56;
            border-radius: 6px;
            padding: 10px 12px;
            color: #c9d1d9;
            font-size: 13px;
            resize: vertical;
            min-height: 60px;
            outline: none;
            font-family: inherit;
            margin-bottom: 8px;
        }

        .reply-input:focus {
            border-color: #58a6ff;
        }

        .reply-actions {
            display: flex;
            gap: 8px;
        }

        .btn-reply {
            padding: 6px 14px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-reply-submit {
            background: #238636;
            color: #fff;
        }

        .btn-reply-submit:hover {
            background: #2ea043;
        }

        .btn-reply-cancel {
            background: #21262d;
            color: #8b949e;
        }

        .btn-reply-cancel:hover {
            background: #30363d;
        }

        /* Nested Replies */
        .replies-container {
            margin-top: 15px;
            padding-left: 54px;
            border-left: 2px solid #21262d;
        }

        .reply-item {
            padding: 12px 0;
            border-bottom: 1px solid #21262d;
        }

        .reply-item:last-child {
            border-bottom: none;
        }

        .reply-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 12px;
            flex-shrink: 0;
        }

        .reply-text {
            background: #21262d;
            padding: 10px 12px;
            border-radius: 6px;
            color: #c9d1d9;
            margin-bottom: 8px;
            line-height: 1.5;
            font-size: 13px;
        }

        /* Scroll to top */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: all 0.3s;
        }

        .scroll-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>📖 <?= htmlspecialchars($chapter['story_title']) ?></h1>
        <a href="index.php" class="back-btn">← Trang Chủ</a>
    </div>

    <div class="chapter-container">
        <div class="chapter-header">
            <h2><?= htmlspecialchars($chapter['title']) ?></h2>
            <p>Cảm ơn bạn đã đọc tại Blog Truyện Tranh</p>
        </div>

        <div class="chapter-images">
            <?php foreach ($images as $img_path): ?>
                <?php
                // Build proper image URL
                $imgUrl = '/blogtruyen/' . $img_path;
                ?>
                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="Chapter Image" loading="lazy">
            <?php endforeach; ?>
        </div>

        <div class="chapter-end">
            <h3>Hết Chương</h3>
            <p style="color: #8b949e;">Hãy để lại bình luận của bạn về chương này!</p>
        </div>

        <!-- Comments Section -->
        <div class="comments-section">
            <div class="comments-header">
                <h3>Bình luận</h3>
                <span class="comment-count"><?= count($comments) ?></span>
            </div>

            <?php if ($user_id): ?>
                <!-- Comment Input -->
                <div class="comment-input-container">
                    <div class="user-avatar">
                        <?php if ($userAvatar): ?>
                            <img src="<?= htmlspecialchars($userAvatar) ?>" alt="Avatar">
                        <?php else: ?>
                            <?= getAvatar($username) ?>
                        <?php endif; ?>
                    </div>
                    <div class="comment-input-wrapper">
                        <textarea id="commentTextarea" class="comment-textarea"
                            placeholder="Viết bình luận của bạn..."></textarea>
                        <div class="comment-actions">
                            <button id="submitComment" class="btn-comment btn-primary">
                                Đăng bình luận
                            </button>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="login-notice">
                    <p>Bạn cần <a href="../auth/login.php">đăng nhập</a> để bình luận.</p>
                </div>
            <?php endif; ?>

            <!-- Comments List -->
            <div id="commentsList">
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-item" data-comment-id="<?= $comment['id'] ?>">
                        <div class="comment-content">
                            <div class="user-avatar">
                                <?= getAvatar($comment['username']) ?>
                            </div>
                            <div class="comment-body">
                                <div class="comment-author">
                                    <span class="author-name"><?= htmlspecialchars($comment['username']) ?></span>
                                    <?php if ($comment['role'] === 'admin'): ?>
                                        <span class="admin-badge">🛠 ADMIN</span>
                                    <?php endif; ?>
                                    <?php if (isset($comment['verified']) && $comment['verified']): ?>
                                        <span class="verified-badge">Đã Kiểm Chứng</span>
                                    <?php endif; ?>
                                    <span class="comment-time"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
                                </div>
                                <div class="comment-text">
                                    <?= nl2br(htmlspecialchars($comment['content'])) ?>
                                </div>
                                <div class="comment-meta">
                                    <button class="meta-btn like-btn" data-id="<?= $comment['id'] ?>">
                                        ❤️ <span class="like-count"><?= $comment['likes'] ?? 0 ?></span>
                                    </button>
                                    <?php if ($user_id): ?>
                                    <button class="meta-btn reply-btn" data-id="<?= $comment['id'] ?>">
                                        💬 Trả lời
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Reply Form (Hidden by default) -->
                                <?php if ($user_id): ?>
                                <div class="reply-form" id="reply-form-<?= $comment['id'] ?>">
                                    <textarea class="reply-input" id="reply-input-<?= $comment['id'] ?>" placeholder="Viết câu trả lời..."></textarea>
                                    <div class="reply-actions">
                                        <button class="btn-reply btn-reply-submit" data-parent="<?= $comment['id'] ?>">
                                            Gửi
                                        </button>
                                        <button class="btn-reply btn-reply-cancel" data-parent="<?= $comment['id'] ?>">
                                            Hủy
                                        </button>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Display Replies -->
                        <?php if (isset($replies_by_parent[$comment['id']])): ?>
                        <div class="replies-container">
                            <?php foreach ($replies_by_parent[$comment['id']] as $reply): ?>
                            <div class="reply-item">
                                <div class="comment-content">
                                    <div class="reply-avatar">
                                        <?= getAvatar($reply['username']) ?>
                                    </div>
                                    <div class="comment-body">
                                        <div class="comment-author">
                                            <span class="author-name"><?= htmlspecialchars($reply['username']) ?></span>
                                            <?php if ($reply['role'] === 'admin'): ?>
                                                <span class="admin-badge">🛠 ADMIN</span>
                                            <?php endif; ?>
                                            <span class="comment-time"><?= date('d/m/Y H:i', strtotime($reply['created_at'])) ?></span>
                                        </div>
                                        <div class="reply-text">
                                            <?= nl2br(htmlspecialchars($reply['content'])) ?>
                                        </div>
                                        <div class="comment-meta">
                                            <button class="meta-btn like-btn" data-id="<?= $reply['id'] ?>">
                                                ❤️ <span class="like-count"><?= $reply['likes'] ?? 0 ?></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($comments)): ?>
                    <div style="text-align: center; padding: 40px; color: #6e7681;">
                        <p>Chưa có bình luận nào. Hãy là người đầu tiên!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        ↑
    </div>

    <script>
        const CHAPTER_ID = <?= $chapter_id ?>;
        const STORY_ID = <?= $story_id ?>;
        const USER_ID = <?= $user_id ?>;

        // Submit comment
        <?php if ($user_id): ?>
            document.getElementById('submitComment').addEventListener('click', function () {
                const textarea = document.getElementById('commentTextarea');
                const content = textarea.value.trim();

                if (!content) {
                    alert('Vui lòng nhập nội dung bình luận!');
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'add');
                formData.append('chapter_id', CHAPTER_ID);
                formData.append('story_id', STORY_ID);
                formData.append('content', content);

                fetch('ajax/comment_action.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.ok) {
                            textarea.value = '';
                            location.reload(); // Reload to show new comment
                        } else {
                            alert(data.msg || 'Có lỗi xảy ra!');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Lỗi kết nối!');
                    });
            });
        <?php endif; ?>

        // Like comment
        document.querySelectorAll('.like-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                if (!USER_ID) {
                    alert('Bạn cần đăng nhập để thích bình luận!');
                    return;
                }

                const commentId = this.dataset.id;
                const formData = new FormData();
                formData.append('action', 'like');
                formData.append('chapter_id', CHAPTER_ID);
                formData.append('comment_id', commentId);

                fetch('ajax/comment_action.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.ok) {
                            const countSpan = this.querySelector('.like-count');
                            countSpan.textContent = data.likes;

                            if (data.liked) {
                                this.classList.add('liked');
                            } else {
                                this.classList.remove('liked');
                            }
                        }
                    })
                    .catch(err => console.error(err));
            });
        });

        // Reply comment - Show/Hide form
        document.querySelectorAll('.reply-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const commentId = this.dataset.id;
                const replyForm = document.getElementById(`reply-form-${commentId}`);
                
                // Hide all other reply forms
                document.querySelectorAll('.reply-form').forEach(form => {
                    if (form.id !== `reply-form-${commentId}`) {
                        form.classList.remove('active');
                    }
                });
                
                // Toggle this form
                replyForm.classList.toggle('active');
                
                // Focus on textarea if opening
                if (replyForm.classList.contains('active')) {
                    document.getElementById(`reply-input-${commentId}`).focus();
                }
            });
        });

        // Reply form - Submit
        document.querySelectorAll('.btn-reply-submit').forEach(btn => {
            btn.addEventListener('click', function() {
                const parentId = this.dataset.parent;
                const textarea = document.getElementById(`reply-input-${parentId}`);
                const content = textarea.value.trim();
                
                if (!content) {
                    alert('Vui lòng nhập nội dung trả lời!');
                    return;
                }
                
                const formData = new FormData();
                formData.append('action', 'reply');
                formData.append('chapter_id', CHAPTER_ID);
                formData.append('story_id', STORY_ID);
                formData.append('parent_id', parentId);
                formData.append('content', content);
                
                fetch('ajax/comment_action.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.ok) {
                        textarea.value = '';
                        location.reload(); // Reload to show new reply
                    } else {
                        alert(data.msg || 'Có lỗi xảy ra!');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Lỗi kết nối!');
                });
            });
        });

        // Reply form - Cancel
        document.querySelectorAll('.btn-reply-cancel').forEach(btn => {
            btn.addEventListener('click', function() {
                const parentId = this.dataset.parent;
                const replyForm = document.getElementById(`reply-form-${parentId}`);
                const textarea = document.getElementById(`reply-input-${parentId}`);
                
                replyForm.classList.remove('active');
                textarea.value = '';
            });
        });
    </script>

</body>

</html>