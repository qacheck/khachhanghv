<?php
/**
 * Module "Mở thầu XD" - chuyển từ shortcode Unyson, logic nằm trong class-bidconstruction-module.php.
 * Trang: chọn page template "Mở thầu XD" (bidconstruction.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-bidconstruction-module.php';

return new HV_Bidconstruction_Module( 'bidconstruction', [
	'title'         => 'Mở thầu XD',
	'applied_placement' => 'top', // hướng popover nút 1..5 khi "ÁP DỤNG" trống (giống "ÁP DỤNG"), xem class-applied-contents.php
	'template_file' => 'bidconstruction.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.4',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
] );
