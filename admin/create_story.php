<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') { header('Location: /auth/login.php'); exit; }
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title']); $description = trim($_POST['description']);
    $slug = preg_replace('/[^A-Za-z0-9\-]+/','-',strtolower(trim($title)));
    // handle cover
    $cover = null;
    if (!empty($_FILES['cover']['name'])) {
        $fname = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/','_',$_FILES['cover']['name']);
        move_uploaded_file($_FILES['cover']['tmp_name'], __DIR__.'/../uploads/covers/'.$fname);
        $cover = 'uploads/covers/'.$fname;
    }
    $stmt = $pdo->prepare("INSERT INTO stories (user_id,title,slug,thumbnail,author,description,created_at) VALUES (?,?,?,?,?,?,NOW())");
    $stmt->execute([$_SESSION['user']['id'],$title,$slug,$cover,$_POST['author'] ?? '',$description]);
    header('Location: /admin/dashboard.php');
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Create Story</title></head><body>
<h2>Create Story</h2>
<form method="post" enctype="multipart/form-data">
    <input name="title" placeholder="Title" required><br>
    <input name="author" placeholder="Author"><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="file" name="cover"><br>
    <button>Create</button>
</form>
</body></html>
