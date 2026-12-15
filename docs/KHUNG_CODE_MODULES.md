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

## Phạm vi chốt V4
Giữ nguyên code sườn V3. Dùng chung [quy chuẩn giao diện](QUY_CHUAN_GIAO_DIEN.md), không đổi logo/CSS gốc. Các điểm nhấn là cách trình bày và hoàn thiện nghiệp vụ đã có, không yêu cầu công nghệ mới.

- TV1 – Nhóm trưởng (`lan-brand`): Giữ nguyên Experience Studio hiện có; kiểm tra iframe cùng origin, chế độ điện thoại/tablet/laptop, toàn màn hình. Chuẩn bị link HTTPS và QR khi website đã nghiệm thu; dự phòng XAMPP. Chốt schema 5 bảng và tích hợp tuần tự, không viết lại framework MVC phức tạp. Bàn giao thêm bảng quyền và checklist chạy MySQL thật; không phát tài khoản quản trị cho lớp.

- TV2 – Huyền My (`my-brand`): Giữ nguyên Home “Mọi hành trình. Một lời hẹn.”, logo.svg, hero.svg và các biến CSS gốc. TimoRoute Pocket: responsive, manifest, icon, cài đặt trên trình duyệt hỗ trợ; Service Worker chỉ cache static công khai, trang mất mạng thông báo đơn giản. Không làm offline CRUD hoặc app native. Phối hợp TV1 đặt file PWA trong public/ và kiểm tra HTTPS; hướng dẫn truy cập bằng link không bắt buộc cài app.

- TV3 – Thu Ngân (`ngân-brand`): Dùng form/nhãn/nút có sẵn. Hoàn thiện đăng nhập, đăng ký, đăng xuất, CRUD và kiểm tra quyền phía server; Session, hash, CSRF, validate, prepared statements và escape. Khóa tài khoản/đổi mật khẩu chỉ thực hiện theo schema đã duyệt; không cần OTP, email, OAuth. Khi chia sẻ demo, chỉ cấp quyền phù hợp; loại bỏ thông tin đăng nhập quản trị mẫu khỏi trang công khai, không dùng dữ liệu thật.

- TV4 – Trúc Chi (`tchi-brand`): Giữ bảng danh sách, filter, form và nút theo CSS gốc. Làm CRUD, tìm kiếm, phân trang, phân công nhân viên; dùng hạn giao để lọc/sắp xếp danh sách đơn cần ưu tiên cùng TV6. Không tự thêm trường hoặc thuật toán tối ưu tuyến. Với đơn đã giao/hủy, thống nhất quyền sửa/xóa; lưu lịch sử khi cần và kiểm thử toàn luồng.

- TV5 – Vĩnh Chi (`vchi-brand`): Delivery Journey: timeline từ events, trạng thái và delivered_at thật. Route Lab: tận dụng SVG và JavaScript sẵn có, start/pause/reset/tiến độ, ghi rõ mô phỏng; không GPS. Upload nhiều ảnh, tối đa 5 ảnh mỗi lượt, 3 MB/ảnh, kiểm tra MIME và quyền. Phân biệt xe chạy mô phỏng với dữ liệu vận đơn cập nhật qua Fetch; dùng dữ liệu/ảnh giả lập.

- TV6 – Ánh Nguyệt (`nguyệt-brand`): Control Tower: thẻ KPI, biểu đồ đơn giản, lọc thời gian. TimeGuard: đơn chưa giao/chưa hủy, còn 0–24h cảnh báo, dưới 0h quá hạn; sắp xếp hạn giao tăng dần, thời gian còn lại có thể hiển thị dạng giờ/phút khi mở trang, không cần cập nhật từng giây. Tỷ lệ đúng hạn tính trên đơn đã giao đủ mốc. CRUD thông báo và rich text editor lọc HTML tại server; không AI.
