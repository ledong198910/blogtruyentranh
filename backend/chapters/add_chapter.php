session_start();
include __DIR__ . '/../db.php';
if (!isset($_SESSION['user'])) die(json_encode(['error'=>'Chưa đăng nhập']));


$story_id = intval($_POST['story_id'] ?? 0);
$chapter_title = trim($_POST['chapter_title'] ?? '');
$order_num = intval($_POST['order_num'] ?? 0);


if ($story_id <= 0) die(json_encode(['error'=>'Thiếu story_id']));
if ($chapter_title == '') die(json_encode(['error'=>'Thiếu tiêu đề chương']));


$stmt = $pdo->prepare("INSERT INTO chapters(story_id, title, chapter_order) VALUES(?,?,?)");
$stmt->execute([$story_id, $chapter_title, $order_num]);
$chapter_id = $pdo->lastInsertId();


// Upload ảnh
$uploadDir = __DIR__ . '/../../uploads/chapters/' . $chapter_id;
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);


foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
if (!is_uploaded_file($tmp)) continue;


$name = time() . '_' . basename($_FILES['images']['name'][$i]);
move_uploaded_file($tmp, "$uploadDir/$name");


$stmt = $pdo->prepare("INSERT INTO chapter_images(chapter_id, image_path, sort_order) VALUES(?,?,?)");
$stmt->execute([$chapter_id, $name, $i + 1]);
}


echo json_encode(['success'=>true, 'chapter_id'=>$chapter_id]);