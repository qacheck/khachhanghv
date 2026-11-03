<?php
/**
 * Module "Đăng bài" - kiểu lưới thẻ giống Tiktok, mỗi thẻ là 1 video cần đăng
 * (xem inc/modules/class-card-module.php, modules/_card/views/info-brief.php).
 * Trang dùng page template "posting.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 *
 * Khác Tiktok:
 *  - Nội dung áp dụng: 3 nút Tiktok / Facebook / Youtube (nội dung content, content1, content2) thay cho "ÁP DỤNG", "1".."5".
 *  - Form sửa nhanh bỏ "Số điện thoại", "Link nhóm zalo" và "Link dữ liệu".
 *  - Trang sửa trong admin chỉ còn box "Đề bài" (framework-customizations/theme/options/posts/posting.php).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'posting', [
	'title'          => 'Đăng bài',
	'urls'           => [], // không có "Link dữ liệu"
	'info_view'      => 'info-brief',
	'modal_dialog'   => 'modal-dialog modal-xl modal-dialog-scrollable',
	'editor_height'  => '600',
	// Nội dung chính + 2 nội dung phụ = 3 nút, đặt tên theo nền tảng đăng
	'contents'       => 2,
	'content_labels' => [ 'Tiktok', 'Facebook', 'Youtube' ],
	// Form sửa nhanh chỉ còn ô "Ghi chú" (bỏ "Số điện thoại", "Link nhóm zalo")
	'form_fields'    => [
		'note' => 'Ghi chú',
	],
] );
