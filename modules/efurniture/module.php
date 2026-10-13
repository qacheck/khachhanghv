<?php
/**
 * Module "BOQ đồ gỗ" - chuyển từ shortcode Unyson, logic nằm trong class-efurniture-module.php.
 * Trang: page template efurniture.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-efurniture-module.php';

return new HV_Efurniture_Module( 'efurniture', [
	'title'         => 'BOQ đồ gỗ',
	'template_file' => 'efurniture.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.4',
		'css_template' => 'bidfurniture-family.css',
	],
] );
