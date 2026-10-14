<?php
/**
 * Module "Nội quy" - kiểu lưới thẻ (xem inc/modules/class-card-module.php).
 * Trang dùng page template "regulation.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'regulation', [
	'title' => 'Nội quy',
] );
