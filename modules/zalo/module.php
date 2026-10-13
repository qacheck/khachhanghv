<?php
/**
 * Module "Zalo" - chuyển từ shortcode Unyson, logic nằm trong class-zalo-module.php.
 * Trang: page template zalo.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-zalo-module.php';

return new HV_Zalo_Module( 'zalo', [
	'title'         => 'Zalo',
	'template_file' => 'zalo.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'branding-family.css',
	],
] );
