# Home Việt - App (theme khachhanghv)

Theme WordPress tự viết cho app quản lý nội bộ **khachhanghomeviet.com** (Công ty CP Thiết kế Home Việt – KTS. Trần Sơn).
Tác giả: Quách Quang Ngọc. File này là ghi chú kiến trúc để người (hoặc Claude) sửa code sau này nắm nhanh bối cảnh.

## Yêu cầu

- WordPress + plugin **Unyson** (bắt buộc: page builder, shortcode, option framework – `fw_get_db_*`).
- PHP ≥ 8.0 (Google API Client v2.18).
- Plugin tùy chọn mà theme có tích hợp: Action Scheduler (WooCommerce/Rank Math...), FileBird, Custom Taxonomy Order NE.

## Cấu trúc

| Đường dẫn | Vai trò |
|---|---|
| `functions.php` | Nạp `vendor/autoload.php` và khởi tạo `HomeViet\Theme` |
| `inc/class-theme.php` | Nạp các module; tạo role `manager` khi kích hoạt theme |
| `inc/class-authentication.php` | Bắt buộc đăng nhập toàn site, cho qua REST/AJAX/Cron, chặn index |
| `inc/class-custom-types.php` | Đăng ký ~64 CPT + taxonomy (mỗi CPT có `capability_type` riêng, `map_meta_cap => true`) |
| `inc/class-header.php` | Menu quản lý ở header, dựng theo option `menu_top/middle/bottom` |
| `inc/class-api.php` | REST `theme-api/v1/*` dùng chung: phân quyền user, Google Drive, đếm media |
| `inc/admin/` | Màn hình admin cho từng CPT/taxonomy |
| `framework-customizations/extensions/shortcodes/shortcodes/<slug>/` | 77 shortcode Unyson; mỗi shortcode nghiệp vụ có REST riêng `theme-api/v1/<slug>/*` (sort, update, upload chunk...) |
| `*.php` ở thư mục gốc | Page template, mỗi template ứng với một trang nghiệp vụ |
| `libs/` | Thư viện front-end (Bootstrap 5, Select2, PhotoSwipe, Isotope, Owl, mark.js) |

### Phân quyền
- Role `manager` (Thành viên quản lý) chỉ có quyền cơ bản; quyền từng mảng được cấp theo **capability** `read_<type>s` / `edit_<type>s`
  qua giao diện phân quyền (chỉ người có `edit_users` thấy và gọi được API `users_can/*`).
- REST của shortcode kiểm tra `manage_options` hoặc `edit_<type>s` trong `check_permission()`.

### Upload file lớn
Upload chia nhỏ (chunk) → `uploads/chunk_temp/` → ghép ở `uploads/combine/` → đưa vào Media Library.
Hai thư mục này được theme tự đặt `.htaccess` chặn truy cập web; Action Scheduler dọn file > 24h lúc 2h sáng.

## Cài đặt / Deploy

`vendor/` **không nằm trong git**. Sau khi lấy code:

```bash
composer install --no-dev --optimize-autoloader
```

`composer.json` cấu hình `Google\Task\Composer::cleanup` để chỉ giữ service **Drive** (vendor ~7 MB thay vì ~185 MB).
Muốn dùng thêm Google service khác thì thêm tên vào `extra.google/apiclient-services` rồi chạy lại lệnh trên.

Khóa service account Google Drive: khuyến nghị đặt **ngoài** `public_html` và khai báo trong `wp-config.php`:

```php
define( 'HV_GOOGLE_SA_KEY_FILE', '/home/<user>/private/homeviet-sa.json' );
```

Nếu không khai báo, theme dùng `private/homeviet-393309-29bc3ea4c795.json` trong thư mục theme (đã có `.htaccess` chặn; thư mục bị `.gitignore`).

## Lịch sử thay đổi

### 3.9.8 – Tối ưu bảo mật & hiệu năng
Xem Pull Request "Tối ưu bảo mật và hiệu năng (v3.9.8)" trên GitHub để biết chi tiết từng thay đổi.
