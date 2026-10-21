<?php
/**
 * Module "Bộ sưu tập" (giống Concept - idea) - kiểu lưới thẻ, dạng "brief" (xem inc/modules/class-card-module.php, modules/_card/views/info-brief.php).
 * Trang dùng page template "collection.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'collection', [
	'title'          => 'Bộ sưu tập',
	'urls'           => [ 'url' ],
	'url_labels'     => [ 'url' => 'Link dữ liệu' ],
	'info_view'      => 'info-brief',
	'modal_dialog'   => 'modal-dialog modal-xl modal-dialog-scrollable',
] );
