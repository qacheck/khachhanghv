<?php
/**
 * Module "QLDA" - chuyển từ shortcode Unyson, logic nằm trong class-advisory-module.php.
 * Trang: page template advisory.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-advisory-module.php';

return new HV_Advisory_Module( 'advisory', [
	'title'         => 'QLDA',
	'template_file' => 'advisory.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advisory-family.css',
	],
] );
