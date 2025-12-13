<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /blogtruyen/public/login.php');
    exit;
}

if (!isset($_GET['story_id'])) {
    header('Location: following.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$user_id = $_SESSION['user']['id'];
$story_id = intval($_GET['story_id']);

$sql = "DELETE FROM following WHERE user_id = ? AND story_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $story_id]);

header('Location: following.php');
exit;
