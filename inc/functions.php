<?php

function get_story($id) {
    global $pdo;
    $sql = "SELECT s.*, u.username 
            FROM stories s
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_chapters($story_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM chapters WHERE story_id = ? ORDER BY sort_order ASC, id ASC");
    $stmt->execute([$story_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
