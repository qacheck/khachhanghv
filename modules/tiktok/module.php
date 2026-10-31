<?php
/**
 * Module "Tiktok" - kiểu lưới thẻ, dạng "brief" (xem inc/modules/class-card-module.php, modules/_card/views/info-brief.php).
 * Trang dùng page template "tiktok.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'tiktok', [
	'title'          => 'Tiktok',
	'urls'           => [ 'url' ],
	'url_labels'     => [ 'url' => 'Link dữ liệu' ],
	'info_view'      => 'info-brief',
	'modal_dialog'   => 'modal-dialog modal-xl modal-dialog-scrollable',
	'editor_height'  => '600',
	// 5 nút "1".."5" cạnh nút "ÁP DỤNG", mỗi nút 1 nội dung áp dụng riêng (content1..content5), sửa trong form Sửa nhanh
	'contents'       => 5,
] );
