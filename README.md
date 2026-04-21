# Họ tên: Nguyễn Đức Dương
# Mã sinh viên: 23810310091
# Lớp: D18CNPM2

## Chức năng đăng nhập bằng Google và Facebook trong Laravel

Hệ thống cho phép người dùng đăng nhập nhanh thông qua Google và Facebook sử dụng Laravel Socialite.

### 1. Yêu cầu hệ thống
- PHP >= 8.2
- Composer
- MySQL hoặc SQLite

### 2. Hướng dẫn cài đặt

1. **Clone project và cài đặt dependency:**
   ```bash
   composer install
   ```

2. **Cấu hình file .env:**
   - Cấu hình database cho MySQL (XAMPP):
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=social_login_db
     DB_USERNAME=root
     DB_PASSWORD=
     ```
   - **Lưu ý:** Bạn cần mở XAMPP, bật MySQL và tạo một database tên là `social_login_db` trong phpMyAdmin trước khi chạy migration.
    - Thêm các thông số Google và Facebook (Cổng 8001):
      ```env
      GOOGLE_CLIENT_ID=your_client_id
      GOOGLE_CLIENT_SECRET=your_client_secret
      GOOGLE_REDIRECT_URL=http://localhost:8001/auth/google/callback

      FACEBOOK_CLIENT_ID=your_client_id
      FACEBOOK_CLIENT_SECRET=your_client_secret
      FACEBOOK_REDIRECT_URL=http://localhost:8001/auth/facebook/callback
      ```

3. **Chạy Migration:**
   ```bash
   php artisan migrate
   ```

4. **Khởi động Server (Sử dụng cổng 8001):**
   ```bash
   php artisan serve --port=8001
   ```
   Truy cập: [http://localhost:8001/login](http://localhost:8001/login)

### 3. Thông tin sinh viên thực hiện
- **Họ và tên:** Nguyễn Đức Dương
- **Mã sinh viên:** 23810310091
- **Lớp:** D18CNPM2
- **Đề tài:** Tích hợp đăng nhập bên thứ ba (Google, Facebook) vào ứng dụng Laravel.

### 4. Các tính năng đã hoàn thành
- [x] Tích hợp Laravel Socialite cho Google & Facebook.
- [x] Tự động tạo/cập nhật người dùng vào Database.
- [x] Giao diện Đăng nhập & Dashboard hiện đại, phản hồi tốt.
- [x] Xử lý lỗi SSL và Cấu hình Redirect URI trên đa cổng.
- [x] Chức năng Đăng xuất an toàn.

### 5. Cách cấu hình Google & Facebook OAuth

#### Google OAuth:
1. Truy cập [Google Cloud Console](https://console.cloud.google.com/).
2. Tạo dự án mới.
3. Vào "APIs & Services" > "Credentials".
4. Tạo "OAuth client ID" (Loại Web application).
5. Thêm URI điều hướng: `http://localhost:8001/auth/google/callback`.
6. Copy Client ID và Client Secret vào file `.env`.

#### Facebook OAuth:
1. Truy cập [Facebook Developers](https://developers.facebook.com/).
2. Tạo ứng dụng mới (Loại "Cài đặt đăng nhập Facebook").
3. Vào "Cài đặt" > "Cơ bản" để lấy App ID và App Secret.
4. Vào "Đăng nhập Facebook" > "Cài đặt", thêm URI điều hướng: `http://localhost:8001/auth/facebook/callback`.
5. Copy App ID và App Secret vào file `.env`.

### 4. Demo chức năng
- **Đăng nhập Google:** Người dùng nhấn nút "Tiếp tục với Google", hệ thống chuyển hướng sang Google để xác thực, sau đó quay lại dashboard và hiển thị thông tin.
- **Đăng nhập Facebook:** Tương tự như Google.
- **Xử lý lỗi:** Nếu người dùng từ chối quyền hoặc lỗi token, hệ thống sẽ quay lại trang login kèm thông báo lỗi.
