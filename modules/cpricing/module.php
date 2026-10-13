<?php
/**
 * Module "Nhà thầu" - chuyển từ shortcode Unyson, logic nằm trong class-cpricing-module.php.
 * Trang: page template cpricing.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cpricing-module.php';

return new HV_Cpricing_Module( 'cpricing', [
	'title'         => 'Nhà thầu',
	'template_file' => 'cpricing.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.6',
		'js_version'   => '2.0',
		'css_template' => 'cpricing-family.css',
	],
] );
