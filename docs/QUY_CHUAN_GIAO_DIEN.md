# Quy chuẩn giao diện TimoRoute – V4

Mẫu chuẩn: Home hiện có trong `public/index.php`, `public/assets/style.css`, `hero.svg`, `logo.svg` và `prototypes/home-pwa/`. Tiêu đề Home “Mọi hành trình. Một lời hẹn.”; slogan báo cáo “Chủ động hành trình – Trọn vẹn lời hẹn.” Không thiết kế lại Home hay logo.

| Biến CSS / thành phần | Màu gốc |
|---|---|
| --forest | #133F37 |
| --green | #176C61 |
| --lime | #DCEDA3 |
| --paper | #F4F6EF |
| --ink | #16352F |
| --muted | #647871 |
| --line | #E2E8DF |
| Nền hero | #EAF0E4 |
| Nền card | #FFFFFF |

- Font Segoe UI, Arial, sans-serif; chữ tiếng Việt rõ, khoảng trắng và bo góc theo bản gốc. Tái sử dụng class `.btn`, `.panel`, `.tag`, layout, form, bảng và nhãn trạng thái trong CSS chung; dùng màu cảnh báo hiện có theo ngữ nghĩa, không đổi màu thương hiệu.
- TV2 chuẩn hóa layout, đề xuất thay đổi CSS chung; TV1 duyệt và tích hợp. CSS riêng chỉ dùng selector trong phạm vi module, không định nghĩa lại :root hoặc ghi đè toàn trang.
- Kiểm tra 390px, 768px, 1440px; không tràn toàn trang, bảng có thể cuộn trong vùng riêng. Nút/label dễ thao tác; cảnh báo có chữ, không chỉ màu; hiệu ứng nhẹ, tôn trọng reduced-motion.
- TV1: Experience Studio cùng nhận diện; TV2: Home và PWA; TV3: form tài khoản; TV4: bảng đơn và bộ lọc; TV5: timeline và sơ đồ xe SVG; TV6: dashboard và biểu đồ.
- Nghiệm thu bằng ảnh laptop/điện thoại và thao tác thật. Không thay CSS, SVG gốc chỉ để thêm tính năng.
