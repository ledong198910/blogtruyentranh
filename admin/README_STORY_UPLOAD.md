# Hướng Dẫn Sử Dụng Hệ Thống Đăng Truyện

## Tính Năng Mới

### 1. Giao diện đăng truyện hiện đại
- **Dark Theme**: Giao diện tối hiện đại, dễ nhìn
- **Drag & Drop**: Kéo thả ảnh bìa và ảnh chương
- **Thể loại đa dạng**: Chọn nhiều thể loại cho truyện
- **Trạng thái truyện**: Đang cập nhật / Đã hoàn thành

### 2. Phân quyền User - Admin

#### **User thường:**
- Có thể đăng truyện mới
- Truyện sau khi đăng sẽ ở trạng thái **PENDING** (Chờ duyệt)
- Truyện chỉ hiển thị trên trang chủ sau khi admin phê duyệt
- Sau khi đăng, user sẽ thấy trang thông báo "Truyện đang chờ duyệt"

#### **Admin:**
- Có thể đăng truyện mới
- Truyện của admin được tự động **APPROVED** (Đã duyệt)
- Truyện hiển thị ngay trên trang chủ
- Có quyền duyệt/hủy truyện của user khác

### 3. Các trường dữ liệu mới

1. **Tên truyện** (bắt buộc)
2. **Tác giả / Nhóm dịch** (tùy chọn)
3. **Trạng thái** (Đang cập nhật / Đã hoàn thành)
4. **Thể loại**: Chọn nhiều thể loại
5. **Ảnh bìa** (bắt buộc)
6. **Nội dung chương**: Tải ảnh lẻ / PDF / Link URL

## Cách Sử Dụng

### Đăng Truyện Mới

1. Truy cập `/public/story_add.php`
2. Điền thông tin truyện
3. Upload ảnh bìa (click hoặc kéo thả)
4. Thêm nội dung chương đầu tiên
5. Nhấn "Hoàn tất & Lưu"

### Chạy Migration Database

Truy cập `/admin/db_migration.php` để thêm các cột mới:
- `author` 
- `story_status`
- `genres`

## File Đã Thay Đổi

1. `/public/story_add.php` - Giao diện mới
2. `/api/story_add.php` - Backend
3. `/public/story_pending_notice.php` - Trang thông báo
4. `/config/db.php` - Thêm MySQLi
5. `/admin/db_migration.php` - Migration script
