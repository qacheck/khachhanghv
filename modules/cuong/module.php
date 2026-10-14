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
] );
