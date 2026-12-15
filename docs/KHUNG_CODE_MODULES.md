# Phân vùng code TimoRoute

Các file mới là khung phát triển, chưa được gắn vào router hiện tại. TODO chưa hoàn thành phải được kiểm thử; các hàm PHP chưa triển khai ném LogicException thay vì báo thành công giả.

## TV1 – Nhóm trưởng
- `app/modules/tv01_core/Contract.php`: Hoàn thiện kết nối Store, kiểm tra schema, quy ước role/trạng thái và transaction; migration do TV1 duyệt.
- `app/modules/tv01_core/ModuleRegistry.php`: Chốt route/action, review PR, tích hợp tuần tự; không kích hoạt handler chưa hoàn thành.
- `app/modules/tv01_core/ExperienceView.php`: Tái sử dụng experience.php, kiểm thử luồng MySQL thật, hướng dẫn chạy XAMPP và HTTPS nếu có.
## TV2 – Huyền My
- `app/modules/tv02_customer/CustomerView.php`: Hoàn thiện Home, login/register UI, danh sách đơn, tạo yêu cầu, tìm vận đơn, hồ sơ; dùng dữ liệu đã kiểm tra quyền.
- `public/assets/modules/tv02-customer.css`: Giữ thương hiệu; kiểm thử 390, 768, 1440px và menu trên điện thoại.
- `public/assets/modules/tv02-pwa.js`: Dùng prototype sẵn có; chỉ enable sau khi TV1 đặt manifest và worker đúng scope.
- `app/modules/tv02_customer/manifest.draft.json`: Đây là bản nháp; TV1 chuyển thành public/manifest.json và copy icon từ prototype.
- `app/modules/tv02_customer/sw.draft.js`: TV1 chuyển thành public/sw.js; chỉ cache static công khai, không cache dữ liệu đăng nhập.
## TV3 – Thu Ngân
- `app/modules/tv03_auth/AuthService.php`: Hoàn thiện xác thực/session, CRUD, tìm kiếm/phân trang, đổi mật khẩu. Khóa tài khoản cần migration nếu được duyệt.
- `app/modules/tv03_auth/AccessPolicy.php`: Kiểm tra quyền tại server, không chỉ ẩn nút. Chặn truy cập đơn người khác; kiểm tra XSS/SQL injection cùng TV1.
## TV4 – Trúc Chi
- `app/modules/tv04_orders/OrderInput.php`: Kiểm tra các trường, ngày giờ và giới hạn chiều dài đúng schema; không tự thêm cột.
- `app/modules/tv04_orders/OrderService.php`: Hoàn thiện từng hàm detail, create, update, assign, cancel, delete; dùng listVisible làm nền. TV5 quản lý chuyển trạng thái.
- `app/modules/tv04_orders/OrderView.php`: Nối form và pagination với các hàm service; thống nhất layout chung với TV2.
## TV5 – Vĩnh Chi
- `app/modules/tv05_tracking/TrackingPolicy.php`: Thống nhất transition với TV4; ghi delivered_at và event nguyên tử qua TV1.
- `app/modules/tv05_tracking/UploadPolicy.php`: Upload tối đa 5 ảnh/3MB mỗi ảnh, MIME thực; kiểm tra quyền, lưu riêng tư.
- `public/assets/modules/tv05-route.js`: Reuse routePoint, hoàn thiện start/pause/reset, Fetch API và preview; không gọi là GPS thật.
## TV6 – Ánh Nguyệt
- `app/modules/tv06_dashboard/RiskMetrics.php`: Dùng rule 24h, đúng hạn tính trên đơn delivered đủ mốc; lọc thời gian và chuẩn hóa timezone.
- `app/modules/tv06_dashboard/NoticeInput.php`: Admin only, validate tiêu đề, sanitize HTML; thêm/sửa/xóa và phân trang.
- `public/assets/modules/tv06-dashboard.js`: Dữ liệu biểu đồ từ server, toolbar editor; server vẫn lọc HTML.

## Quy tắc chung
- TV1 quản lý `app/actions.php`, `app/helpers.php`, `app/Store.php`, `app/config.php`, `public/index.php`, `public/assets/app.js`, `public/assets/style.css`, `database/timoroute.sql`. TV2 đề xuất layout và CSS chung. TV1 ghép từng handler đã review, không chạy đồng thời handler cũ/mới.
- Mỗi người sửa module và tài nguyên mang mã TV của mình, notebook và minh chứng riêng. Nếu cần đổi schema hoặc route/action, báo TV1.
- Chạy lint và kiểm thử MySQL/HTTP, không coi lint là hoàn thành. PWA cần manifest/worker đúng scope, HTTPS hoặc localhost và chỉ cache static công khai. Không đưa mật khẩu hoặc dữ liệu cá nhân lên repo.
