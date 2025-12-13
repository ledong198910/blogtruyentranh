<?php
header('Content-Type: application/json');
require_once __DIR__.'/../includes/db.php';
$data = json_decode(file_get_contents('php://input'), true);
$username = trim($data['username'] ?? ''); $password = $data['password'] ?? '';
if (!$username || !$password) { http_response_code(400); echo json_encode(['error'=>'Missing']); exit; }
$stmt = $pdo->prepare("SELECT id FROM users WHERE username=?"); $stmt->execute([$username]); if ($stmt->fetch()) { http_response_code(400); echo json_encode(['error'=>'Username exists']); exit; }
$hash = password_hash($password, PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (username,password_hash,role,created_at) VALUES (?,?, 'user', NOW())")->execute([$username,$hash]);
echo json_encode(['success'=>true]);
