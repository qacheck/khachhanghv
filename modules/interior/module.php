<?php
/**
 * Module "HSNT" - chuyển từ shortcode Unyson, logic nằm trong class-interior-module.php.
 * Trang: page template interior.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-interior-module.php';

return new HV_Interior_Module( 'interior', [
	'title'         => 'HSNT',
	'template_file' => 'interior.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.0',
		'js_version'   => '1.1',
		'css_template' => 'architecture-family.css',
		'js'           => 'static/js/script.js',
	],
] );
