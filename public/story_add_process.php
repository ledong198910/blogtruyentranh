<?php
require_once "../config.php";
require_once "../includes/check_login.php"; // có $_SESSION["user"]

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Đăng truyện + Chương đầu</title>
<link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>

<div class="container" style="max-width:900px;margin:40px auto;background:#111;padding:30px;border-radius:10px;color:#fff;">
    <h2>📘 Đăng truyện + Chương đầu</h2>

    <!-- FORM ĐĂNG TRUYỆN -->
    <form action="../api/story_add.php" 
          method="POST" 
          enctype="multipart/form-data"
          style="margin-top:20px;">

        <label>Tiêu đề truyện *</label>
        <input type="text" name="title" required>

        <label>Mô tả</label>
        <textarea name="description"></textarea>

        <label>Ảnh bìa *</label>
        <input type="file" name="cover" accept="image/*" required>

        <hr style="margin:20px 0;border-color:#333;">

        <h3>Chương đầu tiên</h3>

        <label>Tiêu đề chương *</label>
        <input type="text" name="chapter_title" required value="Chương 1">

        <label>Ảnh chương (nhiều ảnh) *</label>
        <input type="file" name="chapter_images[]" accept="image/*" multiple required>

        <button type="submit" 
                style="margin-top:20px;background:#007bff;border:none;padding:10px 20px;border-radius:6px;color:#fff;cursor:pointer;">
            Gửi / Đăng
        </button>
    </form>

</div>

</body>
</html>
