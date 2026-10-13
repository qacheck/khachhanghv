<?php
/**
 * Module "Ngọc" - kiểu lưới thẻ (xem inc/modules/class-card-module.php).
 * Trang dùng page template "ngoc.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'ngoc', [
	'title' => 'Ngọc',
	// Tương tự Cường: file option admin dùng khóa 'regulation_*'.
	'option_prefix' => 'regulation',
] );
