<?php
// backend/upload_story.php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user'])) { die('Login required'); }

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$description = trim($_POST['description'] ?? '');
$tags = trim($_POST['tags'] ?? null);

if (!$title) die('Missing title');

// detect if `tag` column exists
$hasTag = false;
try {
    $res = $pdo->query("SHOW COLUMNS FROM stories LIKE 'tag'")->fetch();
    if ($res) $hasTag = true;
} catch (Exception $e) { $hasTag = false; }

// handle cover upload
$coverPath = null;
if (!empty($_FILES['cover']['name'])) {
    if (!is_dir(__DIR__.'/../uploads/covers')) mkdir(__DIR__.'/../uploads/covers',0777,true);
    $fn = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/','_',$_FILES['cover']['name']);
    move_uploaded_file($_FILES['cover']['tmp_name'], __DIR__.'/../uploads/covers/'.$fn);
    $coverPath = 'uploads/covers/'.$fn;
}

// build INSERT
$cols = ['user_id','title','slug','thumbnail','author','description','created_at','cover_image'];
$vals = [$_SESSION['user']['id'],$title,preg_replace('/[^A-Za-z0-9\-]+/','-',strtolower($title)),$coverPath,$author,$description,date('Y-m-d H:i:s'),$coverPath];
if ($hasTag) { $cols[] = 'tag'; $vals[] = $tags; }

$sql = "INSERT INTO stories (".implode(',',$cols).") VALUES (".implode(',',array_fill(0,count($vals),'?')).")";
$pdo->prepare($sql)->execute($vals);
$id = $pdo->lastInsertId();
header('Location: /blogtruyen/admin/story_edit.php?id='.$id);
exit;
