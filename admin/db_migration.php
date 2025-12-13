<?php
// admin/db_migration.php
// Script to add missing columns to stories table

require_once __DIR__ . '/../config/db.php';

echo "<h2>Database Migration - Add New Columns</h2>";

try {
    // Check if columns exist
    $result = $pdo->query("SHOW COLUMNS FROM stories LIKE 'author'");
    if ($result->rowCount() == 0) {
        echo "<p>Adding 'author' column...</p>";
        $pdo->exec("ALTER TABLE stories ADD COLUMN author VARCHAR(255) DEFAULT NULL AFTER title");
        echo "<p style='color: green;'>✓ Added 'author' column</p>";
    } else {
        echo "<p>✓ 'author' column already exists</p>";
    }

    $result = $pdo->query("SHOW COLUMNS FROM stories LIKE 'story_status'");
    if ($result->rowCount() == 0) {
        echo "<p>Adding 'story_status' column...</p>";
        $pdo->exec("ALTER TABLE stories ADD COLUMN story_status VARCHAR(50) DEFAULT 'ongoing' AFTER description");
        echo "<p style='color: green;'>✓ Added 'story_status' column</p>";
    } else {
        echo "<p>✓ 'story_status' column already exists</p>";
    }

    $result = $pdo->query("SHOW COLUMNS FROM stories LIKE 'genres'");
    if ($result->rowCount() == 0) {
        echo "<p>Adding 'genres' column...</p>";
        $pdo->exec("ALTER TABLE stories ADD COLUMN genres TEXT DEFAULT NULL AFTER story_status");
        echo "<p style='color: green;'>✓ Added 'genres' column</p>";
    } else {
        echo "<p>✓ 'genres' column already exists</p>";
    }

    echo "<h3 style='color: green;'>Migration completed successfully!</h3>";
    echo "<p><a href='../public/index.php'>← Back to Home</a></p>";

} catch (Exception $e) {
    echo "<h3 style='color: red;'>Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>