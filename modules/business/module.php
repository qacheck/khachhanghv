<?php
/**
 * Module "Hợp tác kinh doanh" - chuyển từ shortcode Unyson, logic nằm trong class-business-module.php.
 * Trang: page template business.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-business-module.php';

return new HV_Business_Module( 'business', [
	'title'         => 'Hợp tác kinh doanh',
	'template_file' => 'business.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'business-family.js',
	],
] );
