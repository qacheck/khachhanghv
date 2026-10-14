<?php
/**
 * Module "Thuế" - chuyển từ shortcode Unyson, logic nằm trong class-taxation-module.php.
 * Trang: page template taxation.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-taxation-module.php';

return new HV_Taxation_Module( 'taxation', [
	'title'         => 'Thuế',
	'template_file' => 'taxation.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'knowledge-family.js',
	],
] );
