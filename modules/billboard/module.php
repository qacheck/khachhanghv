<?php
/**
 * Module "Biển bảng" - chuyển từ shortcode Unyson, logic nằm trong class-billboard-module.php.
 * Trang: chọn page template "Biển bảng" (billboard.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-billboard-module.php';

return new HV_Billboard_Module( 'billboard', [
	'title'         => 'Biển bảng',
	'template_file' => 'billboard.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'billboard-family.css',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_construct', // mục con hiện trên tiêu đề trang
] );
