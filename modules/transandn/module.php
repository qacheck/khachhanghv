<?php
/**
 * Module "Trần sàn + ĐN" - chuyển từ shortcode Unyson, logic nằm trong class-transandn-module.php.
 * Trang: page template transandn.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-transandn-module.php';

return new HV_Transandn_Module( 'transandn', [
	'title'         => 'Trần sàn + ĐN',
	'template_file' => 'transandn.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
		'css_template' => 'dconstruction-family.css',
		'js_template'  => 'dconstruction-family.js',
	],
] );
