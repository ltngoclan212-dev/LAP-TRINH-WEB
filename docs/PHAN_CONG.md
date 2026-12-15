# PHÂN CÔNG 6 THÀNH VIÊN

TimoRoute – Hệ thống quản lý giao nhận và cảnh báo nguy cơ giao hàng trễ.

| Thành viên | Module | Tỷ trọng | Nhánh | Notebook |
|---|---|---:|---|---|
| TV1 – Nhóm trưởng | Nhóm trưởng: Kiến trúc, cơ sở dữ liệu và tích hợp | 18% | `feature/core-integration` | [Mở notebook](../notebooks/TV01_Core_Integration.ipynb) |
| TV2 | Giao diện, trang khách hàng và PWA | 17% | `feature/customer-mobile` | [Mở notebook](../notebooks/TV02_Customer_Mobile.ipynb) |
| TV3 | Tài khoản, phân quyền và bảo mật | 16% | `feature/auth-users` | [Mở notebook](../notebooks/TV03_Auth_Security.ipynb) |
| TV4 | Quản lý đơn hàng và phân công giao nhận | 17% | `feature/orders-dispatch` | [Mở notebook](../notebooks/TV04_Orders_Dispatch.ipynb) |
| TV5 | Theo dõi vận đơn, bản đồ và ảnh minh chứng | 16% | `feature/tracking-media` | [Mở notebook](../notebooks/TV05_Tracking_Media.ipynb) |
| TV6 | Dashboard, cảnh báo và thông báo | 16% | `feature/dashboard-risk` | [Mở notebook](../notebooks/TV06_Dashboard_Risk.ipynb) |

Tổng: **100%**. Tỷ trọng dự kiến, không phải điểm thực tế. Họ tên bổ sung sau.

## TV1 – Nhóm trưởng: Kiến trúc, cơ sở dữ liệu và tích hợp

Nhánh: `feature/core-integration`

- Chốt phạm vi đề tài với giảng viên; xây dựng Use Case tổng quát, ERD, từ điển dữ liệu và quy ước trạng thái đơn hàng.
- Chuẩn hóa cấu trúc MVC, kết nối PDO/MySQL, cấu hình môi trường, dữ liệu mẫu và các hàm dùng chung; hỗ trợ tách mã nguồn v1.1.
- Quản lý GitHub, bảo vệ main, review pull request; tích hợp Experience Studio và chế độ trình chiếu sân khấu.
- Kiểm thử tích hợp MySQL, phối hợp sửa lỗi; cấu hình hosting HTTPS nếu có, hướng dẫn cài đặt và tổng hợp hồ sơ nộp bài.

**Bàn giao:** ERD, file SQL, cấu hình/core, README, bản tích hợp chạy được và checklist nghiệm thu.

**Thuyết trình:** Giới thiệu bài toán, kiến trúc, database, tích hợp và kết luận.

## TV2 – Giao diện, trang khách hàng và PWA

Nhánh: `feature/customer-mobile`

- Giữ nhận diện Forest Green, Deep Teal, Lime Accent; xây dựng trang Home, menu, layout dùng chung và giao diện đăng nhập/đăng ký.
- Xây dựng trang khách hàng: danh sách đơn cá nhân, giao diện tạo yêu cầu giao nhận (nếu có), tra cứu mã vận đơn và hồ sơ.
- Tối ưu responsive trên laptop, tablet, điện thoại; kiểm tra biểu mẫu, bố cục, khả năng đọc và thao tác.
- Tích hợp bản Home PWA vào website thật: manifest, icon, hướng dẫn cài đặt, Service Worker chỉ cache tài nguyên công khai; kiểm tra mở app trên thiết bị hỗ trợ.

**Bàn giao:** Trang người dùng responsive, CSS/JS, PWA và minh chứng thử trên thiết bị.

**Thuyết trình:** Demo trang Home, khách hàng và mở ứng dụng từ icon điện thoại.

## TV3 – Tài khoản, phân quyền và bảo mật

Nhánh: `feature/auth-users`

