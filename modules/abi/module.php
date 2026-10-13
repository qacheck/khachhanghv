<?php
/**
 * Module "Quy cách" - chuyển từ shortcode Unyson, logic nằm trong class-abi-module.php.
 * Trang: page template abi.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-abi-module.php';

return new HV_Abi_Module( 'abi', [
	'title'         => 'Quy cách',
	'template_file' => 'abi.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'abi-family.css',
	],
] );
