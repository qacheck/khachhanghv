<?php
/**
 * Module "Đồ rời" (trước là "24K") - kiểu lưới thẻ, dạng "brief" (xem inc/modules/class-card-module.php, modules/_card/views/info-brief.php).
 * Trang dùng page template "ts24k.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'ts24k', [
	'title'          => 'Đồ rời',
	'urls'           => [ 'url' ],
	'url_labels'     => [ 'url' => 'Link dữ liệu' ],
	'info_view'      => 'info-brief',
	'modal_dialog'   => 'modal-dialog modal-xl modal-dialog-scrollable',
] );
