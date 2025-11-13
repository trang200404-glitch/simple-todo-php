# Simple To-Do List Application

**Ứng dụng quản lý công việc cá nhân đơn giản**  
Xây dựng bằng **PHP thuần + MySQL + PDO + Bootstrap 5**

---

## Mục tiêu (theo đề bài)

1. Áp dụng kiến thức PHP để xây dựng ứng dụng web động.  
2. Thực hành làm việc với MySQL để lưu trữ dữ liệu.  
3. Triển khai tính năng Xác thực người dùng (Authentication) cơ bản:  
   - Đăng ký  
   - Đăng nhập  
   - Đăng xuất  
4. Thực hành kỹ năng tổ chức mã nguồn và bảo mật cơ bản (băm mật khẩu, chống SQL Injection).

---

## Cấu trúc cơ sở dữ liệu

### 1. Bảng `users` (Quản lý người dùng)
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | ID tự động |
| `username` | VARCHAR(50), UNIQUE | Tên đăng nhập |
| `password` | VARCHAR(255) | Mật khẩu đã băm (HASHED) |
| `email` | VARCHAR(100), UNIQUE, NULL | Email (tùy chọn) |
| `created_at` | DATETIME, DEFAULT CURRENT_TIMESTAMP | Thời gian tạo |

### 2. Bảng `tasks` (Quản lý công việc)
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | ID công việc |
| `user_id` | INT, FOREIGN KEY → `users.id` | Liên kết với người dùng |
| `title` | VARCHAR(255), NOT NULL | Tiêu đề công việc |
| `description` | TEXT, NULL | Mô tả chi tiết |
| `due_date` | DATE, NULL | Ngày hết hạn |
| `status` | ENUM('pending', 'in_progress', 'completed'), DEFAULT 'pending' | Trạng thái |
| `created_at` | DATETIME, DEFAULT CURRENT_TIMESTAMP | Thời gian tạo |

---

## Tính năng xác thực (Authentication)

| Trang | Chức năng |
|------|----------|
| `register.php` | Đăng ký tài khoản mới. Dùng `password_hash()` để băm mật khẩu. |
| `login.php` | Đăng nhập bằng username/password. Dùng `password_verify()` để kiểm tra. Lưu `user_id` vào Session. |
| `logout.php` | Hủy Session và chuyển hướng về trang đăng nhập. |
| **Kiểm tra truy cập** | Tất cả trang quản lý công việc đều kiểm tra Session. Nếu chưa đăng nhập → chuyển hướng về `login.php`. |

---

## Tính năng quản lý công việc (CRUD)

Sau khi đăng nhập → truy cập `index.php` (Dashboard)

| Chức năng | Mô tả |
|---------|------|
| **C - Create** | Thêm công việc mới (Tiêu đề, Mô tả, Ngày hết hạn). Liên kết với `user_id` hiện tại. |
| **R - Read** | Hiển thị danh sách công việc **chỉ của người dùng hiện tại**. Hỗ trợ **sắp xếp** (theo ngày hết hạn) và **lọc** (theo trạng thái). |
| **U - Update** | Sửa công việc (Tiêu đề, Mô tả, Ngày hết hạn, Trạng thái). Có nút **"Hoàn thành"**. |
| **D - Delete** | Xóa công việc khỏi CSDL. |

---

## Yêu cầu kỹ thuật (đã đáp ứng đầy đủ)

| Yêu cầu | Đã làm |
|--------|-------|
| PHP thuần, không dùng Framework | Yes |
| Kết nối CSDL bằng PDO | Yes (Prepared Statements) |
| Bảo mật: | |
| → Chống SQL Injection | Yes (Prepared Statements) |
| → Băm mật khẩu | Yes (`password_hash()` + `password_verify()`) |
| Giao diện | Yes Dùng **Bootstrap 5** (sạch sẽ, responsive) |
| Tổ chức mã nguồn | Yes |
| → `config/database.php` | Kết nối CSDL |
| → `includes/auth.php` | Xử lý đăng nhập/đăng ký |
| → `includes/header.php`, `footer.php` | Giao diện chung |

---

## Cấu trúc thư mục
