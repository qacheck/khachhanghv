<?php
/**
 * Module "Cường" - kiểu lưới thẻ (xem inc/modules/class-card-module.php).
 * Trang dùng page template "cuong.php" (khai báo ảo trong Registry, không cần file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return new \HomeViet\Modules\Card_Module( 'cuong', [
	'title' => 'Cường',
	// File option admin (framework-customizations/theme/options/posts/cuong.php) đặt nhầm khóa 'regulation_*'
	// (chép từ module Nội quy). Dữ liệu mặc định admin đã nhập nằm dưới các khóa đó, nên đọc theo đúng khóa đã lưu.
	'option_prefix' => 'regulation',
] );
