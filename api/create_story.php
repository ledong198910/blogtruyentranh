<?php
header("Content-Type: application/json");
require_once "../config.php";

$title = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$author = trim($_POST["author"] ?? "");

if ($title == "" || $description == "") {
    echo json_encode(["error" => "Missing data"]);
    exit;
}

/* Upload ảnh bìa */
$cover = null;
if (!empty($_FILES["cover"]["name"])) {
    $filename = time() . "_" . basename($_FILES["cover"]["name"]);
    $target = "../uploads/story/" . $filename;

    if (move_uploaded_file($_FILES["cover"]["tmp_name"], $target)) {
        $cover = $filename;
    }
}

$sql = "INSERT INTO stories (title, description, author, cover_image, created_at) 
        VALUES (?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $title, $description, $author, $cover);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "story_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode(["error" => "Insert failed"]);
}
