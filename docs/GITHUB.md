# Làm việc nhóm trên GitHub – V4

Repository hiện có: https://github.com/ltngoclan212-dev/LAP-TRINH-WEB (public). Không tạo repo mới, không git init lại, không force push.

| TV | Nhánh cá nhân |
|---|---|
| TV1 – Nhóm trưởng | `lan-brand` |
| TV2 – Huyền My | `my-brand` |
| TV3 – Thu Ngân | `ngân-brand` |
| TV4 – Trúc Chi | `tchi-brand` |
| TV5 – Vĩnh Chi | `vchi-brand` |
| TV6 – Ánh Nguyệt | `nguyệt-brand` |

Nhánh ghép theo tên hiện có; TV1 xác nhận trước khi giao việc. Mỗi người dùng đúng repository và nhánh.

## Đồng bộ trước khi bắt đầu
TV1 đưa bản cập nhật V4 lên main, rồi đồng bộ main vào từng nhánh. Trên GitHub Desktop: Fetch origin; nếu cần Pull origin; chuyển sang nhánh cá nhân; Branch → Update from default branch (hoặc Merge into current branch, chọn main đã pull mới nhất); kiểm tra, Push origin. Không ghi đè thay đổi của thành viên. Nếu conflict, dừng và trao đổi TV1.

Terminal tương đương (ví dụ TV4, chỉ chạy khi working tree sạch):
```powershell
git status
git fetch origin
git switch tchi-brand
git pull --ff-only origin tchi-brand
git merge origin/main
git push origin tchi-brand
```

## Làm việc hàng ngày
Mở đúng nhánh; chỉ sửa module/asset/notebook/minh chứng của mình. Commit nhỏ có nội dung rõ ràng; push nhánh cá nhân; mở Pull Request vào main để TV1 review, chạy lint và kiểm thử MySQL. File chung/schema cần TV1 duyệt trước.

## Bảo vệ main
Chủ repo mở Settings → Rules / Rulesets (hoặc Branches), áp dụng cho main, yêu cầu pull request, review phù hợp, chặn force push và xóa nhánh. Kiểm tra hiệu lực, quyền merge và khả năng áp dụng theo gói GitHub. Không chia sẻ token, mật khẩu sản xuất, dữ liệu thật hoặc ảnh cá nhân.
