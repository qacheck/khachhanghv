<?php
/**
 * Module "HSKT" - chuyển từ shortcode Unyson, logic nằm trong class-architecture-module.php.
 * Trang: page template architecture.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-architecture-module.php';

return new HV_Architecture_Module( 'architecture', [
	'title'         => 'HSKT',
	'template_file' => 'architecture.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.0',
		'js_version'   => '1.3',
		'css_template' => 'architecture-family.css',
		'js'           => 'static/js/script.js',
	],
] );