- Lập trình đăng ký, đăng nhập, đăng xuất, Session, cập nhật hồ sơ và đổi mật khẩu; băm mật khẩu bằng password_hash/password_verify.
- CRUD tài khoản nhân viên, khách hàng; tìm kiếm, phân trang và khóa tài khoản theo quy tắc nghiệp vụ.
- Phân quyền Admin, nhân viên, khách hàng tại server; kiểm tra quyền sở hữu đơn hàng phối hợp TV4/TV5.
- Kiểm tra đầu vào, CSRF, XSS, SQL injection, session; phối hợp TV2 tích hợp form và TV1 bỏ tài khoản mẫu trước khi công khai.

**Bàn giao:** Module tài khoản, trang quản trị người dùng, ma trận phân quyền và ca kiểm thử.

**Thuyết trình:** Demo đăng nhập, quyền truy cập và quản trị tài khoản.

## TV4 – Quản lý đơn hàng và phân công giao nhận

Nhánh: `feature/orders-dispatch`

- Xây dựng CRUD đơn hàng: mã vận đơn, người gửi/nhận, địa chỉ, kiện hàng, hạn giao, ghi chú; kiểm tra dữ liệu hợp lệ.
- Quản lý danh sách, chi tiết, tìm kiếm, lọc theo trạng thái và phân trang; phối hợp TV2 cho luồng tạo đơn phía khách hàng.
- Xây dựng phân công hoặc đổi nhân viên giao hàng; kiểm tra tài khoản nhân viên hợp lệ và lưu lịch sử cần thiết.
- Quy định hủy/xóa đơn phù hợp, bảo toàn dữ liệu liên quan; phối hợp TV5 về trạng thái và TV6 về hạn giao.

**Bàn giao:** Module đơn hàng/điều phối, màn hình Admin, truy vấn SQL và ca kiểm thử CRUD.

**Thuyết trình:** Demo tạo, sửa, tìm kiếm, phân trang và phân công đơn.

## TV5 – Theo dõi vận đơn, bản đồ và ảnh minh chứng

Nhánh: `feature/tracking-media`

- Xây dựng nhật ký vận chuyển, cập nhật trạng thái theo luồng hợp lệ; ghi thời gian giao thực tế khi hoàn tất.
- Hoàn thiện tra cứu và chi tiết hành trình; Fetch API cập nhật trạng thái định kỳ, kiểm tra quyền xem và cập nhật.
- Hoàn thiện Route Lab: xe chạy trên sơ đồ mô phỏng, bắt đầu/tạm dừng/đặt lại, hiển thị tiến độ; ghi rõ không phải GPS thật.
- Upload nhiều ảnh minh chứng, xem trước, xem/xóa theo quyền; kiểm tra MIME, kích thước, tên file và lưu trữ an toàn.

**Bàn giao:** Tracking Timeline, Route Lab, ảnh minh chứng và ca kiểm thử chuyển trạng thái/upload.

**Thuyết trình:** Demo nhân viên cập nhật đơn, xe di chuyển và tải ảnh.

## TV6 – Dashboard, cảnh báo và thông báo

Nhánh: `feature/dashboard-risk`

- Xây dựng Dashboard Admin: tổng đơn, đơn đang giao, đã giao, đúng hạn, giao trễ, biểu đồ và lọc thời gian.
- Xây dựng Risk Warning: đơn chưa giao còn tối đa 24 giờ thì cảnh báo; quá hạn thì ưu tiên; loại đơn hủy/đã giao khỏi cảnh báo đang mở.
- Tính tỷ lệ đúng hạn trên đơn đã giao có đủ mốc thời gian; đối chiếu hạn giao với thời gian giao thực tế, kiểm tra trường hợp biên.
- CRUD thông báo, phân trang, rich text editor và lọc HTML an toàn; phối hợp TV1 kiểm thử số liệu và cảnh báo.

**Bàn giao:** Dashboard, logic cảnh báo PHP/SQL, module thông báo/editor và ca kiểm thử.

**Thuyết trình:** Demo thống kê, đơn sắp quá hạn/quá hạn và thông báo.
