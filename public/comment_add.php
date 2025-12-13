<?php
session_start();
require "../config.php";

$user_id = $_SESSION["user"]["id"] ?? 0;
if (!$user_id) { echo "NOT_LOGIN"; exit; }

$story_id   = intval($_POST["story_id"]);
$chapter_id = intval($_POST["chapter_id"]);
$content    = trim($_POST["content"]);
$parent_id  = intval($_POST["parent_id"]);

if ($content == "") { echo "EMPTY"; exit; }

$sql = "INSERT INTO comments(story_id, chapter_id, user_id, parent_id, content, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())";
$pdo->prepare($sql)->execute([$story_id, $chapter_id, $user_id, $parent_id, $content]);

echo "OK";
