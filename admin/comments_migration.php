<?php
// admin/comments_migration.php
// Script to create comments table if not exists

require_once __DIR__ . '/../config/db.php';

echo "<h2>Database Migration - Comments System</h2>";

try {
    // Create comments table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            story_id INT DEFAULT NULL,
            chapter_id INT DEFAULT NULL,
            user_id INT NOT NULL,
            parent_id INT DEFAULT 0,
            content TEXT NOT NULL,
            likes INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_chapter (chapter_id),
            INDEX idx_story (story_id),
            INDEX idx_user (user_id),
            INDEX idx_parent (parent_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "<p style='color: green;'>✓ Bảng 'comments' đã được tạo/kiểm tra</p>";

    // Create comment_likes table for tracking who liked what
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS comment_likes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            comment_id INT NOT NULL,
            user_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_like (comment_id, user_id),
            FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "<p style='color: green;'>✓ Bảng 'comment_likes' đã được tạo/kiểm tra</p>";

    echo "<h3 style='color: green;'>Migration completed successfully!</h3>";
    echo "<p><a href='../public/index.php'>← Back to Home</a></p>";

} catch (Exception $e) {
    echo "<h3 style='color: red;'>Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>

<style>
    body {
        background: #0d1117;
        color: #c9d1d9;
        font-family: Arial, sans-serif;
        padding: 30px;
    }

    a {
        color: #58a6ff;
        text-decoration: none;
    }
</style>