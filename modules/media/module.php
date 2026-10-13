<?php
/**
 * Module "Ảnh nội thất" - chuyển từ shortcode Unyson, logic nằm trong class-media-module.php.
 * Trang: page template media.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-media-module.php';

return new HV_Media_Module( 'media', [
	'title'         => 'Ảnh nội thất',
	'template_file' => 'media.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'mconstruction-family.css',
		'js_template'  => 'mconstruction-family.js',
	],
] );
