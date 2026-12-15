# PHÂN TÍCH YÊU CẦU HỆ THỐNG TIMOROUTE

**TV1 - Ngọc Lan – Kiến trúc, cơ sở dữ liệu và tích hợp**

## 1. Mục tiêu hệ thống

TimoRoute hỗ trợ quản lý tập trung các hoạt động giao nhận,
phân công nhân viên, theo dõi tiến độ vận chuyển và chủ động
cảnh báo những đơn hàng có nguy cơ giao trễ.

Hệ thống sử dụng PHP, MySQL, HTML, CSS, JavaScript và PWA.

## 2. Đối tượng sử dụng

- Admin: Quản trị viên.
- Staff: Nhân viên giao nhận.
- Customer: Khách hàng.
- Guest: Khách chưa đăng nhập.

## 3. Yêu cầu chức năng

| Mã | Chức năng |
|---|---|
| FR01 | Đăng ký tài khoản |
| FR02 | Đăng nhập, đăng xuất |
| FR03 | Quản lý và phân quyền tài khoản |
| FR04 | CRUD đơn hàng |
| FR05 | Tìm kiếm, lọc và phân trang |
| FR06 | Phân công nhân viên |
| FR07 | Cập nhật trạng thái vận chuyển |
| FR08 | Tra cứu và lịch sử vận đơn |
| FR09 | Upload nhiều ảnh minh chứng |
| FR10 | Route Lab |
| FR11 | TimeGuard |
| FR12 | Control Tower |
| FR13 | Quản lý thông báo và Editor |
| FR14 | Giao diện khách hàng |
| FR15 | Cài đặt PWA |
| FR16 | Experience Studio |

## 4. Yêu cầu phi chức năng

- Giao diện thống nhất theo nhận diện TimoRoute.
- Responsive trên nhiều thiết bị.
- Bảo mật và phân quyền phía máy chủ.
- Đảm bảo tính toàn vẹn của cơ sở dữ liệu.
- Giao diện dễ sử dụng.
- Mã nguồn có khả năng bảo trì và mở rộng.
- Tương thích với các trình duyệt phổ biến.
- Hỗ trợ triển khai HTTPS.
- Bảo vệ dữ liệu cá nhân.
- Hỗ trợ tiếng Việt và UTF-8.

## 5. Phạm vi hệ thống

- Cảnh báo giao trễ dựa trên quy tắc thời gian.
- Bản đồ vận chuyển là sơ đồ mô phỏng.
- Không sử dụng GPS thời gian thực.
- Không sử dụng AI hoặc Machine Learning.
- Không phát triển ứng dụng native riêng.
- Không tích hợp thanh toán trực tuyến.

## 6. Tài liệu thiết kế liên quan

- Use Case Diagram: Chưa hoàn thành.
- ERD: Chưa hoàn thành.
- Data Dictionary: Chưa hoàn thành.
- Ma trận phân quyền: Chưa hoàn thành.
- Quy trình nghiệp vụ: Chưa hoàn thành.