# Hệ Thống Bình Luận Truyện - Documentation

## Tổng Quan

Hệ thống bình luận hiện đại với giao diện đẹp mắt, cho phép người dùng:
- ✅ Bình luận về chương truyện
- ✅ Thích (like) bình luận
- ✅ **Trả lời bình luận** (nested comments)
- ✅ Hiển thị badge Admin

## Tính Năng

### 1. **Giao Diện Bình Luận Hiện Đại**
- Dark theme chuyên nghiệp
- Avatar gradient đẹp mắt
- Badge phân biệt Admin
- Counter số lượng bình luận
- Nút like real-time
- **Reply form với show/hide animation**
- **Nested replies** hiển thị dưới parent comment
- Scroll to top button

### 2. **Phân Quyền**
- **User đăng nhập**: Có thể bình luận, like và trả lời
- **Admin**: Có badge đỏ "🛠 ADMIN" 
- **Guest**: Chỉ xem, không thể tương tác

### 3. **Tính Năng Like**
- Toggle like/unlike
- Real-time update số lượng like
- Lưu trữ trong bảng `comment_likes`
- Mỗi user chỉ like 1 lần

### 4. **Tính Năng Reply (MỚI!)**
- Click "💬 Trả lời" để hiện form
- Form reply xuất hiện ngay dưới comment
- Có nút "Gửi" và "Hủy"
- Replies hiển thị dưới parent comment với:
  - Avatar riêng biệt (gradient khác)
  - Indent bên trái
  - Border left màu `#21262d`
  - Không có nút reply lồng (1 level only)

## Cài Đặt

### Bước 1: Chạy Migration Database
Truy cập: `http://localhost/blogtruyen/admin/comments_migration.php`

Script sẽ tự động tạo 2 bảng:
- `comments`: Lưu bình luận (với `parent_id`)
- `comment_likes`: Lưu thông tin like

### Bước 2: Kiểm Tra Permissions
Đảm bảo user đã đăng nhập để có thể bình luận và trả lời.

## Sử Dụng

### Đọc Chương và Bình Luận
1. Truy cập trang đọc chương: `/public/chapter.php?id=[chapter_id]`
2. Kéo xuống cuối chương
3. Nhập bình luận vào textarea
4. Click "Đăng bình luận"

### Like Bình Luận
1. Click vào nút ❤️ dưới bình luận
2. Số lượng like sẽ tự động cập nhật
3. Click lần nữa để unlike

### Trả Lời Bình Luận
1. Click nút "💬 Trả lời" dưới comment
2. Form nhập reply sẽ xuất hiện
3. Nhập nội dung và click "Gửi"
4. Hoặc click "Hủy" để đóng form
5. Reply sẽ hiển thị dưới parent comment

## Database Schema

### Bảng: `comments`
```sql
- id: INT (Primary Key)
- story_id: INT (nullable)
- chapter_id: INT (nullable)
- user_id: INT (Foreign Key -> users.id)
- parent_id: INT (0 = bình luận gốc, >0 = reply)
- content: TEXT
- likes: INT (default 0)
- created_at: TIMESTAMP
```

### Bảng: `comment_likes`
```sql
- id: INT (Primary Key)
- comment_id: INT (Foreign Key -> comments.id)
- user_id: INT (Foreign Key -> users.id)
- created_at: TIMESTAMP
- UNIQUE(comment_id, user_id)
```

## API Endpoints

### POST `/public/ajax/comment_action.php`

**Thêm bình luận:**
```
action=add
chapter_id=[id]
story_id=[id]
content=[text]
```

**Like/Unlike:**
```
action=like
chapter_id=[id]
comment_id=[id]
```

**Trả lời:**
```
action=reply
chapter_id=[id]
story_id=[id]
parent_id=[parent_comment_id]
content=[text]
```

## File Đã Thay Đổi

1. ✅ `/public/chapter.php` - Trang đọc chương với reply
2. ✅ `/admin/comments_migration.php` - Migration script
3. ✅ `/public/ajax/comment_action.php` - API xử lý comments

## Giao Diện

### Màu Sắc
- Background: `#0d1117` (Dark GitHub)
- Card: `#161b22`, `#1c2128`
- Text: `#c9d1d9`
- Link/Badge: `#58a6ff`, `#f85149`
- Avatar gradient: `#667eea` → `#764ba2`
- Reply avatar: `#f093fb` → `#f5576c`

### Components
- **Header**: Tên truyện + nút quay lại
- **Chapter Images**: Hiển thị ảnh tuần tự
- **Chapter End**: "Hết Chương" với call-to-action
- **Comments Section**: Phần bình luận
- **Reply Form**: Form trả lời (ẩn/hiện)
- **Nested Replies**: Replies dưới parent
- **Scroll Top Button**: Nút cuộn lên đầu trang

