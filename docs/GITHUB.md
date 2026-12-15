# Đưa sườn dự án lên GitHub

Tạo repo **Private** mới tại https://github.com/new, tên `TimoRoute`. Không chọn tạo README, .gitignore hay license vì bộ sườn đã có README và .gitignore. Repo chưa được tạo tự động; các lệnh dưới đây chỉ chạy sau khi tạo thành công và xác nhận đúng tài khoản.

Giải nén ZIP rồi mở **thư mục TimoRoute_GitHub_Starter** trong VS Code (thư mục chứa README.md). Terminal PowerShell:

```powershell
git init -b main
git add .
git commit -m "Initialize TimoRoute web project and six member workbooks"
git remote add origin https://github.com/tanlen06-debug/TimoRoute.git
git push -u origin main
```

Nếu Git chưa biết tên/email, thiết lập `git config user.name` và `git config user.email` bằng thông tin GitHub của bạn, rồi chạy lại commit. Khi push, đăng nhập GitHub nếu được yêu cầu. Không nhập token vào file hoặc chat.

## Tạo 6 nhánh từ main sau khi push thành công
```powershell
$branches = @("feature/core-integration", "feature/customer-mobile", "feature/auth-users", "feature/orders-dispatch", "feature/tracking-media", "feature/dashboard-risk")
foreach ($branch in $branches) {
    git push origin "main:refs/heads/$branch"
    if ($LASTEXITCODE -ne 0) { throw "Push branch failed: $branch" }
}
```

## Mời và bảo vệ nhánh
Trong repo: Settings → Collaborators → Add people, thêm tài khoản từng thành viên; repo private chỉ người có quyền mới truy cập. Settings → Rules/Rulesets hoặc Branches: yêu cầu PR, review, không force push/delete main; khả năng áp dụng bảo vệ nhánh phụ thuộc gói GitHub và quyền repo. Không tuyên bố đã khóa main khi chưa kiểm tra thực tế.

## Thành viên làm việc
Ví dụ TV4:
```powershell
git clone https://github.com/tanlen06-debug/TimoRoute.git
cd TimoRoute
git switch feature/orders-dispatch
git pull --ff-only origin feature/orders-dispatch
# Sửa code và notebook cá nhân
 git status
 git add .
 git commit -m "TV4: implement order feature"
 git push origin feature/orders-dispatch
```
Mở pull request về main trên GitHub, TV1 review trước khi merge. Cập nhật main vào nhánh bằng `git fetch origin` rồi `git merge origin/main` trên nhánh của mình; xử lý xung đột, chạy test rồi push. Không push thẳng vào main. Không commit mật khẩu sản xuất, dữ liệu cá nhân hoặc ảnh giao nhận thật.
