<?php
/**
 * Module "HSNT" - chuyển từ shortcode Unyson, logic nằm trong class-interior-module.php.
 * Trang: chọn page template "HSNT" (interior.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-interior-module.php';

return new HV_Interior_Module( 'interior', [
	'title'         => 'HSNT',
	'template_file' => 'interior.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'js_version'   => '1.1',
		'css_template' => 'architecture-family.css',
		'js'           => 'static/js/script.js',
	],
	'sub_term_global' => 'current_iproject', // mục con hiện trên tiêu đề trang
] );
