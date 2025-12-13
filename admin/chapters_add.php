<?php
session_start(); require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') { header('Location: /blogtruyen/auth/login.php'); exit; }
$stories = $pdo->query("SELECT id,title FROM stories ORDER BY created_at DESC")->fetchAll();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    // delegate to backend script but simple inline here for convenience
    $story_id = intval($_POST['story_id']); $chapter_number = intval($_POST['chapter_number']); $title = trim($_POST['title']);
    // create chapter
    $pdo->prepare("INSERT INTO chapters (story_id,chapter_number,title,created_at) VALUES (?,?,?,NOW())")->execute([$story_id,$chapter_number,$title]);
    $chapter_id = $pdo->lastInsertId();
    $dir = __DIR__.'/../uploads/chapters/'.$chapter_id;
    if (!is_dir($dir)) mkdir($dir,0777,true);
    if (!empty($_FILES['images']['name'][0])) {
        foreach($_FILES['images']['tmp_name'] as $i=>$tmp) {
            if (!is_uploaded_file($tmp)) continue;
            $ext = pathinfo($_FILES['images']['name'][$i],PATHINFO_EXTENSION);
            $name = ($i+1).'.'.$ext;
            move_uploaded_file($tmp,$dir.'/'.$name);
            $url = 'uploads/chapters/'.$chapter_id.'/'.$name;
            $pdo->prepare("INSERT INTO chapter_images (chapter_id,page_number,image_url) VALUES (?,?,?)")->execute([$chapter_id,$i+1,$url]);
        }
    }
    header('Location: chapters.php?story_id='.$story_id);
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Chapter</title></head><body>
<h2>Add Chapter</h2>
<form method="post" enctype="multipart/form-data">
<select name="story_id" required><?php foreach($stories as $s) echo "<option value='{$s['id']}'>".htmlspecialchars($s['title'])."</option>"; ?></select><br>
<input name="chapter_number" type="number" required placeholder="Chapter #"><br>
<input name="title" placeholder="Title"><br>
<input type="file" name="images[]" multiple required><br>
<button>Add Chapter</button>
</form>
</body></html>
