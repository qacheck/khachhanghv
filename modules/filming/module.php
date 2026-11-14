<?php
/**
 * Module "Tài liệu" (trước là "Quay") - kiểu lưới thẻ (xem inc/modules/class-card-module.php).
 * Trang dùng page template "filming.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'filming', [
	'title' => 'Tài liệu',
] );
