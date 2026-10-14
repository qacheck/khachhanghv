<?php
/**
 * Module "Tuyển dụng" - chuyển từ shortcode Unyson, logic nằm trong class-recruitment-module.php.
 * Trang: page template recruitment.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-recruitment-module.php';

return new HV_Recruitment_Module( 'recruitment', [
	'title'         => 'Tuyển dụng',
	'template_file' => 'recruitment.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'business-family.js',
	],
] );
