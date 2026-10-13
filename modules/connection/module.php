<?php
/**
 * Module "Khách kết nối" - chuyển từ shortcode Unyson, logic nằm trong class-connection-module.php.
 * Trang: page template connection.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-connection-module.php';

return new HV_Connection_Module( 'connection', [
	'title'         => 'Khách kết nối',
	'template_file' => 'connection.php',
] );
