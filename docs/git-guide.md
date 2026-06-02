**Lập trình web 2 - Laravel — Hướng dẫn Git & GitHub**

**Mục lục**
- **Tổng quan**: Git, GitHub
- **Khu vực làm việc**: Working Directory, Staging Area, Repository
- **Cài đặt & cấu hình Git**
- **Khởi tạo Git cho project Laravel**
- **Tạo `.gitignore`**
- **Commit và quản lý source code**
- **Tạo tài khoản & Repository trên GitHub**
- **Kết nối local với GitHub (remote)**
- **Đẩy (push) và lấy (pull) source**
- **Thực hành: ví dụ lệnh**

**Tổng quan**
- **Git**: hệ thống quản lý phiên bản phân tán (VCS). Lưu lịch sử thay đổi, hỗ trợ làm việc nhóm, khôi phục mã khi có lỗi.
- **GitHub**: dịch vụ lưu trữ kho Git trực tuyến, tiện hợp tác (pull request, issue, CI/CD...).

**Khu vực làm việc trong Git**
- **Working Directory**: thư mục code trên máy local.
- **Staging Area**: nơi chọn các thay đổi để commit.
- **Repository (.git)**: nơi lưu lịch sử commit.

**Cài đặt & cấu hình Git (Windows)**
1. Tải và cài đặt Git: https://git-scm.com/downloads
2. Cấu hình thông tin cơ bản (chỉ chạy 1 lần):

```bash
git config --global user.name "HoTen"
git config --global user.email "you@example.com"
```

Kiểm tra cấu hình:

```bash
git config --list
```

**Khởi tạo Git cho project Laravel**
1. Mở terminal tại thư mục project (ví dụ `c:\xampp\htdocs\tathanhhai_myweb`).
2. Khởi tạo repository mới:

```bash
git init
```

3. Thêm file vào Staging Area:

```bash
git add .
```

4. Commit lần đầu:

```bash
git commit -m "Init project"
```

**Tạo file `.gitignore`**
- Laravel thường đã có file `.gitignore`. Những thứ nên bỏ theo dõi: `vendor/`, `node_modules/`, `.env`, `storage/` (tùy mục đích), `/.idea`, `/.vscode`.

Ví dụ cơ bản `.gitignore` cho Laravel:

```text
/vendor/
/node_modules/
.env
/storage/*.key
/public/storage
.idea/
.vscode/
/.phpunit.result.cache
```

**Commit và quản lý source code**
- Kiểm tra trạng thái:

```bash
git status
```

- Thêm thay đổi vào staging:

```bash
git add <file-or-path>
```

- Commit thay đổi:

```bash
git commit -m "Mô tả thay đổi"
```

- Xem lịch sử commit:

```bash
git log --oneline --graph --decorate
```

**Tạo tài khoản & repository trên GitHub**
1. Truy cập https://github.com/ và đăng ký/đăng nhập.
2. Chọn **New repository**, đặt tên (ví dụ `laravel-myweb`), chọn Public/Private, nhấn **Create repository**.

GitHub sẽ hiển thị hướng dẫn kết nối repository local với remote.

**Kết nối local với GitHub (remote)**
1. Thêm remote `origin` (thay `USERNAME` và `REPO` bằng thông tin thực):

```bash
git remote add origin https://github.com/USERNAME/REPO.git
```

2. Kiểm tra remote:

```bash
git remote -v
```

**Đẩy source lên GitHub (Push)**
- Nếu là lần đầu, đặt branch chính và push:

```bash
git branch -M main
git push -u origin main
```

- Sau khi đã có thiết lập, chỉ cần:

```bash
git push
```

**Lấy source từ GitHub (Pull / Clone)**
- Clone từ remote:

```bash
git clone https://github.com/USERNAME/REPO.git
```

- Lấy thay đổi mới nhất từ remote:

```bash
git pull
```

**Làm việc với nhánh (branch)**
- Tạo nhánh mới và chuyển sang nhánh đó:

```bash
git checkout -b feature/ten-tinh-nang
```

- Chuyển nhánh:

```bash
git checkout main
```

- Hợp nhánh (merge):

```bash
git checkout main
git merge feature/ten-tinh-nang
```

**Một số lệnh hữu ích khác**
- Xem thay đổi chi tiết:

```bash
git diff
```

- Bỏ thay đổi khỏi staging (unstage):

```bash
git restore --staged <file>
```

- Hoàn tác thay đổi trong working tree:

```bash
git restore <file>
```

**Thực hành ngắn: ví dụ nhanh**
1. Khởi tạo repo và commit lần đầu:

```bash
cd c:\xampp\htdocs\tathanhhai_myweb
git init
git add .
git commit -m "Init Laravel project"
```

2. Tạo repository trên GitHub, sau đó kết nối và push:

```bash
git remote add origin https://github.com/USERNAME/laravel-myweb.git
git branch -M main
git push -u origin main
```

3. Khi sửa file, thường workflow:

```bash
git add .
git commit -m "Fix: mô tả thay đổi"
git push
```

**Tài liệu tham khảo & ghi chú**
- Trang chính Git: https://git-scm.com/
- GitHub Docs: https://docs.github.com/
- Gợi ý: luôn thêm `.env` vào `.gitignore` để tránh lộ thông tin nhạy cảm.

---

File này đã được tạo trong project tại: `docs/git-guide.md`.
