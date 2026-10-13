<?php
/**
 * Module "Giám sát" - chuyển từ shortcode Unyson, logic nằm trong class-supervision-module.php.
 * Trang: page template supervision.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-supervision-module.php';

return new HV_Supervision_Module( 'supervision', [
	'title'         => 'Giám sát',
	'template_file' => 'supervision.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'branding-family.css',
		'js_template'  => 'idea-family.js',
	],
] );
