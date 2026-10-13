<?php
/**
 * Module "Đã kết nối" - chuyển từ shortcode Unyson, logic nằm trong class-bidopening-module.php.
 * Trang: page template bidopening.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-bidopening-module.php';

return new HV_Bidopening_Module( 'bidopening', [
	'title'         => 'Đã kết nối',
	'template_file' => 'bidopening.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'js_version'   => '0.2',
	],
] );
