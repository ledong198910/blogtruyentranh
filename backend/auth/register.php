session_start();
include __DIR__ . '/../db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');


if ($username == '' || $password == '') {
echo json_encode(['error' => 'Thiếu username hoặc password']);
exit;
}


$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);


if ($stmt->fetch()) {
echo json_encode(['error' => 'Username đã tồn tại']);
exit;
}


$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users(username, password_hash, role) VALUES(?,?, 'user')");
$stmt->execute([$username, $hash]);


echo json_encode(['success' => true]);
exit;
}