<?php
/**
 * Module "Website" - kiểu lưới thẻ, dạng "brief" (xem inc/modules/class-card-module.php, modules/_card/views/info-brief.php).
 * Trang dùng page template "website.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'website', [
	'title'          => 'Website',
	'urls'           => [ 'url' ],
	'url_labels'     => [ 'url' => 'Link dữ liệu' ],
	'info_view'      => 'info-brief',
	'modal_dialog'   => 'modal-dialog modal-xl modal-dialog-scrollable',
	'editor_height'  => '600',
	'content_filter' => 'wp_get_the_content', // nội dung áp dụng chạy qua filter the_content (như bản cũ)
] );
