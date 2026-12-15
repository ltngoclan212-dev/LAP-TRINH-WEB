# Kiến trúc và quy ước tích hợp

## Mã nguồn nền tảng hiện có

- `public/index.php`: điểm vào, điều hướng `page`, view HTML (chưa tách MVC hoàn chỉnh).
- `app/config.php`, `app/Store.php`: cấu hình môi trường và truy cập dữ liệu PDO/demo.
- `app/actions.php`, `app/helpers.php`: xử lý POST, phân quyền, tiện ích, cảnh báo.
- `database/timoroute.sql`: 5 bảng và dữ liệu mẫu.
- `public/experience.php`, `public/assets/experience.*`: khung trình chiếu thiết bị.
- `prototypes/home-pwa/`: bản Home tĩnh riêng, dùng để tham khảo khi tích hợp PWA.

## ERD nền tảng
```mermaid
erDiagram
 USERS ||--o{ ORDERS : customer
 USERS o|--o{ ORDERS : staff
 ORDERS ||--o{ EVENTS : history
 ORDERS ||--o{ PHOTOS : proof
```
`notices` là bảng thông báo độc lập. Tên và kiểu trường chuẩn lấy từ SQL hiện tại; mọi migration mới cần TV1 duyệt.

| Bảng | Trường chính | Ghi chú |
|---|---|---|
| users | id, name, email, role, password | role admin/staff/customer; password lưu hash |
| orders | id, code, customer_id, staff_id, item, origin, destination, status, deadline, delivered_at, created_at, notes | code unique; staff_id có thể NULL |
| events | id, order_id, status, note, created_at | lịch sử trạng thái |
| photos | id, order_id, filename, created_at | file ngoài public |
| notices | id, title, body, created_at | nội dung đã lọc HTML |

## Luồng trạng thái đề xuất (chốt với nhóm)
`pending` → `assigned` → `shipping` → `delivered`. Hủy theo quyền và điều kiện; ghi event; trạng thái `delivered` cần `delivered_at`. Không sửa ngầm lịch sử. `admin` quản lý; `staff` chỉ cập nhật đơn được giao; `customer` chỉ xem đơn thuộc mình. Kiểm tra quyền ở server, không chỉ ẩn nút.

## Cảnh báo
Đơn chưa giao, chưa hủy: deadline - now < 0 là quá hạn; 0–24h là sắp đến hạn; >24h là trong hạn. Đơn đã giao phân loại đúng/trễ bằng delivered_at so với deadline; thiếu mốc không đưa vào KPI. Dùng thống nhất múi giờ Asia/Ho_Chi_Minh. Đây là rule-based, không phải AI.

## Tách MVC đề xuất
Dần tách `app/Controllers/`, `app/Models/`, `app/Views/` theo module, không xóa hoặc di chuyển đồng thời file chung nếu chưa chốt PR. Giữ `public/` là document root khi deploy, không công khai app/database/storage/docs. Tất cả module dùng chung schema, Session, CSRF, validation và escaping.
