<?php
/**
 * Module "HSKT" - chuyển từ shortcode Unyson, logic nằm trong class-architecture-module.php.
 * Trang: chọn page template "HSKT" (architecture.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-architecture-module.php';

return new HV_Architecture_Module( 'architecture', [
	'title'         => 'HSKT',
	'template_file' => 'architecture.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'js_version'   => '1.3',
		'css_template' => 'architecture-family.css',
		'js'           => 'static/js/script.js',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_aproject', // mục con hiện trên tiêu đề trang
] );
