<?php
/**
 * Module "Kiến trúc" - kiểu lưới thẻ (xem inc/modules/class-card-module.php).
 * Trang dùng page template "exterior.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'exterior', [
	'title' => 'Kiến trúc',
] );
