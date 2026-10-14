<?php
/**
 * Module "Quy cách" - chuyển từ shortcode Unyson, logic nằm trong class-abi-module.php.
 * Trang: chọn page template "Quy cách" (abi.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-abi-module.php';

return new HV_Abi_Module( 'abi', [
	'title'         => 'Quy cách',
	'template_file' => 'abi.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'abi-family.css',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_abi_type', // mục con hiện trên tiêu đề trang
] );
