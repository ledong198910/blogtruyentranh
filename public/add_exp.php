<?php
session_start();
header("Content-Type: application/json");

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/leveling.php';

if (!isset($_SESSION['user']['id'])) {
    echo json_encode(["success" => false, "msg" => "Chưa đăng nhập"]);
    exit;
}

$userId = $_SESSION['user']['id'];
$expAdd = intval($_POST['exp'] ?? 0);

if ($expAdd <= 0) {
    echo json_encode(["success" => false, "msg" => "EXP không hợp lệ"]);
    exit;
}

$leveled = addReadingExp($userId, $expAdd, $pdo);

echo json_encode([
    "success" => true,
    "leveledUp" => $leveled
]);
