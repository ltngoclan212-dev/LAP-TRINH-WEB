# TV1 - Ngọc Lan – Use Case tổng quát TimoRoute

## 1. Mục tiêu và phạm vi

Sơ đồ mô tả phạm vi mục tiêu V4, dựa trên yêu cầu chức năng đã chốt, không phải xác nhận mọi chức năng đã hoàn thành. Hệ thống sử dụng PHP + MySQL + PWA. Route Lab là mô phỏng; TimeGuard dùng quy tắc thời gian, không sử dụng AI hoặc GPS thật.

Sơ đồ chỉnh sửa: [TV01_Use_Case_TimoRoute.drawio](TV01_Use_Case_TimoRoute.drawio).

## 2. Tác nhân

| Tác nhân | Vai trò |
|---|---|
| Guest | Xem trang giới thiệu, đăng ký, đăng nhập. |
| Người dùng đã đăng nhập | Tác nhân tổng quát biểu diễn chức năng chung của ba vai trò. Không phải vai trò mới trong database. |
| Admin | Quản trị tài khoản, đơn hàng, điều phối, thông báo, thống kê và cảnh báo toàn hệ thống. |
| Staff | Theo dõi và cập nhật các đơn được phân công, gửi ảnh minh chứng. |
| Customer | Tạo yêu cầu giao nhận, tra cứu đơn thuộc tài khoản mình và gửi ảnh trong phạm vi quyền. |

## 3. Danh sách Use Case và quyền mục tiêu

| Mã | Use Case | Tác nhân | Yêu cầu liên quan |
|---|---|---|---|
| UC01 | Xem trang giới thiệu | Guest | FR14 |
| UC02 | Đăng ký / đăng nhập | Guest | FR01, FR02 |
| UC03 | Đăng xuất | Admin, Staff, Customer | FR02 |
| UC04 | Xem đơn, tìm kiếm, lọc, phân trang, tra cứu và lịch sử trong phạm vi quyền | Admin, Staff, Customer | FR05, FR08 |
| UC05 | Xem thông báo | Admin, Staff, Customer | FR13 |
| UC06 | Trải nghiệm PWA và Experience Studio | Admin, Staff, Customer; khách có thể xem trang công khai tùy cấu hình | FR15, FR16 |
| UC07 | Quản lý tài khoản và phân quyền | Admin | FR03 |
| UC08 | Quản lý đơn hàng và phân công nhân viên | Admin | FR04, FR06 |
| UC09 | Quản lý thông báo và editor | Admin | FR13 |
| UC10 | Control Tower và TimeGuard | Admin (toàn hệ thống) | FR11, FR12 |
| UC11 | Cập nhật trạng thái đơn được giao | Staff | FR07 |
| UC12 | Upload ảnh minh chứng theo quyền | Staff, Customer | FR09 |
| UC13 | Tạo yêu cầu giao nhận | Customer | FR04, FR14 |
| UC14 | Route Lab (mô phỏng) | Admin, Staff, Customer | FR10 |
| UC15 | Cập nhật trạng thái và ảnh theo quyền quản trị | Admin | FR07, FR09 |

Admin có thể xem mọi đơn; Staff chỉ xem đơn được phân công; Customer chỉ xem đơn thuộc mình. Dashboard của Staff và Customer chỉ tổng hợp dữ liệu trong phạm vi quyền. Không cho phép người dùng tự nâng vai trò khi đăng ký. Các quyền phải được kiểm tra phía server, không chỉ ẩn nút.

## 4. Đặc tả ngắn nghiệp vụ trọng tâm

| Use Case | Tiền điều kiện | Luồng chính | Ngoại lệ / hậu điều kiện |
|---|---|---|---|
| UC02 – Đăng nhập | Tài khoản hợp lệ | Nhập email/mật khẩu → xác thực hash → tạo session → mở trang theo quyền | Sai thông tin: không đăng nhập. Thành công: session có định danh người dùng. |
| UC13 – Tạo yêu cầu | Customer đã đăng nhập | Nhập kiện hàng, điểm gửi/nhận, hạn giao → kiểm tra dữ liệu → sinh mã vận đơn → lưu đơn pending và event | Dữ liệu sai: từ chối lưu. Thành công: đơn thuộc khách hiện tại. |
| UC08 – Phân công | Admin đã đăng nhập; đơn đủ điều kiện | Chọn nhân viên hợp lệ → cập nhật staff_id và trạng thái → ghi lịch sử | Tài khoản không phù hợp hoặc đơn kết thúc: từ chối. |
| UC11 – Cập nhật trạng thái | Staff được giao đơn | Chọn trạng thái tiếp theo hợp lệ → lưu event → ghi delivered_at khi đã giao | Chặn đơn không thuộc quyền hoặc chuyển trạng thái sai. |
| UC12 – Upload ảnh | Có quyền trên đơn | Chọn ảnh → kiểm tra MIME, dung lượng và số lượng → lưu file và bản ghi | Từ chối file sai hoặc quá giới hạn. Mục tiêu tối đa 5 ảnh/lượt, 3 MB/ảnh. |
| UC10 – TimeGuard | Admin đã đăng nhập | Đọc đơn chưa giao/chưa hủy → tính thời gian còn lại → hiển thị cảnh báo | Quá hạn khi còn dưới 0 giờ; sắp đến hạn khi còn 0–24 giờ; không dùng AI. |

## 5. Ghi chú UML

Đường liền không mũi tên biểu diễn association. Mũi tên tam giác rỗng hướng về tác nhân tổng quát biểu diễn generalization. Không dùng include/extend nếu chưa có quan hệ bắt buộc hoặc mở rộng được đặc tả rõ. Sơ đồ tổng quát nhóm một số thao tác liên quan để tránh rối; chi tiết quyền, CRUD và các trường hợp ngoại lệ sẽ được kiểm tra ở ma trận phân quyền và ca kiểm thử.

## 6. Trạng thái

- Sơ đồ và đặc tả: bản thiết kế mục tiêu, cần TV1 rà soát cùng nhóm.
- CORE-01 và CORE-02: đã có kết quả kiểm thử import và đăng nhập ba vai trò trên máy Ngọc Lan.
- Kiểm thử quyền truy cập chéo, toàn luồng và Experience Studio: chưa nghiệm thu.