## Tính Năng Sắp Có

- [ ] Upload ảnh trong comment
- [ ] Emoji picker
- [ ] Edit/Delete comment
- [ ] Report spam
- [ ] Pagination comments
- [ ] Nested replies level 2+

## Lưu Ý

- Reply chỉ 1 level (không lồng sâu)
- Click "Trả lời" sẽ ẩn các reply form khác
- Form tự focus khi mở
- Like works cho cả parent và reply comments

## Troubleshooting

**Lỗi: "Bạn cần đăng nhập"**
- Kiểm tra session
- Đảm bảo user đã login

**Lỗi: "Lỗi kết nối"**
- Kiểm tra đường dẫn API
- Xem console log trong browser

**Comments không hiển thị**
- Chạy migration script
- Kiểm tra `chapter_id` có đúng không

**Reply không hiển thị**
- Kiểm tra `parent_id > 0`
- Reload trang sau khi reply


## Cài Đặt

### Bước 1: Chạy Migration Database
Truy cập: `http://localhost/blogtruyen/admin/comments_migration.php`

Script sẽ tự động tạo 2 bảng:
- `comments`: Lưu bình luận
- `comment_likes`: Lưu thông tin like

### Bước 2: Kiểm Tra Permissions
Đảm bảo user đã đăng nhập để có thể bình luận.

## Sử Dụng

### Đọc Chương và Bình Luận
1. Truy cập trang đọc chương: `/public/chapter.php?id=[chapter_id]`
2. Kéo xuống cuối chương
3. Nhập bình luận vào textarea
4. Click "Đăng bình luận"

### Like Bình Luận
1. Click vào nút ❤️ dưới bình luận
2. Số lượng like sẽ tự động cập nhật
3. Click lần nữa để unlike

## Database Schema

### Bảng: `comments`
```sql
- id: INT (Primary Key)
- story_id: INT (nullable)
- chapter_id: INT (nullable)
- user_id: INT (Foreign Key -> users.id)
- parent_id: INT (0 = bình luận gốc)
- content: TEXT
- likes: INT (default 0)
- created_at: TIMESTAMP
```

### Bảng: `comment_likes`
```sql
- id: INT (Primary Key)
- comment_id: INT (Foreign Key -> comments.id)
- user_id: INT (Foreign Key -> users.id)
- created_at: TIMESTAMP
- UNIQUE(comment_id, user_id)
```

## API Endpoints

### POST `/public/ajax/comment_action.php`

**Thêm bình luận:**
```
action=add
chapter_id=[id]
story_id=[id]
content=[text]
```

**Like/Unlike:**
```
action=like
chapter_id=[id]
comment_id=[id]
```

**Trả lời (sắp có):**
```
action=reply
chapter_id=[id]
parent_id=[id]
content=[text]
```

## File Đã Thay Đổi

1. ✅ `/public/chapter.php` - Trang đọc chương (hoàn toàn mới)
2. ✅ `/admin/comments_migration.php` - Migration script
3. ✅ `/public/ajax/comment_action.php` - API xử lý comments (đã có sẵn)

## Giao Diện

### Màu Sắc
- Background: `#0d1117` (Dark GitHub)
- Card: `#161b22`, `#1c2128`
- Text: `#c9d1d9`
- Link/Badge: `#58a6ff`, `#f85149`
- Avatar gradient: `#667eea` → `#764ba2`

### Components
- **Header**: Tên truyện + nút quay lại
- **Chapter Images**: Hiển thị ảnh tuần tự
- **Chapter End**: "Hết Chương" với call-to-action
- **Comments Section**: Phần bình luận
- **Scroll Top Button**: Nút cuộn lên đầu trang

## Tính Năng Sắp Có

- [ ] Trả lời bình luận (nested comments)
- [ ] Upload ảnh trong comment
- [ ] Emoji picker
- [ ] Edit/Delete comment
- [ ] Report spam
- [ ] Pagination comments

## Lưu Ý

- Comment chỉ hiển thị với `parent_id = 0` (root comments)
- Cần session để xác định user
- Like được lưu vĩnh viễn trong DB
- Avatar hiện tại dùng gradient với 2 chữ cái đầu username

## Troubleshooting

**Lỗi: "Bạn cần đăng nhập"**
- Kiểm tra session
- Đảm bảo user đã login

**Lỗi: "Lỗi kết nối"**
- Kiểm tra đường dẫn API
- Xem console log trong browser

**Comments không hiển thị**
- Chạy migration script
- Kiểm tra `chapter_id` có đúng không
