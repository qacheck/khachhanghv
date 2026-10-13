<?php
/**
 * Module "ME" - chuyển từ shortcode Unyson, logic nằm trong class-mande-module.php.
 * Trang: page template mande.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-mande-module.php';

return new HV_Mande_Module( 'mande', [
	'title'         => 'ME',
	'template_file' => 'mande.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
		'css_template' => 'dconstruction-family.css',
		'js_template'  => 'dconstruction-family.js',
	],
] );
