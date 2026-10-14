<?php
/**
 * Module "QLDA" - chuyển từ shortcode Unyson, logic nằm trong class-advisory-module.php.
 * Trang: chọn page template "QLDA" (advisory.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-advisory-module.php';

return new HV_Advisory_Module( 'advisory', [
	'title'         => 'QLDA',
	'template_file' => 'advisory.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advisory-family.css',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_avproject', // mục con hiện trên tiêu đề trang
] );
