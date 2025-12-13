<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Check login
if (!isset($_SESSION['user']['id'])) {
    header('Location: login.php');
    exit;
}

$is_admin = (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Truyện Mới - Blog Truyện Tranh</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0d1117;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            color: #c9d1d9;
            min-height: 100vh;
            padding: 20px;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: transparent;
            border: none;
            color: #8b949e;
            font-size: 24px;
            cursor: pointer;
            padding: 5px 10px;
        }

        .close-btn:hover {
            color: #fff;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            background: #161b22;
            border-radius: 12px;
            padding: 30px;
            position: relative;
        }

        h1 {
            color: #fff;
            font-size: 20px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #c9d1d9;
            font-size: 13px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            background: #0d1117;
            border: 1px solid #30363d;
            border-radius: 6px;
            padding: 10px 12px;
            color: #c9d1d9;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            border-color: #58a6ff;
        }

        input[type="text"]::placeholder,
        textarea::placeholder {
            color: #6e7681;
        }

        textarea {
            resize: vertical;
            min-height: 60px;
        }

        /* Status Radio Buttons */
        .status-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-option input[type="radio"] {
            width: 16px;
            height: 16px;
            accent-color: #fff;
        }

        .radio-option label {
            margin: 0;
            font-size: 13px;
            cursor: pointer;
        }

        /* Genres */
        .genres-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .genre-tag {
            background: #21262d;
            border: 1px solid #30363d;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 12px;
            color: #c9d1d9;
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
        }

        .genre-tag:hover {
            border-color: #58a6ff;
            background: #1c2128;
        }

        .genre-tag.active {
            background: #58a6ff;
            border-color: #58a6ff;
            color: #fff;
        }

        .genre-tag input[type="checkbox"] {
            display: none;
        }

        /* Cover Upload */
        .cover-upload {
            margin-top: 8px;
            border: 2px dashed #30363d;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            background: #0d1117;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .cover-upload:hover {
            border-color: #58a6ff;
            background: #161b22;
        }

        .cover-upload.dragover {
            border-color: #58a6ff;
            background: #1c2128;
        }

        .cover-upload i {
            font-size: 48px;
            color: #6e7681;
            margin-bottom: 10px;
        }

        .cover-upload p {
            color: #8b949e;
            font-size: 13px;
            margin-top: 10px;
        }

        .cover-upload .hint {
            font-size: 11px;
            color: #6e7681;
            margin-top: 5px;
        }

        .cover-upload input[type="file"] {
            display: none;
        }

        .cover-preview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 6px;
        }

        /* Chapter Section */
        .chapter-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #21262d;
        }

        .chapter-section h2 {
            font-size: 16px;
            color: #fff;
            margin-bottom: 15px;
            font-weight: 600;
        }

        /* Upload Tabs */
        .upload-tabs {
            display: flex;
            gap: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
        }

        .tab-btn {
            flex: 1;
            background: #21262d;
            border: 1px solid #30363d;
            border-radius: 6px;
            padding: 8px 12px;
            color: #8b949e;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-btn:hover {
            background: #2d333b;
        }

        .tab-btn.active {
            background: #0d1117;
            border-color: #58a6ff;
            color: #58a6ff;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Images Upload Area */
        .images-upload {
            border: 2px dashed #30363d;
            border-radius: 8px;
            padding: 30px 20px;
            text-align: center;
            background: #0d1117;
            cursor: pointer;
            transition: all 0.3s;
        }

        .images-upload:hover {
            border-color: #58a6ff;
            background: #1c2128;
        }

        .images-upload input[type="file"] {
            display: none;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            background: linear-gradient(90deg, #7c4dff, #651fff);
            border: none;
            border-radius: 8px;
            padding: 12px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(124, 77, 255, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Character count */
        .char-count {
            font-size: 11px;
            color: #6e7681;
            text-align: right;
            margin-top: 4px;
        }

        /* Selected files preview */
        .selected-files {
            margin-top: 10px;
            font-size: 12px;
            color: #8b949e;
        }

        .file-item {
            background: #21262d;
            padding: 6px 10px;
            border-radius: 4px;
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .file-item button {
            background: none;
            border: none;
            color: #f85149;
            cursor: pointer;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="container">
        <button class="close-btn" onclick="window.location.href='index.php'">✕</button>

        <h1>Đăng Truyện Mới</h1>

        <form action="../api/story_add.php" method="POST" enctype="multipart/form-data" id="storyForm">

            <!-- Title -->
            <div class="form-group">
                <label for="title">Tên truyện</label>
                <input type="text" id="title" name="title" placeholder="Nhập tên truyện..." required>
            </div>

            <!-- Author/Translator -->
            <div class="form-group">
                <label for="author">Tác giả / Nhóm dịch</label>
                <input type="text" id="author" name="author" placeholder="Nhập tên tác giả...">
            </div>

            <!-- Status -->
            <div class="form-group">
                <label>Trạng thái</label>
                <div class="status-group">
                    <div class="radio-option">
                        <input type="radio" id="status-ongoing" name="story_status" value="ongoing" checked>
                        <label for="status-ongoing">Đang cập nhật</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="status-completed" name="story_status" value="completed">
                        <label for="status-completed">Đã hoàn thành</label>
                    </div>
                </div>
            </div>

            <!-- Genres -->
            <div class="form-group">
                <label>Thể loại (Genres)</label>
                <div class="genres-grid">
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="action">Hành Động
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="adventure">Phiêu Lưu
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="comedy">Hài Hước
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="scifi">Khoa Học
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="mystery">Giả Tưởng
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="horror">Hậu Cung
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="romance">Lịch Sử
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="drama">Kinh Dị
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="fantasy">Võ Thuật
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="school">Cơ Khí
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="martial">Bí Ẩn
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="mecha">Tâm Lý
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="tragedy">Tình Cảm
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="sports">Học Đường
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="other">Trinh Thám
                    </label>
                    <label class="genre-tag">
                        <input type="checkbox" name="genres[]" value="other2">Đời Thường
                    </label>
                </div>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Ảnh bìa (Tối đa 700x1200px)</label>
                <div class="cover-upload" id="coverUploadArea">
                    <div style="font-size: 48px;">🖼️</div>
                    <p><strong>Nhấn để chọn ảnh bìa</strong></p>
                    <p class="hint">Hoặc kéo ảnh vào đây để tải lên</p>
                    <input type="file" id="coverInput" name="cover" accept="image/*" required>
                </div>
                <img id="coverPreview" class="cover-preview" style="display:none;">
            </div>

            <!-- Chapter Section -->
            <div class="chapter-section">
                <h2>Nội dung chương</h2>

                <div class="form-group">
                    <label for="chapter_title">Tên chương</label>
                    <input type="text" id="chapter_title" name="chapter_title" value="Chương 1" required>
                </div>

                <div class="upload-tabs">
                    <button type="button" class="tab-btn active" data-tab="images">Tải Ảnh Lẻ</button>
                    <button type="button" class="tab-btn" data-tab="pdf">Tải file PDF</button>
                    <button type="button" class="tab-btn" data-tab="url">Link Ảnh (URL)</button>
                </div>

                <!-- Tab: Upload Images -->
                <div class="tab-content active" id="tab-images">
                    <label>Chọn ảnh các trang</label>
                    <div class="images-upload" id="imagesUploadArea">
                        <div style="font-size: 32px; margin-bottom: 10px;">📁</div>
                        <p style="color: #8b949e; font-size: 13px;">Nhấn để chọn hoặc kéo thả ảnh vào đây</p>
                        <input type="file" id="chapterImagesInput" name="chapter_images[]" accept="image/*" multiple>
                    </div>
                    <div id="selectedFiles" class="selected-files"></div>
                </div>

                <!-- Tab: Upload PDF -->
                <div class="tab-content" id="tab-pdf">
                    <label>Tải file PDF</label>
                    <input type="file" name="chapter_pdf" accept=".pdf"
                        style="width: 100%; padding: 10px; background: #0d1117; border: 1px solid #30363d; border-radius: 6px; color: #c9d1d9;">
                </div>

                <!-- Tab: URL -->
                <div class="tab-content" id="tab-url">
                    <label>Link ảnh (mỗi link một dòng)</label>
                    <textarea name="chapter_urls" rows="5" placeholder="https://example.com/image1.jpg
https://example.com/image2.jpg"></textarea>
                </div>
            </div>

            <button type="submit" class="submit-btn">Hoàn tất & Lưu</button>
        </form>
    </div>

    <script>
        // Genre tag toggle
        document.querySelectorAll('.genre-tag').forEach(tag => {
            tag.addEventListener('click', function (e) {
                if (e.target.tagName !== 'INPUT') {
                    const checkbox = this.querySelector('input[type="checkbox"]');
                    checkbox.checked = !checkbox.checked;
                }
                this.classList.toggle('active', this.querySelector('input').checked);
            });
        });

        // Cover upload - click
        document.getElementById('coverUploadArea').addEventListener('click', () => {
            document.getElementById('coverInput').click();
        });

        document.getElementById('coverInput').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('coverPreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

        // Cover upload - drag & drop
        const coverArea = document.getElementById('coverUploadArea');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            coverArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            coverArea.addEventListener(eventName, () => coverArea.classList.add('dragover'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            coverArea.addEventListener(eventName, () => coverArea.classList.remove('dragover'), false);
        });

        coverArea.addEventListener('drop', function (e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            document.getElementById('coverInput').files = files;

            if (files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('coverPreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(files[0]);
            }
        });

        // Chapter images upload - click
        document.getElementById('imagesUploadArea').addEventListener('click', () => {
            document.getElementById('chapterImagesInput').click();
        });

        document.getElementById('chapterImagesInput').addEventListener('change', function (e) {
            const files = e.target.files;
            const container = document.getElementById('selectedFiles');
            container.innerHTML = '';

            if (files.length > 0) {
                container.innerHTML = `<p style="margin-bottom: 8px;">Đã chọn ${files.length} ảnh:</p>`;
                for (let i = 0; i < files.length; i++) {
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-item';
                    fileItem.innerHTML = `
                <span>📄 ${files[i].name}</span>
                <span>${(files[i].size / 1024).toFixed(1)} KB</span>
            `;
                    container.appendChild(fileItem);
                }
            }
        });

        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const targetTab = this.dataset.tab;

                // Remove active class from all
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

                // Add active to target
                this.classList.add('active');
                document.getElementById('tab-' + targetTab).classList.add('active');
            });
        });
    </script>

</body>

</html>