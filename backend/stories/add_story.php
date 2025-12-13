session_start();
include __DIR__ . '/../db.php';
if (!isset($_SESSION['user'])) { die(json_encode(['error'=>'Chưa đăng nhập'])); }


$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$author = trim($_POST['author'] ?? '');
$tags = trim($_POST['tags'] ?? '');


if ($title == '') {
echo json_encode(['error'=>'Thiếu tiêu đề']);
exit;
}


$stmt = $pdo->prepare("INSERT INTO stories(title, description, author, tags, user_id) VALUES(?,?,?,?,?)");
$stmt->execute([$title, $description, $author, $tags, $_SESSION['user']['id']]);


$id = $pdo->lastInsertId();


echo json_encode(['success'=>true,'story_id'=>$id]);