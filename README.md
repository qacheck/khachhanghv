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

### Unyson đóng gói trong theme
`framework/` là Unyson 2.7.31 kèm extension builder, shortcodes, page-builder. `inc/unyson-loader.php` nạp nó khi plugin Unyson không bật,
nên **không cần cài plugin Unyson** nữa. Option/settings/metabox Unyson và dữ liệu trong DB giữ nguyên.

### Kiến trúc module

Mỗi chức năng nghiệp vụ là 1 thư mục trong `modules/`. Shortcode Unyson chỉ còn làm cầu nối cho page builder.

```
inc/modules/
  class-module.php             Module (abstract) - quyền, REST helper, dựng trang                [Template Method]
  class-card-module.php        Card_Module - kiểu "lưới thẻ" viết lại hoàn toàn theo cấu hình     [kiểu module]
  class-shortcode-module.php   Shortcode_Module - lớp cha của các module chuyển từ shortcode:
                               vẽ view, nạp static.php, in modal, + hàm dùng chung (Pull Up Method):
                               sort, arrange_item, check_uploaded_chunks, item_data_from_data,
                               rest_toggle_post_meta, rest_toggle_term_list, modal
  class-registry.php           Registry - tự nạp modules/*/module.php, page template ảo,
                               Registry::page_content() cho file template                         [Registry + Front Controller]
  class-shortcode-adapter.php  Shortcode Unyson cũ => gọi module (page builder vẫn chạy)          [Adapter]
modules/
  _card/                       View, JS, CSS dùng chung cho mọi Card_Module
  cuong/ exterior/ filming/ furniture/ ngoc/ regulation/
                               module.php: return new Card_Module('<slug>', [...]);
  <58 module khác>/            module.php (cấu hình), class-<slug>-module.php (nghiệp vụ),
                               views/view.php, static.php, static/css, static/js
```

**Sửa một chức năng:** mở `modules/<slug>/`. Logic PHP ở `class-<slug>-module.php`, giao diện ở `views/view.php`,
JS/CSS ở `static/`. Các thao tác chung (sắp xếp, đẩy đầu/cuối, bật/tắt, modal) sửa 1 lần ở `class-shortcode-module.php`.

**Thêm chức năng kiểu thẻ mới** (ví dụ `abc`):
1. Đăng ký post type `abc` + taxonomy `abc_cat` (capability_type `['abc','abcs']`, `map_meta_cap => true`) trong `inc/class-custom-types.php`.
2. Tạo `framework-customizations/theme/options/posts/abc.php` (option admin, khóa `abc_*`).
3. Tạo `modules/abc/module.php`: `return new \HomeViet\Modules\Card_Module('abc', ['title' => 'Tên trang']);`
4. Tạo trang, chọn template "Tên trang". **Không cần gắn shortcode**.

**Trang không cần gắn shortcode:** file template gọi `Registry::page_content('<slug>', $mục_con)`. Nếu nội dung trang
có shortcode `[<slug>]` (trang cũ dựng bằng page builder) thì giữ nguyên bố cục page builder; nếu không có thì module tự vẽ.

### Migration dữ liệu
`inc/class-migrations.php` chạy các bước chuyển đổi dữ liệu **một lần** (hook `init`), đánh dấu bằng option `hv_db_version`.
Thêm bước mới: viết `migration_N()` và tăng `DB_VERSION`. Mỗi bước phải chạy lặp lại vẫn an toàn.

- v1: sửa tiền tố khóa option admin chép nhầm — Cường, Ngọc (`regulation_*` → `cuong_*`, `ngoc_*`), TS24K (`notion_*` → `ts24k_*`).
  Giá trị cũ được chép sang khóa mới (không đè nếu khóa mới đã có), khóa cũ giữ lại để khôi phục khi cần.

### Phân quyền
- Role `manager` (Thành viên quản lý) chỉ có quyền cơ bản; quyền từng mảng được cấp theo **capability** `read_<type>s` / `edit_<type>s`
  qua giao diện phân quyền (chỉ người có `edit_users` thấy và gọi được API `users_can/*`).
- REST của module kiểm tra `manage_options` hoặc `edit_<type>s` trong `Module::check_permission()` (cấu hình `cap_edit` nếu khác).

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
