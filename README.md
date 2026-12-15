# TimoRoute — Final Project Starter V4

**Hệ thống quản lý giao nhận và cảnh báo nguy cơ giao hàng trễ**  
Học phần Lập trình Web 121031 | 6 thành viên  
*Chủ động hành trình – Trọn vẹn lời hẹn.*

## Bắt đầu ở đây

- [Phân công 6 thành viên](docs/PHAN_CONG.md)
- [Sườn báo cáo và yêu cầu giảng viên](docs/SUON_BAO_CAO.md)
- [Kiến trúc, schema và kế hoạch tích hợp](docs/KIEN_TRUC.md)
- [Tiến độ, kiểm thử, nghiệm thu](docs/KE_HOACH.md)
- [Hướng dẫn làm việc GitHub](docs/GITHUB.md)
- [Notebook từng thành viên](notebooks/README.md)
- [Quy chuẩn giao diện](docs/QUY_CHUAN_GIAO_DIEN.md)
- [Khung code riêng](docs/KHUNG_CODE_MODULES.md)
- [Home PWA thử nghiệm](prototypes/home-pwa/README.txt)

**Phạm vi chốt:** PHP + MySQL + PWA; Control Tower, TimeGuard, Delivery Journey, Route Lab, TimoRoute Pocket và Experience Studio. Giữ nguyên thiết kế Home gốc. Link HTTPS + QR là mục tiêu trình diễn, chỉ công bố sau kiểm thử. Không AI/GPS thật/app native.

**Trạng thái:** mã PHP/SQL nền tảng v1.1 Experience đã được giữ lại. PWA Home nằm riêng trong `prototypes/home-pwa`, chưa tích hợp website thật. Notebook là mẫu công việc, không phải kết quả đã hoàn thành. Chưa nghiệm thu MySQL thật, PWA, hosting hoặc bảo mật sản xuất. Không dùng tài khoản demo khi deploy công khai.

## Hướng dẫn chạy bản nền tảng

Bản nền tảng v1.1 cho nhóm 6 sinh viên môn Lập trình Web 121031. PHP 8+, MySQL/MariaDB (PDO), HTML/CSS/JS thuần. Không cần Composer, npm, API hoặc Internet để chạy nội bộ.

### A. Chạy đúng yêu cầu của thầy (XAMPP + MySQL)
1. Giải nén thư mục TimoRoute vào `C:\xampp\htdocs\TimoRoute` (không lồng hai thư mục cùng tên).
2. Mở XAMPP Control Panel, Start Apache và MySQL. Nếu xung đột cổng, điều chỉnh URL hoặc cấu hình phù hợp.
3. Mở `http://localhost/phpmyadmin`, chọn Import, chọn `database/timoroute.sql` rồi Go. SQL tạo database timoroute_db, 5 bảng, tài khoản và vận đơn mẫu. Dùng database mới dành riêng cho đồ án.
4. Kiểm tra `app/config.php`: mặc định 127.0.0.1:3306, root, mật khẩu trống (chỉ XAMPP local). Sửa nếu máy có cấu hình khác. Đảm bảo PHP bật pdo_mysql, fileinfo. Apache cần quyền ghi thư mục storage; upload_max_filesize >= 3M, post_max_size >= 16M nếu gửi đủ 5 ảnh.
5. Mở `http://localhost/TimoRoute/public/`. Không dùng Live Server để chạy PHP.
6. Đăng nhập với tài khoản mẫu dưới đây. Khi đã hoạt động, nhóm tự kiểm thử toàn bộ checklist ở docs/PHAN_CONG.md.

| Vai trò | Email | Mật khẩu demo |
|---|---|---|
| Admin | admin@timo.test | Timo@12345 |
| Nhân viên | shipper@timo.test | Timo@12345 |
| Khách hàng | customer@timo.test | Timo@12345 |

