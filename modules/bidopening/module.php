<?php
/**
 * Module "Đã kết nối" - chuyển từ shortcode Unyson, logic nằm trong class-bidopening-module.php.
 * Trang: chọn page template "Đã kết nối" (bidopening.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-bidopening-module.php';

return new HV_Bidopening_Module( 'bidopening', [
	'title'         => 'Đã kết nối',
	'applied_placement' => 'top', // hướng popover nút 1..5 khi "ÁP DỤNG" trống (giống "ÁP DỤNG"), xem class-applied-contents.php
	'template_file' => 'bidopening.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'js_version'   => '0.2',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
] );
