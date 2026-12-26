<p align="center">
  <a href="https://www.uit.edu.vn/">
    <img src="https://i.imgur.com/WmMnSRt.png" alt="Trường Đại học Công nghệ Thông tin" width="280">
  </a>
</p>

# TravelGo

**Link web TravelGo** · [trytravelgo.vercel.app](https://trytravelgo.vercel.app/)

TravelGo là ứng dụng web để khám phá địa điểm tại TP. Hồ Chí Minh, cùng bạn bè chọn điểm ghé và lưu lịch trình cá nhân.

**Học phần IS207.R11 · Phát triển ứng dụng web**  
**Giảng viên hướng dẫn** · ThS. Tạ Việt Phương

## Chức năng

| Vai trò | Chức năng |
| --- | --- |
| Người dùng | Tìm và lọc địa điểm, xem bản đồ, lưu yêu thích, viết đánh giá, góp ý thông tin địa điểm, tạo hoặc tham gia phòng bình chọn và lưu lịch trình cá nhân. |
| Chủ cơ sở | Gửi yêu cầu quản lý địa điểm. Sau khi được cấp quyền, có thể đề xuất cập nhật hồ sơ và phản hồi đánh giá. |
| Quản trị viên | Theo dõi thống kê và xét duyệt đề xuất địa điểm, yêu cầu cấp quyền, cập nhật hồ sơ và báo cáo đánh giá. |

Người dùng có thể lập lịch trình thủ công hoặc xem trước gợi ý từ danh mục TravelGo. Tính năng gợi ý hiện dùng bộ cung cấp mô phỏng. Lịch trình có thể mở chỉ đường bằng liên kết Google Maps.

## Công nghệ sử dụng

| Thành phần | Công nghệ |
| --- | --- |
| Giao diện | Angular 21, TypeScript 5.9, RxJS, PrimeNG, Tailwind CSS |
| Máy chủ | PHP 8.3+, Laravel 13, REST API |
| Cơ sở dữ liệu | MySQL 8, Eloquent ORM, Laravel migrations |
| Xác thực | Phiên web Laravel, CSRF, Google OAuth tùy cấu hình |
| Bản đồ | Leaflet, OpenStreetMap |
| Kiểm thử | Node.js Test Runner, PHPUnit, Playwright |
| Quản lý thư viện | npm cho frontend, Composer cho backend |

Mã giao diện nằm trong [`frontend/`](frontend/), mã API và migration nằm trong [`backend/`](backend/).

## Chạy trên máy cục bộ

Cần có Git, Node.js 22.12+ trong dòng 22 hoặc Node.js 24, npm, PHP 8.3+, Composer 2 và MySQL 8. PHP cần bật `pdo_mysql`, `mbstring`, `openssl` và `fileinfo`. Dùng `composer check-platform-reqs` để kiểm tra các extension cần thiết.

### 1. Tải mã nguồn và tạo cơ sở dữ liệu

```sh
git clone https://github.com/haiphamt/TravelGo.git
cd TravelGo
```

Khởi động MySQL và chạy các lệnh sau bằng tài khoản quản trị MySQL. Thay `MAT_KHAU_CUA_BAN` bằng mật khẩu cục bộ trước khi chạy.

```sql
CREATE DATABASE travelgo_dev CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'travelgo_dev'@'127.0.0.1' IDENTIFIED BY 'MAT_KHAU_CUA_BAN';
GRANT ALL PRIVILEGES ON `travelgo\_dev`.* TO 'travelgo_dev'@'127.0.0.1';
```

### 2. Cài và chạy backend

Mở terminal ở thư mục gốc của repo. Chỉ tạo `.env` và sinh khóa ứng dụng khi cài mới.

```powershell
cd backend
composer install
composer check-platform-reqs
Copy-Item .env.example .env
```

Trên macOS hoặc Linux, dùng `cp .env.example .env` để sao chép tệp cấu hình. Mở `backend/.env` và điền thông tin kết nối MySQL vừa tạo.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=travelgo_dev
DB_USERNAME=travelgo_dev
DB_PASSWORD="MAT_KHAU_CUA_BAN"
```

```sh
php artisan key:generate
php artisan migrate
php artisan db:seed --class=CafeCoverSeeder
php artisan serve --host=127.0.0.1 --port=8000
```

Mở [trang kiểm tra backend](http://127.0.0.1:8000/up) để xác nhận Laravel đang chạy. Seeder thêm **City Garden Cafe** vào cơ sở dữ liệu mới để thử tìm kiếm, xem chi tiết và thêm địa điểm vào lịch trình. Danh mục đầy đủ cần được nhập riêng vào MySQL.

### 3. Cài và chạy frontend

Giữ terminal backend hoạt động. Mở terminal thứ hai ở thư mục gốc của repo rồi chạy các lệnh sau.

```sh
cd frontend
npm ci
npm start
```

Mở [TravelGo trên máy cục bộ](http://127.0.0.1:4200). Angular chuyển các yêu cầu `/api` tới Laravel tại cổng `8000`. Bạn có thể đăng ký bằng email để thử chức năng tài khoản. Cấu hình đăng nhập Google và cơ sở dữ liệu kiểm thử có trong [hướng dẫn backend](backend/README.md).

## Kiểm thử và đóng gói

| Lệnh | Thư mục | Mục đích |
| --- | --- | --- |
| `npm test` | `frontend/` | Chạy bộ kiểm thử frontend. |
| `npm run build` | `frontend/` | Đóng gói Angular vào `frontend/dist/travelgo/browser/`. |
| `php artisan test` | `backend/` | Chạy PHPUnit trên cơ sở dữ liệu MySQL riêng `travelgo_test`. |

Chuẩn bị `travelgo_test` và `.env.testing` theo [hướng dẫn backend](backend/README.md#phpunit-trên-mysql) trước khi chạy PHPUnit.

## Thành viên nhóm

| STT | MSSV | Họ và tên | GitHub | Email |
| --- | --- | --- | --- | --- |
| 1 | 24520442 | Phạm Tuấn Hải | [haiphamt](https://github.com/haiphamt) | 24520442@gm.uit.edu.vn |
| 2 | 24520013 | Nguyễn Thị Quỳnh Hân | [QuynhHan486](https://github.com/QuynhHan486) | nguyenhan04081999@gmail.com |
| 3 | 24520306 | Phạm Công Định | [Dingglebell](https://github.com/Dingglebell) | dinhphmlp@gmail.com |
| 4 | 24520486 | Chung Minh Hiếu | [chungminhhieu2311-collab](https://github.com/chungminhhieu2311-collab) | chungminhhieu2311@gmail.com |
| 5 | 24520495 | Lê Nguyễn Hữu Hiếu | [lihanhutiu](https://github.com/lihanhutiu) | huuhieu1209@gmail.com |
| 6 | 24520708 | Triệu Quang Huy | [1can5ez](https://github.com/1can5ez) | 24520708@gm.uit.edu.vn |
