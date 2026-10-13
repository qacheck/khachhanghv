<?php
/**
 * Module "SPEC Nội thất" - chuyển từ shortcode Unyson, logic nằm trong class-ispec-module.php.
 * Trang: page template ispec.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-ispec-module.php';

return new HV_Ispec_Module( 'ispec', [
	'title'         => 'SPEC Nội thất',
	'template_file' => 'ispec.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.10',
		'js_version'   => '0.11',
		'css_template' => 'abi-family.css',
	],
] );
