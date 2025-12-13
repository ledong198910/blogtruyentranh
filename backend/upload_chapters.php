<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user'])) { http_response_code(401); echo 'Login required'; exit; }

$story_id = intval($_POST['story_id'] ?? 0);
$chapter_number = intval($_POST['chapter_number'] ?? 0);
$chapter_title = trim($_POST['title'] ?? '');

if (!$story_id || !$chapter_number || !$chapter_title) { http_response_code(400); echo 'Missing'; exit; }

// (optional) check permission if needed
$stmt = $pdo->prepare("INSERT INTO chapters (story_id,chapter_number,title,created_at) VALUES (?,?,?,NOW())");
$stmt->execute([$story_id,$chapter_number,$chapter_title]);
$chapter_id = $pdo->lastInsertId();

$upload_dir = __DIR__ . '/../uploads/chapters/' . $chapter_id . '/';
if (!is_dir($upload_dir)) mkdir($upload_dir,0777,true);

if (!empty($_FILES['images']['name'][0])) {
    foreach($_FILES['images']['tmp_name'] as $i=>$tmp) {
        if (!is_uploaded_file($tmp)) continue;
        $ext = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
        $newName = ($i+1).'.'.$ext;
        move_uploaded_file($tmp, $upload_dir.$newName);
        $url = 'uploads/chapters/'.$chapter_id.'/'.$newName;
        $pdo->prepare("INSERT INTO chapter_images (chapter_id,page_number,image_url) VALUES (?,?,?)")->execute([$chapter_id,$i+1,$url]);
    }
}
echo "OK: chapter $chapter_id created";
