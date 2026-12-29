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

## Cài đặt và chạy bản demo

Cần có Git, Node.js 22.12+ trong dòng 22 hoặc Node.js 24, npm, PHP 8.3+, Composer 2 và MySQL 8. PHP cần bật `pdo_mysql`, `mbstring`, `openssl` và `fileinfo`. Dùng `composer check-platform-reqs` để kiểm tra các extension cần thiết.

### 1. Tải mã nguồn và tạo cơ sở dữ liệu demo

```sh
git clone https://github.com/haiphamt/TravelGo.git
cd TravelGo
```

Khởi động MySQL và chạy các lệnh sau bằng tài khoản quản trị MySQL. Dùng cơ sở dữ liệu mới `travelgo_demo` để giữ nguyên dữ liệu làm việc của nhóm. Thay `MAT_KHAU_CUA_BAN` bằng mật khẩu MySQL cục bộ trước khi chạy.

```sql
CREATE DATABASE travelgo_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'travelgo_demo'@'127.0.0.1' IDENTIFIED BY 'MAT_KHAU_CUA_BAN';
GRANT ALL PRIVILEGES ON `travelgo\_demo`.* TO 'travelgo_demo'@'127.0.0.1';
```

### 2. Cài backend, tạo bảng và nạp dữ liệu

Mở terminal ở thư mục gốc của repo. Chỉ tạo `.env` và sinh khóa ứng dụng khi cài mới.

```powershell
cd backend
composer install
composer check-platform-reqs
Copy-Item .env.example .env
```

Trên macOS hoặc Linux, dùng `cp .env.example .env` để sao chép tệp cấu hình. Mở `backend/.env` và điền thông tin kết nối MySQL vừa tạo.

```dotenv
APP_ENV=local
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=travelgo_demo
DB_USERNAME=travelgo_demo
DB_PASSWORD="MAT_KHAU_CUA_BAN"
```

```sh
php artisan key:generate
php artisan migrate
php artisan db:seed --class=SubmissionDemoSeeder
php artisan serve --host=127.0.0.1 --port=8000
```

`migrate` tạo cấu trúc MySQL từ [`backend/database/migrations/`](backend/database/migrations/). [`SubmissionDemoSeeder`](backend/database/seeders/SubmissionDemoSeeder.php) nạp 7.507 địa điểm có sẵn trong dự án, gồm 50 mục Góc Địa Phương, rồi bổ sung City Garden Cafe. Seeder giữ mã địa điểm, thông tin nguồn và ghi công ảnh. Xem [danh mục](frontend/public/data/catalog.json) và [thông tin nguồn](frontend/public/data/sources.json). Hồ sơ Góc Địa Phương có nhãn tham khảo và cần đối chiếu giờ bán, vị trí với nguồn ghi trên hồ sơ.

Seeder chạy trên MySQL `travelgo_demo` với `APP_ENV=local`. Có thể chạy lại để bổ sung bản ghi còn thiếu. Seeder giữ mã, nội dung địa điểm đã có và mật khẩu đã tạo. Mở [trang kiểm tra backend](http://127.0.0.1:8000/up) để xác nhận Laravel đang chạy.

### 3. Cài và chạy frontend

Giữ terminal backend hoạt động. Mở terminal thứ hai ở thư mục gốc của repo rồi chạy các lệnh sau.

```sh
cd frontend
npm ci
npm start
```

Mở [TravelGo trên máy cục bộ](http://127.0.0.1:4200). Angular chuyển các yêu cầu `/api` tới Laravel tại cổng `8000`. Cấu hình đăng nhập Google và môi trường kiểm thử được ghi trong [hướng dẫn backend](backend/README.md).

### 4. Tài khoản và luồng demo

Lần đầu chạy seeder, terminal in mật khẩu ngẫu nhiên cho từng tài khoản mới. Lưu bảng mật khẩu để đăng nhập vào TravelGo trên máy demo.

| Email | Dùng để demo |
| --- | --- |
| `demo-traveler-a@example.invalid` | Tìm địa điểm ở TP.HCM, lưu yêu thích, tạo phòng và lập lịch trình. |
| `demo-traveler-b@example.invalid` | Tham gia phòng ở cửa sổ ẩn danh hoặc trình duyệt khác, bình chọn và gửi yêu cầu quản lý địa điểm. |
| `demo-admin@example.invalid` | Mở mục Quản trị để xét duyệt yêu cầu quản lý của khách 2. |

Để thử Chủ cơ sở, đăng nhập khách 2, mở mục **Chủ cơ sở** và gửi yêu cầu quản lý một địa điểm. Đăng nhập tài khoản quản trị ở phiên riêng để duyệt. Quay lại phiên khách 2 và mở lại mục **Chủ cơ sở** để xem địa điểm đã được cấp quyền.

### 5. Lưu lịch trình từ Phòng cùng đi

Đăng nhập hai tài khoản trên hai trình duyệt. Khách 1 tạo phòng, thêm địa điểm và mở bình chọn. Khách 2 tham gia bằng mã phòng và bỏ phiếu. Sau khi chủ phòng chốt kết quả, mỗi thành viên chọn **Lưu một bản lịch trình cá nhân** rồi mở **Lịch trình của tôi**. Tải lại trang để kiểm tra. Mỗi người sửa bản của mình độc lập. Lưu lại cùng phiên bản phòng sẽ mở bản đã có.

Cấu hình `frontend/public/itinerary-config.json` mặc định dùng `api`. Lịch trình mới gắn với tài khoản trên máy chủ. Lịch trình thử trước đây chỉ có trên trình duyệt và không tự nhập vào tài khoản.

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
