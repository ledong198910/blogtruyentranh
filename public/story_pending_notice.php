<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$story_id = intval($_GET['id'] ?? 0);

$story = null;
if ($story_id > 0) {
    $stmt = $pdo->prepare("SELECT title, status FROM stories WHERE id = ?");
    $stmt->execute([$story_id]);
    $story = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truyện Đang Chờ Duyệt - Blog Truyện Tranh</title>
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
            padding: 40px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            background: #161b22;
            padding: 40px;
            border-radius: 12px;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        }

        .icon {
            font-size: 64px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        h1 {
            color: #fff;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .story-title {
            background: #0d1117;
            padding: 12px 16px;
            border-radius: 8px;
            margin: 20px 0;
            color: #58a6ff;
            font-weight: 600;
            font-size: 16px;
        }

        .message {
            color: #8b949e;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .status-badge {
            display: inline-block;
            background: #ffa657;
            color: #0d1117;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            margin: 10px 0;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(90deg, #7c4dff, #651fff);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(124, 77, 255, 0.4);
        }

        .btn-secondary {
            background: #21262d;
            color: #c9d1d9;
            border: 1px solid #30363d;
        }

        .btn-secondary:hover {
            background: #2d333b;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="icon">⏳</div>

        <h1>Truyện Đang Chờ Duyệt</h1>

        <?php if ($story): ?>
            <div class="story-title">
                📖 <?= htmlspecialchars($story['title']) ?>
            </div>

            <div class="status-badge">
                <?= strtoupper($story['status']) ?>
            </div>

            <p class="message">
                Truyện của bạn đã được gửi thành công và đang chờ quản trị viên phê duyệt.
                Chúng tôi sẽ xem xét trong thời gian sớm nhất!
            </p>
        <?php else: ?>
            <p class="message">
                Truyện của bạn đã được gửi và đang chờ admin duyệt.
            </p>
        <?php endif; ?>

        <div class="buttons">
            <a href="story_add.php" class="btn btn-secondary">
                ➕ Đăng truyện khác
            </a>
            <a href="index.php" class="btn btn-primary">
                🏠 Về trang chủ
            </a>
        </div>
    </div>

</body>

</html>