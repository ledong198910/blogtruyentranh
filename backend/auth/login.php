session_start();
include __DIR__ . '/../db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');


$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$user || !password_verify($password, $user['password_hash'])) {
echo json_encode(['error' => 'Sai username hoặc password']);
exit;
}


$_SESSION['user'] = [
'id' => $user['id'],
'username' => $user['username'],
'role' => $user['role']
];


echo json_encode(['success' => true, 'user' => $_SESSION['user']]);
exit;
}