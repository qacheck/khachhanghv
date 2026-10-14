<?php
/**
 * Module "Biển bảng" - chuyển từ shortcode Unyson, logic nằm trong class-billboard-module.php.
 * Trang: page template billboard.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-billboard-module.php';

return new HV_Billboard_Module( 'billboard', [
	'title'         => 'Biển bảng',
	'template_file' => 'billboard.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'billboard-family.css',
	],
] );
