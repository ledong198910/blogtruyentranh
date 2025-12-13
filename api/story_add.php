<?php
// api/story_add.php
// Chỉ PHP, không có HTML, lưu file bằng "UTF-8 (no BOM)"

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config.php';
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user']['id'])) {
    header('Location: ../public/login.php');
    exit;
}

$user_id = (int) $_SESSION['user']['id'];
$is_admin = (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin');

// Nhận dữ liệu form
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$story_status = trim($_POST['story_status'] ?? 'ongoing');
$genres = $_POST['genres'] ?? [];
$chapter_title = trim($_POST['chapter_title'] ?? '');

if ($title === '' || $chapter_title === '') {
    die('ERROR: missing_fields');
}

// Tạo thư mục upload
$cover_dir = __DIR__ . '/../uploads/covers/';
$chapter_dir = __DIR__ . '/../uploads/chapters/';

if (!is_dir($cover_dir))
    mkdir($cover_dir, 0777, true);
if (!is_dir($chapter_dir))
    mkdir($chapter_dir, 0777, true);

// Xử lý ảnh bìa
if (!isset($_FILES['cover']) || $_FILES['cover']['error'] !== UPLOAD_ERR_OK) {
    die('ERROR: cover_missing');
}

$cover_tmp = $_FILES['cover']['tmp_name'];
$cover_name = time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', basename($_FILES['cover']['name']));
$cover_path = $cover_dir . $cover_name;

if (!move_uploaded_file($cover_tmp, $cover_path)) {
    die('ERROR: cover_upload_failed');
}

// Lưu story
// Admin: truyện được duyệt ngay (approved)
// User: truyện ở trạng thái pending chờ admin duyệt
$approval_status = $is_admin ? 'approved' : 'pending';

// Convert genres array to JSON
$genres_json = json_encode($genres);

$stmt = $conn->prepare("
    INSERT INTO stories (user_id, title, author, description, cover_image, story_status, genres, status, created_at) 
    VALUES (?, ?, ?, '', ?, ?, ?, ?, NOW())
");
$stmt->bind_param("issssss", $user_id, $title, $author, $cover_name, $story_status, $genres_json, $approval_status);
$stmt->execute();
$story_id = $stmt->insert_id;
$stmt->close();

// Tạo chương đầu
$stmt2 = $conn->prepare("
    INSERT INTO chapters (story_id, title, created_at) 
    VALUES (?, ?, NOW())
");
$stmt2->bind_param("is", $story_id, $chapter_title);
$stmt2->execute();
$chapter_id = $stmt2->insert_id;
$stmt2->close();


// ===============================
//  UPLOAD ẢNH CHƯƠNG
// ===============================
$order = 1;

if (isset($_FILES['chapter_images']) && is_array($_FILES['chapter_images']['tmp_name'])) {

    // Tạo thư mục riêng cho chương
    $chapter_path_folder = $chapter_dir . $chapter_id . "/";
    if (!is_dir($chapter_path_folder))
        mkdir($chapter_path_folder, 0777, true);

    foreach ($_FILES['chapter_images']['tmp_name'] as $idx => $tmp_name) {

        if (empty($tmp_name))
            continue;

        $orig_name = $_FILES['chapter_images']['name'][$idx] ?? 'img';
        $safe_name = time() . "_{$idx}_" . preg_replace('/[^A-Za-z0-9_\.-]/', '_', basename($orig_name));

        $target = $chapter_path_folder . $safe_name;

        if (move_uploaded_file($tmp_name, $target)) {

            // LƯU DB ĐÚNG CHUẨN
            $stmt3 = $conn->prepare("
                INSERT INTO chapter_images (chapter_id, image_path, image_order)
                VALUES (?, ?, ?)
            ");

            $relative_path = "uploads/chapters/{$chapter_id}/{$safe_name}";

            $stmt3->bind_param("isi", $chapter_id, $relative_path, $order);
            $stmt3->execute();
            $stmt3->close();

            $order++;
        }
    }
}


// Redirect
if ($is_admin) {
    // Admin thấy truyện ngay
    header("Location: ../public/story_view.php?id=" . $story_id);
} else {
    // User thường thấy trang pending
    header("Location: ../public/story_pending_notice.php?id=" . $story_id);
}
exit;

