<?php
header('Content-Type: application/json');
require_once __DIR__.'/../includes/db.php';
session_start();
$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? ''; $password = $data['password'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1"); $stmt->execute([$username]); $user = $stmt->fetch();
if (!$user || !password_verify($password,$user['password_hash'])) { http_response_code(401); echo json_encode(['error'=>'Invalid']); exit; }
$_SESSION['user'] = ['id'=>$user['id'],'username'=>$user['username'],'role'=>$user['role']];
echo json_encode(['success'=>true,'user'=>$_SESSION['user']]);