### B. Chạy thử nhanh bằng PHP, không cần database (chỉ để xem trước)
Mở terminal tại thư mục TimoRoute. PowerShell Windows:
```powershell
$env:TIMO_DRIVER='demo'
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public
```
Mở http://127.0.0.1:8000. Tắt bằng Ctrl+C. Dữ liệu thử lưu ở storage/demo.json; xóa file này khi server đã tắt để tạo lại dữ liệu mẫu. Chế độ demo không đáp ứng tiêu chí MySQL của bài nộp; phải dùng A khi bảo vệ. Nếu php đã có PATH, có thể dùng php thay đường dẫn. Linux/macOS: `TIMO_DRIVER=demo php -S 127.0.0.1:8000 -t public`.

### C. Luồng demo đề xuất
Khách hàng tạo đơn -> Admin mở chi tiết và phân công nhân viên -> nhân viên đăng nhập, xem đơn được giao, cập nhật Đang giao -> upload 2 ảnh -> xác nhận Đã giao -> khách hàng kiểm tra lịch sử; Admin theo dõi thống kê. Tạo thêm đơn có hạn trong 24 giờ và đơn quá hạn để demo cảnh báo. Bản đồ Route Lab: chạy/dừng/đặt lại/kéo tiến độ xe; sơ đồ mô phỏng, không phải tuyến đường thật hoặc GPS. Fetch API cập nhật trạng thái ở chi tiết mỗi 15 giây khi mở trang. Dashboard tính tỷ lệ đúng hạn trên các đơn đã giao. Mọi dữ liệu mẫu là giả lập.

### D. Cấu trúc và giới hạn
- public/index.php: điểm vào, điều hướng theo page, và các view HTML (bản đầu chưa tách MVC hoàn toàn).
- app/Store.php: lớp truy cập dữ liệu; app/actions.php: xử lý POST và nghiệp vụ; app/helpers.php: hàm hỗ trợ; app/seed.php: dữ liệu demo; app/config.php: kết nối.
- public/assets: CSS responsive, JS, logo và minh họa SVG tự thiết kế; storage: ảnh và dữ liệu demo (ngoài public); database: SQL; docs: kế hoạch nhóm.
- Bảo mật cơ bản: prepared statement, password_hash/password_verify, kiểm tra quyền trên server, CSRF, escape đầu ra, kiểm tra MIME upload, giới hạn ảnh, phục vụ ảnh qua PHP. Không phải hệ thống sản xuất đã audit. Đổi/xóa tài khoản demo, dùng HTTPS, cấu hình secrets môi trường, rate limiting, kiểm tra giao dịch DB và đặt DocumentRoot trỏ public nếu deploy. Không công khai thư mục app/database/storage. .htaccess hỗ trợ Apache khi AllowOverride được bật.
- Chỉ cảnh báo theo quy tắc thời gian; không phải Machine Learning. Không có GPS, bản đồ địa lý thật, app mobile riêng, email tự động hay push notification.
- Đã lint PHP và JS; thử luồng HTTP trên chế độ demo. Môi trường tạo file không có MySQL/PDO MySQL nên chưa chạy tích hợp database thật. Cần kiểm thử XAMPP trước khi nộp; không coi bản này là bài đã nghiệm thu.
- Dùng GitHub theo phân công: main giữ ổn định, mỗi module nhánh riêng, PR và review. Không đưa dữ liệu thật, mật khẩu sản xuất hoặc ảnh cá nhân vào Git.

### E. Experience Studio (v1.1)
Bấm Mobile Experience trên trang chủ hoặc trang quản trị; hoặc mở public/experience.php trên cùng máy chủ PHP. Khung iframe dùng chung phiên đăng nhập và dữ liệu; có chế độ điện thoại, tablet, laptop, xoay, đổi nền, toàn màn hình. Đây là mô phỏng viewport, không phải thiết bị vật lý hoặc GPS thật. Khi deploy, chỉ cho phép iframe cùng origin.
