<?php
/**
 * Module "Kết cấu" - chuyển từ shortcode Unyson, logic nằm trong class-structure-module.php.
 * Trang: page template structure.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-structure-module.php';

return new HV_Structure_Module( 'structure', [
	'title'         => 'Kết cấu',
	'template_file' => 'structure.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
		'css_template' => 'dconstruction-family.css',
		'js_template'  => 'dconstruction-family.js',
	],
] );
