<?php
/**
 * Module "24K" - chuyển từ shortcode Unyson, logic nằm trong class-ts24k-module.php.
 * Trang: page template ts24k.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-ts24k-module.php';

return new HV_Ts24k_Module( 'ts24k', [
	'title'         => '24K',
	'template_file' => 'ts24k.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'branding-family.css',
		'js_template'  => 'idea-family.js',
	],
] );
